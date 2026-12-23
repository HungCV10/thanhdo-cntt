<?php

namespace App\Observers;

use App\Models\Category;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\AdminAudit;
use Illuminate\Database\Eloquent\Model;

class AdminModelObserver
{
    public function created(Model $record): void
    {
        app(AdminAudit::class)->record($this->type($record).'.created', $record);
    }

    public function updated(Model $record): void
    {
        $allowed = match (true) {
            $record instanceof User => ['name', 'email', 'password', 'role', 'is_active', 'avatar'],
            $record instanceof Category => ['name', 'slug', 'description', 'sort_order'],
            $record instanceof SiteSetting => ['key', 'value', 'group', 'type', 'label'],
        };
        $fields = array_values(array_intersect($allowed, array_keys($record->getChanges())));
        if ($fields !== []) {
            $action = $this->type($record).'.updated';
            if ($record instanceof User) {
                $action = match (true) {
                    $record->wasChanged('is_active') => $record->is_active ? 'user.unlocked' : 'user.locked',
                    $record->wasChanged('role') => 'user.role_changed',
                    $record->wasChanged('password') => 'user.password_changed',
                    default => $action,
                };
            }
            app(AdminAudit::class)->record($action, $record, $fields);
        }
    }

    public function deleted(Model $record): void
    {
        app(AdminAudit::class)->record($this->type($record).'.deleted', $record);
    }

    private function type(Model $record): string
    {
        return match (true) {
            $record instanceof User => 'user',
            $record instanceof Category => 'category',
            $record instanceof SiteSetting => 'setting',
        };
    }
}
