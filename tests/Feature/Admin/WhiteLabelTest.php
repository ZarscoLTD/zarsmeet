<?php

namespace Tests\Feature\Admin;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Modules\Admin\Models\Admin;
use Modules\Admin\Models\BrandingSetting;
use Modules\Authentication\Models\User;
use Tests\TestCase;

/** Owner 2026-11-21 (0N): a Meet server with its own brand shows only that brand on its public pages and sign-in page. */
class WhiteLabelTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_follow_the_branding(): void
    {
        Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DatabaseSeeder']);
        Storage::fake('public');
        $this->get('/pricing')->assertOk()->assertSee('ZARSX Meet')->assertSee('helpbot.js', false);

        $user = User::factory()->create(['status' => 'active', 'email_verified_at' => now()]);
        Admin::create(['user_id' => $user->id, 'admin_level' => 'super', 'is_super_admin' => true]);
        $this->actingAs($user, 'sanctum')->patchJson('/api/v1/admin/settings/branding', ['app_name' => 'Acme Talk', 'company_name' => 'Acme Ltd', 'theme_color' => '#0f766e', 'footer_text' => 'Acme Talk - made for Acme teams'])->assertOk();
        $this->actingAs($user, 'sanctum')->post('/api/v1/admin/settings/branding/logo', ['logo' => UploadedFile::fake()->image('logo.png', 120, 40)], ['Accept' => 'application/json'])->assertOk();
        $logo = BrandingSetting::current()->logo_path;
        Storage::disk('public')->assertExists($logo);
        $this->app['auth']->forgetGuards(); // a visitor from here on

        $page = $this->get('/pricing')->assertOk();
        $page->assertSee('Pricing - Acme Talk', false)->assertSee('Acme Talk plans', false)->assertSee('#0f766e', false)->assertSee('storage/' . $logo, false)
            ->assertSee('Acme Talk - made for Acme teams')->assertDontSee('ZARSX Meet')->assertDontSee('helpbot.js', false)->assertDontSee('insights.zarsx.in', false);
        $this->get('/download')->assertOk()->assertSee('Get Acme Talk');
        $this->get(route('login'))->assertOk()->assertSee('Acme Talk - chat, calls', false);
        $this->actingAs(User::factory()->create(['status' => 'active']), 'sanctum')->post('/api/v1/admin/settings/branding/logo', ['logo' => UploadedFile::fake()->image('x.png')], ['Accept' => 'application/json'])->assertForbidden();
    }
}
