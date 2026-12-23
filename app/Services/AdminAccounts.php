<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AdminAccounts
{
    public function update(User $actor, User $target, array $data): User
    {
        return DB::transaction(function () use ($actor, $target, $data) {
            $account = $this->lockAccount($actor, $target);
            if (blank($data['password'] ?? null)) {
                unset($data['password']);
            }
            $account->fill($data);
            if ($account->is($actor) && (! $account->is_active || ! $account->isAdmin())) {
                $field = $account->is_active ? 'role' : 'is_active';
                throw ValidationException::withMessages([
                    'data.'.$field => 'Bạn không thể tự khóa hoặc hạ quyền tài khoản đang đăng nhập.',
                ]);
            }

            if ($account->isDirty(['password', 'role', 'is_active', 'email'])) {
                $account->setRememberToken(Str::random(60));
                $this->revokeSessions($account);
            }
            $account->saveOrFail();

            return $account;
        });
    }

    public function delete(User $actor, User $target): bool
    {
        return DB::transaction(function () use ($actor, $target) {
            $account = $this->lockAccount($actor, $target);
            if ($actor->is($account) || $account->posts()->withTrashed()->exists()) {
                return false;
            }
            $this->revokeSessions($account);

            return (bool) $account->delete();
        });
    }

    private function lockAccount(User $actor, User $target): User
    {
        // Luôn giữ một admin hoạt động khác với tài khoản sắp bị khóa, hạ quyền hoặc xóa.
        $accounts = User::whereKey([$actor->getKey(), $target->getKey()])
            ->orderBy('id')->lockForUpdate()->get()->keyBy('id');
        $current = $accounts->get($actor->getKey());
        abort_unless($current?->isAdmin() && $current->is_active, 403);

        return $accounts->get($target->getKey()) ?? abort(404);
    }

    private function revokeSessions(User $account): void
    {
        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))->table(config('session.table'))
                ->where('user_id', $account->getKey())->delete();
        }
    }
}
