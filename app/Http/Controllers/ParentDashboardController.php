<?php

namespace App\Http\Controllers;

use App\Models\Child;
use App\Support\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Parent home page (Beranda Orang Tua).
 */
class ParentDashboardController extends Controller
{
    /** How many child cards the dashboard shows; the rest are on /halaman-anak. */
    private const CHILD_PREVIEW_LIMIT = 4;

    /** How many items the "Aktivitas Terbaru" box shows. */
    private const ACTIVITY_LIMIT = 3;

    public function index(Request $request): View
    {
        $ownChildren = Child::where('parent_id', $request->user()->user_id);

        $children = (clone $ownChildren)
            ->orderBy('created_at')
            ->limit(self::CHILD_PREVIEW_LIMIT)
            ->get();

        $activities = $this->recentActivities($ownChildren->pluck('child_id'));
        $stars = Child::starTotals($children->pluck('child_id')); // [child_id => stars]

        // Welcome tour (D-97): a brand-new parent who never added a kid (deleted ones count
        // too), once per login. The session remembers it was shown; a new login shows it again.
        $showTour = ! session('welcome_tour_shown')
            && ! Child::withTrashed()->where('parent_id', $request->user()->user_id)->exists();
        if ($showTour) {
            session(['welcome_tour_shown' => true]);
        }

        return view('user.dashboard', compact('children', 'activities', 'stars', 'showTour'));
    }

    /**
     * Newest events of the given children: finished stories, missions and
     * reflections, and earned badges. Stars are left out until there is a rule.
     *
     * @return Collection<int, array{type: string, child: string, subject: string, count: ?string, icon: ?string, time_label: string}>
     */
    private function recentActivities(Collection $childIds): Collection
    {
        if ($childIds->isEmpty()) {
            return collect();
        }

        $completed = fn (string $table) => DB::table($table)
            ->join('children', 'children.child_id', '=', "{$table}.child_id")
            ->leftJoin('stories', 'stories.story_id', '=', "{$table}.story_id")
            ->whereIn("{$table}.child_id", $childIds)
            ->where("{$table}.status", 'completed')
            ->orderByDesc("{$table}.completed_at")
            ->limit(self::ACTIVITY_LIMIT)
            ->select([
                'children.name as child',
                DB::raw("COALESCE(stories.title, {$table}.story_id) as subject"),
                "{$table}.completed_at as time",
            ]);
        $rows = fn ($query, string $type) => $query->get()->map(fn ($row) => (array) $row + ['type' => $type]);

        // Each finished Misi try with its "Sudah" count, e.g. "(2/3 Sudah)" (D-109), so retries
        // read differently and a try of only "Belum" isn't called finished missions.
        $answers = fn (bool $onlySudah) => DB::table('mission_answers')
            ->whereColumn('mission_answers.mission_attempt_id', 'mission_attempts.mission_attempt_id')
            ->when($onlySudah, fn ($query) => $query->where('mission_answers.answer', true))
            ->selectRaw('COUNT(*)');
        $missions = $completed('mission_attempts')
            ->selectSub($answers(true), 'done')
            ->selectSub($answers(false), 'total');

        $badges = DB::table('child_badges')
            ->join('children', 'children.child_id', '=', 'child_badges.child_id')
            ->join('badges', 'badges.badge_id', '=', 'child_badges.badge_id')
            ->whereIn('child_badges.child_id', $childIds)
            ->orderByDesc('child_badges.earned_at')
            ->limit(self::ACTIVITY_LIMIT)
            ->get(['children.name as child', 'badges.name as subject', 'badges.icon', 'child_badges.earned_at as time'])
            ->map(fn ($row) => (array) $row + ['type' => 'badge']);

        return $rows($completed('story_progress'), 'story')
            ->concat($rows($missions, 'mission'))
            ->concat($rows($completed('reflection_attempts'), 'reflection'))
            ->concat($badges)
            ->sortByDesc('time')
            ->take(self::ACTIVITY_LIMIT)
            ->map(fn (array $item) => [
                'type' => $item['type'],
                'child' => $item['child'],
                'subject' => $item['subject'],
                // Misi tries: "2/3 Sudah" after the story title (D-109)
                'count' => $item['type'] === 'mission' ? ((int) $item['done']).'/'.((int) $item['total']).' Sudah' : null,
                'icon' => $item['icon'] ?? null,   // badge events: the badge's own icon (D-46)
                'time_label' => ActivityLog::timeLabel(Carbon::parse($item['time'])),
            ])
            ->values();
    }
}
