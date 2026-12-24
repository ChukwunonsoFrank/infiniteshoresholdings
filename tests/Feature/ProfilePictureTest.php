<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfilePictureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_profile_picture()
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->post(route('profile.picture'), [
                'profile_picture' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHas('message', 'Profile picture updated successfully.');

        $user->refresh();

        $this->assertNotNull($user->profile_picture);
        $this->assertStringStartsWith('profile_picture/', $user->profile_picture);
        Storage::disk('public')->assertExists($user->profile_picture);

        $this
            ->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee(asset('storage/' . $user->profile_picture), false);
    }

    public function test_replacing_profile_picture_deletes_previous_file()
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this->actingAs($user)->post(route('profile.picture'), [
            'profile_picture' => UploadedFile::fake()->image('first.jpg', 200, 200),
        ]);

        $first_picture = $user->refresh()->profile_picture;

        $this->actingAs($user)->post(route('profile.picture'), [
            'profile_picture' => UploadedFile::fake()->image('second.png', 200, 200),
        ]);

        $second_picture = $user->refresh()->profile_picture;

        $this->assertNotSame($first_picture, $second_picture);
        Storage::disk('public')->assertMissing($first_picture);
        Storage::disk('public')->assertExists($second_picture);
    }

    public function test_profile_picture_upload_requires_valid_image()
    {
        Storage::fake('public');

        $user = User::factory()->create();

        $this
            ->actingAs($user)
            ->from(route('profile.edit'))
            ->post(route('profile.picture'), [])
            ->assertSessionHasErrors('profile_picture')
            ->assertRedirect(route('profile.edit'));

        $this
            ->actingAs($user)
            ->from(route('profile.edit'))
            ->post(route('profile.picture'), [
                'profile_picture' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
            ])
            ->assertSessionHasErrors('profile_picture')
            ->assertRedirect(route('profile.edit'));

        $this->assertNull($user->refresh()->profile_picture);
    }

    public function test_storage_route_serves_images_from_public_disk()
    {
        Storage::fake('public');
        config(['filesystems.default' => 'public']);

        $image = UploadedFile::fake()->image('avatar.jpg', 50, 50);
        Storage::disk('public')->put('profile_picture/avatar.jpg', file_get_contents($image->getRealPath()));

        $this
            ->get('/storage/profile_picture/avatar.jpg')
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');

        $this->get('/storage/profile_picture/missing.jpg')->assertNotFound();
    }
}
