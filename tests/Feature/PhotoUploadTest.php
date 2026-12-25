<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Support\GiftListingForm;
use App\Support\Settings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Settings::resetFake();
        $this->seed();
        Storage::fake('public');
    }

    public function test_listing_can_be_created_with_photos(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/gifts', [
            'title' => 'ছবিসহ পরীক্ষার উপহার',
            'description' => 'ছবি সংযুক্ত করে তালিকা তৈরি হচ্ছে কি না তা যাচাই।',
            'category_id' => Category::first()->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'district_id' => 1,
            'photos' => [
                UploadedFile::fake()->image('a.jpg', 800, 600),
                UploadedFile::fake()->image('b.png', 400, 400),
            ],
        ])->assertRedirect();

        $listing = \App\Models\Listing::where('title', 'ছবিসহ পরীক্ষার উপহার')->firstOrFail();
        $this->assertCount(2, $listing->photos);
        Storage::disk('public')->assertExists($listing->photos[0]);
    }

    private function configurePhotoEditForm(int $maxCount = 4, bool $required = false): void
    {
        $fields = GiftListingForm::fieldSettings();
        $fields['photos']['enabled'] = true;
        $fields['photos']['required'] = $required;
        $fields['photos']['max_count'] = $maxCount;
        $fields['location']['enabled'] = false;
        $fields['preferred_hub_id']['enabled'] = false;
        $fields['address_note']['enabled'] = false;
        Settings::put('listings.form_fields', $fields, 'listings');
    }

    public function test_edit_page_shows_saved_photo_preview_and_remove_control(): void
    {
        $this->configurePhotoEditForm();
        $owner = User::factory()->create();
        $file = UploadedFile::fake()->image('saved.jpg', 160, 120);
        $path = 'listings/saved-preview.jpg';
        Storage::disk('public')->put($path, file_get_contents($file->getRealPath()));
        $listing = Listing::factory()->create(['donor_id' => $owner->id, 'photos' => [$path]]);

        $html = $this->actingAs($owner)->get(route('listings.edit', $listing))->assertOk()->getContent();

        $this->assertStringContainsString(\App\Support\Media::url($path), $html);
        $this->assertStringContainsString('name="remove_photos[]"', $html);
        $this->assertStringContainsString('data-photo-dropzone="photos"', $html);
        $this->assertStringContainsString('id="photo-preview"', $html);
        $this->assertStringContainsString('class="sr-only"', $html);
    }

    public function test_create_photo_picker_has_one_dropzone_removable_previews_and_no_camera_action(): void
    {
        $this->configurePhotoEditForm();
        $html = $this->actingAs(User::factory()->create())->get('/gifts/create')->assertOk()->getContent();

        $this->assertStringContainsString('id="photos" name="photos[]"', $html);
        $this->assertStringContainsString('class="sr-only"', $html);
        $this->assertStringContainsString('data-photo-dropzone="photos"', $html);
        $this->assertStringContainsString('data-remove-selected-photo', $html);
        $this->assertStringNotContainsString('photo-camera', $html);
        $this->assertStringNotContainsString('photo_camera', $html);
    }

    public function test_edit_can_remove_saved_photo_and_upload_replacement_at_max_count(): void
    {
        $this->configurePhotoEditForm(maxCount: 1);
        $owner = User::factory()->create();
        $oldFile = UploadedFile::fake()->image('old.jpg', 160, 120);
        $oldPath = 'listings/old-to-replace.jpg';
        Storage::disk('public')->put($oldPath, file_get_contents($oldFile->getRealPath()));
        $listing = Listing::factory()->create([
            'donor_id' => $owner->id,
            'photos' => [$oldPath],
            'thumb_path' => $oldPath,
        ]);
        $newUpload = UploadedFile::fake()->image('replacement.jpg', 200, 150);

        $this->actingAs($owner)->put(route('listings.update', $listing), [
            'title' => 'ছবি বদলের পরীক্ষার উপহার',
            'description' => 'পুরোনো ছবি সরিয়ে নতুন ছবি দিয়ে তালিকা সম্পাদনার পরীক্ষা।',
            'category_id' => Category::firstOrFail()->id,
            'condition' => 'good',
            'handover_modes' => ['safe_hub'],
            'remove_photos' => [$oldPath],
            'photos' => [$newUpload],
        ])->assertRedirect(route('listings.show', $listing));

        $updated = $listing->fresh();
        $this->assertCount(1, $updated->photos);
        $this->assertNotSame($oldPath, $updated->photos[0]);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($updated->photos[0]);
    }

    public function test_photo_removal_rejects_a_path_not_owned_by_the_listing(): void
    {
        $this->configurePhotoEditForm();
        $owner = User::factory()->create();
        $listing = Listing::factory()->create(['donor_id' => $owner->id, 'photos' => ['listings/owned.jpg']]);

        $this->actingAs($owner)->from(route('listings.edit', $listing))->put(route('listings.update', $listing), [
            'title' => 'নিজের ছবির তালিকা',
            'description' => 'অন্য তালিকার ছবি মুছতে না পারার পরীক্ষা।',
            'category_id' => Category::firstOrFail()->id,
            'condition' => 'good',
            'handover_modes' => ['safe_hub'],
            'remove_photos' => ['listings/not-owned.jpg'],
        ])->assertRedirect(route('listings.edit', $listing))->assertSessionHasErrors('remove_photos.0');

        $this->assertSame(['listings/owned.jpg'], $listing->fresh()->photos);
    }

    public function test_removing_photo_keeps_storage_file_when_another_listing_references_it(): void
    {
        $this->configurePhotoEditForm();
        $owner = User::factory()->create();
        $path = 'listings/shared-photo.jpg';
        Storage::disk('public')->put($path, 'shared');
        $first = Listing::factory()->create(['donor_id' => $owner->id, 'photos' => [$path], 'thumb_path' => $path]);
        $second = Listing::factory()->create(['photos' => [$path], 'thumb_path' => $path]);

        $this->actingAs($owner)->put(route('listings.update', $first), [
            'title' => 'শেয়ার করা ছবি',
            'description' => 'একই ছবি অন্য তালিকাতেও ব্যবহৃত হচ্ছে।',
            'category_id' => Category::firstOrFail()->id,
            'condition' => 'good',
            'handover_modes' => ['safe_hub'],
            'remove_photos' => [$path],
        ])->assertRedirect(route('listings.show', $first));

        Storage::disk('public')->assertExists($path);
        $this->assertSame([$path], $second->fresh()->photos);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/gifts', [
            'title' => 'ভুল ফাইল পরীক্ষা',
            'description' => 'একটি টেক্সট ফাইল আপলোড করলে ভ্যালিডেশন ব্যর্থ হওয়া উচিত।',
            'category_id' => Category::first()->id,
            'condition' => 'good',
            'handover_mode' => 'safe_hub',
            'photos' => [UploadedFile::fake()->create('malware.pdf', 10, 'application/pdf')],
        ])->assertSessionHasErrors('photos.0');
    }
}
