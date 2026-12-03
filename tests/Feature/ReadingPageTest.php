<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReadingPageTest extends TestCase
{
    use RefreshDatabase;

    private User $parent;

    private int $childId;

    private string $storyId = 'STRREADTEST000001';

    protected function setUp(): void
    {
        parent::setUp();

        $now = now()->toDateTimeString();

        $parentId = DB::table('users')->insertGetId([
            'username' => 'reading_parent',
            'password' => 'test-password',
            'name' => 'Parent Reading Test',
            'email' => 'reading-parent@example.test',
            'no_tlp' => null,
            'kota' => null,
            'profile_picture' => null,
            'pekerjaan' => null,
            'role' => 'parent',
            'email_verified_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $this->parent = User::query()->findOrFail($parentId);

        $this->childId = (int) DB::table('children')->insertGetId([
            'parent_id' => $parentId,
            'name' => 'Anak Reading Test',
            'birth_date' => '2018-01-01',
            'gender' => 'female',
            'profile_picture' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'child_id');
    }

    private function createStory(string $storyId, string $status): void
    {
        $now = now()->toDateTimeString();

        DB::table('stories')->insert([
            'story_id' => $storyId,
            'title' => 'Cerita Test',
            'description' => 'Cerita untuk pengujian halaman baca.',
            'cover_image' => null,
            'status' => $status,
            'story_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function createStoryPage(int $pageNumber): void
    {
        $now = now()->toDateTimeString();

        DB::table('story_pages')->insert([
            'story_id' => $this->storyId,
            'page_number' => $pageNumber,
            'illustration' => "stories/pages/test/illustration-{$pageNumber}.jpg",
            'balinese_text' => "Teks Bali halaman {$pageNumber}",
            'balinese_audio' => "stories/pages/test/bali-{$pageNumber}.mp3",
            'indonesian_text' => "Teks Indonesia halaman {$pageNumber}",
            'indonesian_audio' => "stories/pages/test/indo-{$pageNumber}.mp3",
            'english_text' => "English text page {$pageNumber}",
            'english_audio' => "stories/pages/test/english-{$pageNumber}.mp3",
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    public function test_parent_can_load_five_ordered_story_pages_with_three_languages_and_media_urls(): void
    {
        $this->createStory($this->storyId, 'active');

        // Insert out of order to verify the Story::pages() ordering.
        foreach ([5, 3, 1, 4, 2] as $pageNumber) {
            $this->createStoryPage($pageNumber);
        }

        $response = $this->actingAs($this->parent)
            ->get(route('stories.read.show', [
                'anak' => $this->childId,
                'cerita' => $this->storyId,
            ]));

        $response->assertOk()
            ->assertViewIs('user.halaman_baca')
            ->assertSee('5 halaman')
            ->assertViewHas('readTicket', function ($ticket) {
                return is_string($ticket) && strlen($ticket) === 40;
            });

        $response->assertViewHas('storyPages', function ($pages) {
            $this->assertCount(5, $pages);

            $this->assertSame(
                [
                    'Adegan 1',
                    'Adegan 2',
                    'Adegan 3',
                    'Adegan 4',
                    'Adegan 5',
                ],
                $pages->pluck('adegan')->all()
            );

            $firstPage = $pages->first();

            $this->assertSame('Teks Bali halaman 1', $firstPage['bali']);
            $this->assertSame('Teks Indonesia halaman 1', $firstPage['indo']);
            $this->assertSame('English text page 1', $firstPage['eng']);

            $this->assertSame(
                Storage::disk('public')->url('stories/pages/test/illustration-1.jpg'),
                $firstPage['image']
            );

            $this->assertSame(
                Storage::disk('public')->url('stories/pages/test/bali-1.mp3'),
                $firstPage['audioBali']
            );

            $this->assertSame(
                Storage::disk('public')->url('stories/pages/test/indo-1.mp3'),
                $firstPage['audioIndo']
            );

            $this->assertSame(
                Storage::disk('public')->url('stories/pages/test/english-1.mp3'),
                $firstPage['audioEng']
            );

            return true;
        });
    }

    public function test_parent_cannot_open_another_parents_child_reading_page(): void
    {
        $this->createStory($this->storyId, 'active');

        $now = now()->toDateTimeString();

        $otherParentId = DB::table('users')->insertGetId([
            'username' => 'other_parent',
            'password' => 'test-password',
            'name' => 'Other Parent',
            'email' => 'other-parent@example.test',
            'no_tlp' => null,
            'kota' => null,
            'profile_picture' => null,
            'pekerjaan' => null,
            'role' => 'parent',
            'email_verified_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $otherChildId = (int) DB::table('children')->insertGetId([
            'parent_id' => $otherParentId,
            'name' => 'Anak Parent Lain',
            'birth_date' => '2019-01-01',
            'gender' => 'male',
            'profile_picture' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'child_id');

        $this->actingAs($this->parent)
            ->get(route('stories.read.show', [
                'anak' => $otherChildId,
                'cerita' => $this->storyId,
            ]))
            ->assertNotFound();
    }

    public function test_parent_cannot_open_an_inactive_story(): void
    {
        $inactiveStoryId = 'STRREADTEST000002';

        $this->createStory($inactiveStoryId, 'inactive');

        $this->actingAs($this->parent)
            ->get(route('stories.read.show', [
                'anak' => $this->childId,
                'cerita' => $inactiveStoryId,
            ]))
            ->assertRedirect(route('children.learn'));
    }
}
