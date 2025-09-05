<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BrandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_logo_endpoint_serves_fallback(): void
    {
        $res = $this->get('/branding/logo');
        $res->assertOk();
        $res->assertHeader('Content-Type');
    }

    public function test_upload_png_logo_and_remove(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user);

        $file = UploadedFile::fake()->image('logo.png', 300, 300);
        $res = $this->post('/settings/branding/logo', ['logo' => $file]);
        $res->assertRedirect('/settings/branding');

        Storage::disk('public')->assertExists('branding/logo.png');

        $res2 = $this->post('/settings/branding/logo/remove');
        $res2->assertRedirect('/settings/branding');
        Storage::disk('public')->assertMissing('branding/logo.png');
    }
}

