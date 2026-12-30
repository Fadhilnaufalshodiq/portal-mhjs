<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

abstract class OwnerOrAdminPolicy
{
    protected string $ownerColumn = 'user_id';

    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function update(User $user, Model $model): bool
    {
        return $this->isOwner($user, $model);
    }

    public function delete(User $user, Model $model): bool
    {
        return $this->isOwner($user, $model);
    }

    protected function isOwner(User $user, Model $model): bool
    {
        $ownerId = $model->{$this->ownerColumn} ?? null;

        return $ownerId !== null && (int) $user->id === (int) $ownerId;
    }
}