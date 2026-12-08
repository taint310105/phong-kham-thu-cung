<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    public function test_admin_dashboard_and_cms_pages_render(): void
    {
        $admin = $this->admin();

        foreach ([
            '/admin',
            '/admin/bai-viet',
            '/admin/dich-vu',
            '/admin/hinh-anh',
            '/admin/lich-hen',
            '/admin/nguoi-dung',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_admin_create_forms_render(): void
    {
        $admin = $this->admin();

        foreach ([
            '/admin/bai-viet/create',
            '/admin/dich-vu/create',
            '/admin/hinh-anh/create',
            '/admin/nguoi-dung/create',
        ] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}
