<?php

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    public function test_guest_is_redirected_to_admin_login(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
    }

    public static function accountStates(): array
    {
        return [
            'user' => ['user', true, 403],
            'inactive admin' => ['admin', false, 403],
            'active admin' => ['admin', true, 200],
        ];
    }

    #[DataProvider('accountStates')]
    public function test_admin_pages_require_an_active_admin(string $role, bool $active, int $status): void
    {
        $this->actingAs($this->createUser($role, $active));

        foreach (['/admin', '/admin/posts', '/admin/posts/create', '/admin/categories', '/admin/users'] as $page) {
            $this->get($page)->assertStatus($status);
        }
    }
}
