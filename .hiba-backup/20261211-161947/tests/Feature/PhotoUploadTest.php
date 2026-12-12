<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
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
