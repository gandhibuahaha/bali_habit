<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MissionProgressControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $parent;

    private int $childId;

    private string $storyId = 'STRTST00000000001';

    private array $missionIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->parent = $this->createParent('main');
        $this->childId = $this->createChild(
            (int) $this->parent->user_id,
            'Child Test'
        );

        $now = now()->toDateTimeString();

        DB::table('stories')->insert([
            'story_id' => $this->storyId,
            'title' => 'Story Test',
            'description' => 'Story for controller testing',
            'cover_image' => null,
            'status' => 'active',
            'story_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        foreach (['Mission Test 1', 'Mission Test 2'] as $index => $text) {
            $this->missionIds[] = (int) DB::table('missions')->insertGetId([
                'story_id' => $this->storyId,
                'mission_text' => $text,
                'answer' => true,
                'order_number' => $index + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ], 'mission_id');
        }
    }

    private function createParent(string $suffix): User
    {
        $now = now()->toDateTimeString();

        $id = DB::table('users')->insertGetId([
            'username' => 'parent_' . $suffix,
            'password' => 'test-password',
            'name' => 'Parent ' . $suffix,
            'email' => 'parent-' . $suffix . '@example.test',
            'no_tlp' => null,
            'kota' => null,
            'profile_picture' => null,
            'pekerjaan' => null,
            'role' => 'parent',
            'email_verified_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        return User::query()->findOrFail($id);
    }

    private function createChild(int $parentId, string $name): int
    {
        $now = now()->toDateTimeString();

        return (int) DB::table('children')->insertGetId([
            'parent_id' => $parentId,
            'name' => $name,
            'birth_date' => '2018-01-01',
            'gender' => 'female',
            'profile_picture' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'child_id');
    }

    private function storySession(
        ?int $childId = null,
        int $step = 3
    ): array {
        $childId ??= $this->childId;

        return [
            'active_child_id' => $childId,
            'story_flow' => [
                'child' => $childId,
                'story' => $this->storyId,
                'step' => $step,
            ],
        ];
    }

    public function test_parent_can_open_missions_for_their_active_child_and_story(): void
    {
        $response = $this->actingAs($this->parent)
            ->withSession($this->storySession())
            ->get(route('missions.show'));

        $response->assertOk()
            ->assertViewIs('user.halaman_misi')
            ->assertViewHas('storyTitle', 'Story Test')
            ->assertViewHas(
                'missions',
                fn ($missions) => $missions->count() === 2
            )
            ->assertViewHas(
                'missionProgressConfig',
                fn ($config) =>
                    count($config['missions']) === 2
                    && $config['attempt'] === null
            );
    }

    public function test_parent_cannot_open_another_parents_child_missions(): void
    {
        $otherParent = $this->createParent('other');
        $otherChildId = $this->createChild(
            (int) $otherParent->user_id,
            'Other Child'
        );

        $response = $this->actingAs($this->parent)
            ->withSession([
                'active_child_id' => $otherChildId,
                'story_flow' => [
                    'child' => $otherChildId,
                    'story' => $this->storyId,
                    'step' => 3,
                ],
            ])
            ->get(route('missions.show'));

        $response->assertRedirect(route('children.index'))
            ->assertSessionMissing('active_child_id');
    }

    public function test_missions_are_locked_until_reflection_is_completed(): void
    {
        $response = $this->actingAs($this->parent)
            ->withSession($this->storySession(step: 2))
            ->get(route('missions.show'));

        $response->assertRedirect(route('children.learn'))
            ->assertSessionHas('pick_story_first', true);

        $this->assertDatabaseCount('mission_attempts', 0);
    }

    public function test_api_starts_saves_answers_completes_attempt_and_unlocks_recap(): void
    {
        $session = $this->storySession();

        $start = $this->actingAs($this->parent)
            ->withSession($session)
            ->postJson(route('mission-progress.start'), []);

        $start->assertOk()
            ->assertJsonPath('attempt.attempt_number', 1)
            ->assertJsonPath('attempt.status', 'progress');

        $firstAnswer = $this->postJson(
            route('mission-progress.answer'),
            [
                'mission_id' => $this->missionIds[0],
                'answer' => true,
            ]
        );

        $firstAnswer->assertOk()
            ->assertJsonPath('attempt.status', 'progress')
            ->assertJsonPath('answered_count', 1)
            ->assertJsonPath('done_count', 1);

        $secondAnswer = $this->postJson(
            route('mission-progress.answer'),
            [
                'mission_id' => $this->missionIds[1],
                'answer' => false,
            ]
        );

        $secondAnswer->assertOk()
            ->assertJsonPath('attempt.status', 'completed')
            ->assertJsonPath('attempt.mission_progress', 50)
            ->assertJsonPath('answered_count', 2)
            ->assertJsonPath('done_count', 1)
            ->assertJsonPath('result.gained', 2)
            ->assertJsonPath('result.full', false);

        $this->assertDatabaseCount('mission_attempts', 1);
        $this->assertDatabaseCount('mission_answers', 2);

        $this->assertDatabaseHas('mission_answers', [
            'mission_id' => $this->missionIds[0],
            'answer' => 1,
        ]);

        $this->assertDatabaseHas('mission_answers', [
            'mission_id' => $this->missionIds[1],
            'answer' => 0,
        ]);

        $secondAnswer->assertSessionHas(
            'story_flow',
            fn ($run) => (int) ($run['step'] ?? 0) === 4
        );

        // A completed attempt cannot be modified again.
        $rejected = $this->postJson(
            route('mission-progress.answer'),
            [
                'mission_id' => $this->missionIds[0],
                'answer' => false,
            ]
        );

        $rejected->assertStatus(409);

        $this->assertDatabaseCount('mission_attempts', 1);
        $this->assertDatabaseCount('mission_answers', 2);
    }

    public function test_api_rejects_story_flow_belonging_to_another_child(): void
    {
        $secondChildId = $this->createChild(
            (int) $this->parent->user_id,
            'Second Child'
        );

        $response = $this->actingAs($this->parent)
            ->withSession([
                'active_child_id' => $this->childId,
                'story_flow' => [
                    'child' => $secondChildId,
                    'story' => $this->storyId,
                    'step' => 3,
                ],
            ])
            ->postJson(route('mission-progress.start'), []);

        $response->assertNotFound();

        $this->assertDatabaseCount('mission_attempts', 0);
    }

    public function test_story_without_missions_unlocks_recap(): void
    {
        DB::table('missions')
            ->where('story_id', $this->storyId)
            ->delete();

        $response = $this->actingAs($this->parent)
            ->withSession($this->storySession())
            ->get(route('missions.show'));

        $response->assertOk()
            ->assertSessionHas(
                'story_flow',
                fn ($run) => (int) ($run['step'] ?? 0) === 4
            );

        $this->assertDatabaseCount('mission_attempts', 0);
    }
}
