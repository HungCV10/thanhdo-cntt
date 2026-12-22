<?php

namespace Tests;

use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication(): Application
    {
        $app = require __DIR__.'/../bootstrap/app.php';
        $app->loadEnvironmentFrom('.env.testing');
        if ($app->configurationIsCached()) {
            throw new RuntimeException('Dừng kiểm thử vì ứng dụng đang dùng cache cấu hình.');
        }

        $app->make(Kernel::class)->bootstrap();
        if (! $app->environment('testing')
            || config('database.default') !== 'sqlite'
            || config('database.connections.sqlite.database') !== ':memory:'
            || config('database.connections.sqlite.url')) {
            throw new RuntimeException('Chỉ chạy kiểm thử trên SQLite :memory: trong môi trường testing.');
        }

        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->artisan('migrate', ['--database' => 'sqlite'])->assertSuccessful();
    }

    protected function createUser(string $role = 'user', bool $active = true): User
    {
        return User::create([
            'name' => 'Tác giả thử nghiệm',
            'email' => 'author@example.invalid',
            'password' => bin2hex(random_bytes(24)),
            'role' => $role,
            'is_active' => $active,
        ]);
    }
}
