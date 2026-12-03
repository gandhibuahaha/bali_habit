<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class StoryPageManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $now = now()->toDateTimeString();

        $adminId = DB::table('users')->insertGetId([
            'username' => 'story_admin',
            'password' => 'test-password',
            'name' => 'Story Admin Test',
            'email' => 'story-admin@example.test',
            'no_tlp' => null,
            'kota' => null,
            'profile_picture' => null,
            'pekerjaan' => null,
            'role' => 'admin',
            'email_verified_at' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ], 'user_id');

        $this->admin = User::query()->findOrFail($adminId);
        // Simulasikan Admin yang sudah diizinkan oleh whitelist.
        config(['admin_access.allowed_emails' => [$this->admin->email]]);
    }

    private function createStory(string $storyId): void
    {
        $now = now()->toDateTimeString();

        DB::table('stories')->insert([
            'story_id' => $storyId,
            'title' => 'Story Management Test',
            'description' => 'Story for page management testing.',
            'cover_image' => null,
            'status' => 'inactive',
            'story_order' => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    private function createPage(string $storyId, int $number): int
    {
        $now = now()->toDateTimeString();
        $base = "story-pages/test/{$storyId}/page-{$number}";

        return (int) DB::table('story_pages')->insertGetId([
            'story_id' => $storyId,
            'page_number' => $number,
            'illustration' => "{$base}.jpg",
            'balinese_text' => "Teks Bali {$number}",
            'balinese_audio' => "{$base}-bali.mp3",
            'indonesian_text' => "Teks Indonesia {$number}",
            'indonesian_audio' => "{$base}-indo.mp3",
            'english_text' => "English text {$number}",
            'english_audio' => "{$base}-english.mp3",
            'created_at' => $now,
            'updated_at' => $now,
        ], 'page_id');
    }

    private function createPages(string $storyId, int $count): array
    {
        $ids = [];

        for ($number = 1; $number <= $count; $number++) {
            $ids[$number] = $this->createPage($storyId, $number);
        }

        return $ids;
    }

    public function test_bulk_delete_succeeds_when_five_pages_remain(): void
    {
        $storyId = 'STRPAGE00000000001';

        $this->createStory($storyId);
        $ids = $this->createPages($storyId, 7);

        $selectedImage = "story-pages/test/{$storyId}/page-1.jpg";
        $remainingImage = "story-pages/test/{$storyId}/page-3.jpg";

        Storage::disk('public')->put($selectedImage, 'test image');
        Storage::disk('public')->put($remainingImage, 'test image');

        $response = $this->from(route('admin.stories.show', $storyId))
            ->actingAs($this->admin)
            ->delete(route('admin.story-pages.bulk-destroy', $storyId), [
                'page_ids' => [$ids[1], $ids[2]],
            ]);

        $response->assertRedirect(route('admin.stories.show', $storyId))
            ->assertSessionHas('success');

        $this->assertSame(
            5,
            DB::table('story_pages')->where('story_id', $storyId)->count()
        );

        Storage::disk('public')->assertMissing($selectedImage);
        Storage::disk('public')->assertExists($remainingImage);
    }

    public function test_bulk_delete_is_rejected_when_fewer_than_five_pages_would_remain(): void
    {
        $storyId = 'STRPAGE00000000002';

        $this->createStory($storyId);
        $ids = $this->createPages($storyId, 7);

        $selectedImage = "story-pages/test/{$storyId}/page-1.jpg";
        Storage::disk('public')->put($selectedImage, 'test image');

        $response = $this->from(route('admin.stories.show', $storyId))
            ->actingAs($this->admin)
            ->delete(route('admin.story-pages.bulk-destroy', $storyId), [
                'page_ids' => [$ids[1], $ids[2], $ids[3]],
            ]);

        $response->assertRedirect(route('admin.stories.show', $storyId))
            ->assertSessionHas(
                'error',
                'Penghapusan ditolak. Setiap cerita harus memiliki minimal 5 halaman.'
            );

        $this->assertSame(
            7,
            DB::table('story_pages')->where('story_id', $storyId)->count()
        );

        Storage::disk('public')->assertExists($selectedImage);
    }

    public function test_bulk_delete_rejects_page_ids_from_another_story(): void
    {
        $storyA = 'STRPAGE00000000003';
        $storyB = 'STRPAGE00000000004';

        $this->createStory($storyA);
        $this->createStory($storyB);

        $pagesA = $this->createPages($storyA, 5);
        $pagesB = $this->createPages($storyB, 1);

        $response = $this->from(route('admin.stories.show', $storyA))
            ->actingAs($this->admin)
            ->delete(route('admin.story-pages.bulk-destroy', $storyA), [
                'page_ids' => [$pagesA[1], $pagesB[1]],
            ]);

        $response->assertRedirect(route('admin.stories.show', $storyA))
            ->assertSessionHas(
                'error',
                'Satu atau beberapa halaman tidak ditemukan dalam cerita ini.'
            );

        $this->assertSame(
            5,
            DB::table('story_pages')->where('story_id', $storyA)->count()
        );

        $this->assertSame(
            1,
            DB::table('story_pages')->where('story_id', $storyB)->count()
        );
    }

    public function test_add_page_is_blocked_when_story_already_has_twelve_pages(): void
    {
        $storyId = 'STRPAGE00000000005';

        $this->createStory($storyId);
        $this->createPages($storyId, 12);

        $createResponse = $this->actingAs($this->admin)
            ->get(route('admin.story-pages.create', [
                'story_id' => $storyId,
            ]));

        $createResponse->assertRedirect(route('admin.stories.show', $storyId))
            ->assertSessionHas(
                'error',
                'Cerita sudah mencapai batas maksimal 12 halaman.'
            );

        $storeResponse = $this->actingAs($this->admin)
            ->post(route('admin.story-pages.store', $storyId), []);

        $storeResponse->assertRedirect(route('admin.stories.show', $storyId))
            ->assertSessionHas(
                'error',
                'Cerita sudah mencapai batas maksimal 12 halaman.'
            );

        $this->assertSame(
            12,
            DB::table('story_pages')->where('story_id', $storyId)->count()
        );
    }

    public function test_new_story_cannot_be_created_as_active_before_five_pages_exist(): void
    {
        $png = base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/p1sAAAAASUVORK5CYII='
        );

        $response = $this->from(route('admin.stories.create'))
            ->actingAs($this->admin)
            ->post(route('admin.stories.store'), [
                'title' => 'Story Active Guard Test',
                'description' => 'Story should start as draft.',
                'cover_image' => UploadedFile::fake()
                    ->createWithContent('cover.png', $png),
                'status' => 'active',
            ]);

        $response->assertRedirect(route('admin.stories.create'))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseMissing('stories', [
            'title' => 'Story Active Guard Test',
        ]);
    }

    public function test_story_with_fewer_than_five_pages_cannot_be_published(): void
    {
        $storyId = 'STRPAGE00000000006';

        $this->createStory($storyId);
        $this->createPages($storyId, 4);

        $response = $this->from(route('admin.stories.edit', $storyId))
            ->actingAs($this->admin)
            ->put(route('admin.stories.update', $storyId), [
                'title' => 'Story Management Test',
                'description' => 'Story for page management testing.',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('admin.stories.edit', $storyId))
            ->assertSessionHasErrors('status');

        $this->assertDatabaseHas('stories', [
            'story_id' => $storyId,
            'status' => 'inactive',
        ]);
    }

    public function test_story_with_five_pages_can_be_published(): void
    {
        $storyId = 'STRPAGE00000000007';

        $this->createStory($storyId);
        $this->createPages($storyId, 5);

        $response = $this->actingAs($this->admin)
            ->put(route('admin.stories.update', $storyId), [
                'title' => 'Story Management Test',
                'description' => 'Story for page management testing.',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('admin.stories.index'));

        $this->assertDatabaseHas('stories', [
            'story_id' => $storyId,
            'status' => 'active',
        ]);
    }


    public function test_story_detail_displays_one_checkbox_per_page(): void
    {
        $storyId = 'STRPAGE00000000009';

        $this->createStory($storyId);
        $this->createPages($storyId, 5);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.stories.show', $storyId));

        $response->assertOk()
            ->assertViewIs('admin.detail_cerita')
            ->assertSee('5 / 12 Halaman')
            ->assertSee('Minimal 5, maksimal 12 halaman.')
            ->assertSee('Hapus Halaman Terpilih')
            ->assertSee('Tambah Halaman')
            ->assertSee(route('admin.story-pages.bulk-destroy', $storyId), false);

        $html = $response->getContent() ?: '';

        $this->assertSame(
            5,
            substr_count($html, 'class="page-select-checkbox')
        );
    }

    public function test_story_detail_hides_add_link_and_shows_limit_at_twelve_pages(): void
    {
        $storyId = 'STRPAGE00000000010';

        $this->createStory($storyId);
        $this->createPages($storyId, 12);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.stories.show', $storyId));

        $response->assertOk()
            ->assertSee('12 / 12 Halaman')
            ->assertSee('Batas 12 Halaman Tercapai')
            ->assertSee('Hapus Halaman Terpilih');

        $response->assertDontSee(
            '/admin/tambah-halaman-cerita?story_id=' . $storyId,
            false
        );

        $html = $response->getContent() ?: '';

        $this->assertSame(
            12,
            substr_count($html, 'class="page-select-checkbox')
        );
    }

    public function test_next_page_number_uses_the_lowest_available_number(): void
    {
        $storyId = 'STRPAGE00000000008';

        $this->createStory($storyId);

        foreach ([1, 3, 4, 5, 6] as $number) {
            $this->createPage($storyId, $number);
        }

        $response = $this->actingAs($this->admin)
            ->get(route('admin.story-pages.create', [
                'story_id' => $storyId,
            ]));

        $response->assertOk()
            ->assertViewHas('nextPageNumber', 2);
    }

}
