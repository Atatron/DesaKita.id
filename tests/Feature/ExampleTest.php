<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        $this->seed();
        foreach (['/', '/profil', '/infografis', '/pemerintahan', '/berita', '/galpot', '/pelayanan', '/kontak', '/masuk', '/admin/login'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_cms_requires_staff_role(): void
    {
        $this->seed();
        $this->get('/admin')->assertRedirect('/admin/login');

        $warga = User::where('role', 'warga')->first();
        $this->actingAs($warga)->get('/admin')->assertForbidden();

        $admin = User::where('role', 'admin')->first();
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/admin/pengaturan')->assertForbidden();

        $super = User::where('role', 'super_admin')->first();
        $this->actingAs($super)->get('/admin/pengaturan')->assertOk();
    }
}
