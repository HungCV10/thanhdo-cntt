<?php

namespace App\Policies;

use App\Models\AdminAuditEntry;
use App\Models\User;

class AdminAuditEntryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() && $user->is_active;
    }

    public function view(User $user, AdminAuditEntry $record): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, AdminAuditEntry $record): bool
    {
        return false;
    }

    public function delete(User $user, AdminAuditEntry $record): bool
    {
        return false;
    }

    public function deleteAny(User $user): bool
    {
        return false;
    }
}
