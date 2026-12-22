<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Models\User;
use App\Services\AdminAccounts;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class AdminAccountsTest extends TestCase
{
    public function test_password_confirmation_is_required_for_the_first_admin(): void
    {
        $this->artisan('tdu:create-admin')
            ->expectsQuestion('Họ tên', 'Test')
            ->expectsQuestion('Email', 'test@example.invalid')
            ->expectsQuestion('Mật khẩu (ít nhất 12 ký tự, có chữ và số)', 'Test9'.bin2hex(random_bytes(10)))
            ->expectsQuestion('Nhập lại mật khẩu', 'Test9'.bin2hex(random_bytes(10)))
            ->assertFailed();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_another_admin_can_reset_password_then_delete_an_unused_account(): void
    {
        $actor = $this->createUser('admin');
        $this->actingAs($actor);
        $target = User::create(['name' => 'Other', 'email' => 'other@example.invalid', 'password' => bin2hex(random_bytes(18)), 'role' => 'user', 'is_active' => true]);
        $password = 'Test9'.bin2hex(random_bytes(10));
        Livewire::test(EditUser::class, ['record' => $target->id])
            ->set('data.password', $password)->call('save')->assertHasNoFormErrors();
        $this->assertTrue(Hash::check($password, $target->fresh()->password));
        Livewire::test(EditUser::class, ['record' => $target->id])->callAction('delete');
        $this->assertModelMissing($target);
        $this->assertModelExists($actor);
    }

    public function test_stale_admin_cannot_remove_the_remaining_admin(): void
    {
        $actor = $this->createUser('admin');
        $target = User::create(['name' => 'Other', 'email' => 'other@example.invalid', 'password' => bin2hex(random_bytes(18)), 'role' => 'admin', 'is_active' => true]);
        $accounts = app(AdminAccounts::class);
        $accounts->update($target, $actor, ['is_active' => false]);
        $this->expectException(HttpException::class);
        $accounts->delete($actor, $target);
    }

    public function test_initial_account_requires_confirmation_and_does_not_reset_existing_admin(): void
    {
        $password = 'Test9'.bin2hex(random_bytes(10));
        $this->artisan('tdu:create-admin')
            ->expectsQuestion('Họ tên', 'Admin')
            ->expectsQuestion('Email', 'admin@example.invalid')
            ->expectsQuestion('Mật khẩu (ít nhất 12 ký tự, có chữ và số)', $password)
            ->expectsQuestion('Nhập lại mật khẩu', $password)
            ->assertSuccessful();

        $admin = User::sole();
        $this->assertTrue($admin->isAdmin() && $admin->is_active);
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->artisan('tdu:create-admin')->assertFailed();
        $this->assertSame($admin->password, User::sole()->password);
    }

    public function test_new_users_default_to_user_and_weak_password_is_rejected(): void
    {
        $this->actingAs($this->createUser('admin'));
        Livewire::test(CreateUser::class)->assertSet('data.role', 'user')
            ->fillForm(['name' => 'Test', 'email' => 'new@example.invalid', 'password' => 'short'])
            ->call('create')->assertHasFormErrors(['password']);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_self_lock_demotion_and_deletion_are_blocked(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin);
        foreach (['role' => 'user', 'is_active' => false] as $field => $value) {
            Livewire::test(EditUser::class, ['record' => $admin->id])
                ->assertActionHidden('delete')
                ->set('data.'.$field, $value)->call('save')->assertHasFormErrors([$field]);
        }
        $this->assertFalse(app(AdminAccounts::class)->delete($admin, $admin));
        $this->assertSame('admin', $admin->fresh()->role);
        $this->assertTrue($admin->fresh()->is_active);
    }

    public function test_locking_another_account_preserves_password_and_revokes_only_its_sessions(): void
    {
        $actor = $this->createUser('admin');
        $target = User::create(['name' => 'Other', 'email' => 'other@example.invalid', 'password' => bin2hex(random_bytes(18)), 'role' => 'admin', 'is_active' => true]);
        foreach ([$actor, $target] as $account) {
            DB::table('sessions')->insert(['id' => 'session-'.$account->id, 'user_id' => $account->id, 'payload' => '', 'last_activity' => time()]);
        }
        $this->actingAs($actor);
        config(['session.driver' => 'database']);
        Livewire::test(EditUser::class, ['record' => $target->id])
            ->assertSet('data.password', null)
            ->set('data.is_active', false)->call('save')->assertHasNoFormErrors();

        $this->assertFalse($target->fresh()->is_active);
        $this->assertSame($target->password, $target->fresh()->password);
        $this->assertNotNull($target->fresh()->getRememberToken());
        $this->assertDatabaseMissing('sessions', ['user_id' => $target->id]);
        $this->assertDatabaseHas('sessions', ['user_id' => $actor->id]);
    }
}
