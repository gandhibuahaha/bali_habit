<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Models\Story;
use App\Services\MissionProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MissionProgressController extends Controller
{
    private const CHILD_SESSION_KEY = 'active_child_id';
    private const STORY_FLOW_SESSION_KEY = 'story_flow';
    private const STEP_MISI = 3;
    private const STEP_REKAP = 4;

    public function __construct(private readonly MissionProgressService $missionProgress)
    {
    }

    /** Show missions only for the child/story currently unlocked by Reflection's Story Flow. */
    public function show(Request $request): View|RedirectResponse
    {
        $child = $this->activeChild($request);
        if ($child instanceof RedirectResponse) {
            return $child;
        }

        // Preserve the existing "Pilih Cerita Dulu" experience for direct or stale URLs.
        // API actions remain strict (404) when the flow context is invalid.
        $run = session(self::STORY_FLOW_SESSION_KEY);
        if (
            ! is_array($run)
            || (int) ($run['child'] ?? 0) !== (int) $child->child_id
            || (int) ($run['step'] ?? 0) < self::STEP_MISI
            || ! is_string($run['story'] ?? null)
            || trim((string) ($run['story'] ?? '')) === ''
        ) {
            return redirect()->route('children.learn')->with('pick_story_first', true);
        }

        $story = Story::query()
            ->where('status', 'active')
            ->whereKey($run['story'])
            ->first();

        if (! $story) {
            return redirect()->route('children.learn')->with('pick_story_first', true);
        }

        $missionRows = DB::table('missions')
            ->where('story_id', $story->story_id)
            ->orderBy('order_number')
            ->orderBy('mission_id')
            ->get(['mission_id', 'mission_text', 'order_number']);

        // A story without missions may proceed directly to Rekap, matching the prior flow.
        if ($missionRows->isEmpty()) {
            $run['step'] = max((int) ($run['step'] ?? 0), self::STEP_REKAP);
            session([self::STORY_FLOW_SESSION_KEY => $run]);
        }

        // Keep the Blade's existing id/text contract and expose separate stable API fields.
        $missions = $missionRows->map(fn ($mission) => [
            'id' => (int) $mission->mission_id,
            'text' => (string) $mission->mission_text,
        ]);

        $apiMissions = $missionRows->map(fn ($mission) => [
            'mission_id' => (int) $mission->mission_id,
            'title' => (string) $mission->mission_text,
            'order_number' => (int) $mission->order_number,
        ])->values()->all();

        $snapshot = $this->missionProgress->latestSnapshot($child->child_id, $story->story_id);
        $missionProgressConfig = [
            'missions' => $apiMissions,
            'attempt' => $snapshot['attempt'] ?? null,
            'answers' => $snapshot['answers'] ?? (object) [],
            'startUrl' => route('mission-progress.start'),
            'answerUrl' => route('mission-progress.answer'),
            'recapUrl' => route('stories.recap'),
            'childName' => (string) $child->short_name,
        ];

        return view('user.halaman_misi', [
            'child' => $child,
            'storyTitle' => $story->title,
            'missions' => $missions,
            'starsPerMission' => Child::STARS_PER_MISSION,
            'result' => null,
            'missionProgressConfig' => $missionProgressConfig,
        ]);
    }

    /** Start the first attempt, resume an unfinished one, or explicitly restart a completed one. */
    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'restart' => ['sometimes', 'boolean'],
        ]);

        $child = $this->activeChild($request);
        if ($child instanceof RedirectResponse) {
            return response()->json(['message' => 'Pilih profil anak terlebih dahulu.'], 409);
        }

        $story = $this->activeStory($child);
        $snapshot = $this->missionProgress->startOrResume(
            $child->child_id,
            $story->story_id,
            (bool) ($validated['restart'] ?? false)
        );

        return response()->json([
            'message' => 'Progress misi berhasil dimuat.',
            ...$snapshot,
        ]);
    }

    /** Persist one Sudah/Belum answer and unlock Rekap only after every mission is answered. */
    public function answer(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'mission_id' => ['required', 'integer', 'min:1'],
            'answer' => ['required', 'boolean'],
        ]);

        $child = $this->activeChild($request);
        if ($child instanceof RedirectResponse) {
            return response()->json(['message' => 'Pilih profil anak terlebih dahulu.'], 409);
        }

        $story = $this->activeStory($child);
        $snapshot = $this->missionProgress->saveAnswer(
            $child->child_id,
            $story->story_id,
            (int) $validated['mission_id'],
            (bool) $validated['answer']
        );

        if (($snapshot['attempt']['status'] ?? null) === 'completed') {
            $run = session(self::STORY_FLOW_SESSION_KEY);
            if (
                is_array($run)
                && (int) ($run['child'] ?? 0) === (int) $child->child_id
                && (string) ($run['story'] ?? '') === (string) $story->story_id
            ) {
                $run['step'] = max((int) ($run['step'] ?? 0), self::STEP_REKAP);
                session([self::STORY_FLOW_SESSION_KEY => $run]);
            }

            $result = $snapshot['result'] ?? null;
            if (
                is_array($result)
                && (int) ($result['gained'] ?? -1) === 0
                && ($result['full'] ?? false) === true
            ) {
                // The next GET /rekap-cerita displays the existing full-stars popup.
                session()->flash('mission_result', $result);
            }
        }

        return response()->json([
            'message' => 'Jawaban berhasil disimpan.',
            ...$snapshot,
        ]);
    }

    /** Resolve only a child that belongs to the authenticated Parent. */
    private function activeChild(Request $request): Child|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user, 401);

        $ownChildren = Child::query()->where('parent_id', $user->user_id);
        if ($request->filled('anak')) {
            $child = $ownChildren->findOrFail((int) $request->query('anak'));
        } else {
            $child = $ownChildren->find(session(self::CHILD_SESSION_KEY));
        }

        if (! $child) {
            session()->forget(self::CHILD_SESSION_KEY);
            return redirect()->route('children.index');
        }

        session([self::CHILD_SESSION_KEY => $child->child_id]);
        return $child;
    }

    /** The API may access only the active published story unlocked by Reflection. */
    private function activeStory(Child $child): Story
    {
        $run = session(self::STORY_FLOW_SESSION_KEY);
        abort_unless(is_array($run), 404, 'Pilih cerita terlebih dahulu.');
        abort_unless(
            (int) ($run['child'] ?? 0) === (int) $child->child_id,
            404,
            'Profil anak tidak sesuai dengan sesi cerita.'
        );
        abort_unless(
            (int) ($run['step'] ?? 0) >= self::STEP_MISI,
            404,
            'Selesaikan langkah sebelumnya terlebih dahulu.'
        );

        $storyId = $run['story'] ?? null;
        abort_unless(is_string($storyId) && trim($storyId) !== '', 404, 'Cerita belum dipilih.');

        return Story::query()
            ->where('status', 'active')
            ->whereKey($storyId)
            ->firstOrFail();
    }
}
