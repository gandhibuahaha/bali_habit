<?php

namespace Tests\Feature;

use App\Models\Child;
use App\Services\MissionProgressService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class MissionProgressServiceTest extends TestCase
{
    use RefreshDatabase;

    private MissionProgressService $service;

    private int $childId;

    private string $storyId = 'STRTST00000000001';

    private array $missionIds = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(MissionProgressService::class);

        $now = now()->toDateTimeString();

        $parentId = DB::table('users')->insertGetId([
            'username' => 'parent_test',
            'password' => 'test-password',
            'name' => 'Parent Test',
            'email' => 'parent-test@example.test',
            'no_tlp' => null,
            'kota' => null,
            'profile_picture' => null,
            'pekerjaan' => null,
            'role' => 'parent',
            'email_verified_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $this->childId = (int) DB::table('children')->insertGetId([
            'parent_id' => $parentId,
            'name' => 'Child Test',
            'birth_date' => '2018-01-01',
            'gender' => 'female',
            'profile_picture' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'child_id');

        DB::table('stories')->insert([
            'story_id' => $this->storyId,
            'title' => 'Story Test',
            'description' => 'Story for automated testing',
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

    public function test_it_starts_resumes_and_completes_an_attempt(): void
    {
        $started = $this->service->startOrResume(
            $this->childId,
            $this->storyId
        );

        $resumed = $this->service->startOrResume(
            $this->childId,
            $this->storyId
        );

        $this->assertSame(
            1,
            $started['attempt']['attempt_number']
        );

        $this->assertSame(
            $started['attempt']['attempt_number'],
            $resumed['attempt']['attempt_number']
        );

        $this->assertDatabaseCount('mission_attempts', 1);

        $firstAnswer = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[0],
            true
        );

        $this->assertSame('progress', $firstAnswer['attempt']['status']);
        $this->assertSame(1, $firstAnswer['answered_count']);
        $this->assertSame(1, $firstAnswer['done_count']);

        $completed = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[1],
            false
        );

        $this->assertSame('completed', $completed['attempt']['status']);
        $this->assertSame(50, $completed['attempt']['mission_progress']);
        $this->assertSame(2, $completed['answered_count']);
        $this->assertSame(1, $completed['done_count']);

        $this->assertSame(2, $completed['result']['gained']);
        $this->assertFalse($completed['result']['full']);

        $this->assertDatabaseCount('mission_answers', 2);

        $this->assertSame(
            2,
            Child::starTotals([$this->childId])[$this->childId]
        );
    }

    public function test_it_updates_an_answer_without_creating_a_duplicate(): void
    {
        $this->service->startOrResume(
            $this->childId,
            $this->storyId
        );

        $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[0],
            true
        );

        $updated = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[0],
            false
        );

        $this->assertSame(1, $updated['answered_count']);
        $this->assertSame(0, $updated['done_count']);
        $this->assertSame('progress', $updated['attempt']['status']);

        $this->assertDatabaseCount('mission_answers', 1);

        $this->assertDatabaseHas('mission_answers', [
            'mission_id' => $this->missionIds[0],
            'answer' => 0,
        ]);

        $completed = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[1],
            false
        );

        $this->assertSame('completed', $completed['attempt']['status']);
        $this->assertSame(0, $completed['attempt']['mission_progress']);
        $this->assertSame(0, $completed['result']['gained']);
        $this->assertSame(2, $completed['answered_count']);
        $this->assertDatabaseCount('mission_answers', 2);
    }

    public function test_reward_uses_best_completed_attempt_and_prevents_duplicate_claims(): void
    {
        // Attempt 1: one mission completed.
        $this->service->startOrResume($this->childId, $this->storyId);

        $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[0],
            true
        );

        $first = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[1],
            false
        );

        $this->assertSame(2, $first['result']['gained']);

        // Attempt 2: better result, so only the improvement earns stars.
        $this->service->startOrResume(
            $this->childId,
            $this->storyId,
            true
        );

        $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[0],
            true
        );

        $second = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[1],
            true
        );

        $this->assertSame(2, $second['result']['gained']);
        $this->assertTrue($second['result']['full']);

        $this->assertSame(
            4,
            Child::starTotals([$this->childId])[$this->childId]
        );

        // Attempt 3: a worse result must not reduce or duplicate the reward.
        $this->service->startOrResume(
            $this->childId,
            $this->storyId,
            true
        );

        $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[0],
            false
        );

        $third = $this->service->saveAnswer(
            $this->childId,
            $this->storyId,
            $this->missionIds[1],
            false
        );

        $this->assertSame(0, $third['result']['gained']);
        $this->assertTrue($third['result']['full']);

        $this->assertSame(
            4,
            Child::starTotals([$this->childId])[$this->childId]
        );

        $this->assertDatabaseCount('mission_attempts', 3);

        // A completed attempt cannot be edited.
        try {
            $this->service->saveAnswer(
                $this->childId,
                $this->storyId,
                $this->missionIds[0],
                true
            );

            $this->fail('A completed attempt must reject additional answers.');
        } catch (HttpException $exception) {
            $this->assertSame(409, $exception->getStatusCode());
        }
    }
}
