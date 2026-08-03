<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Store;
use Illuminate\Auth\Access\HandlesAuthorization;

class StorePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        // Head office can view all stores
        if ($user->hasRole('Head Office')) {
            return true;
        }

        // Store managers and cashiers can view stores they belong to
        return $user->store_id !== null;
    }

    public function view(User $user, Store $store): bool
    {
        if ($user->hasRole('Head Office')) {
            return true;
        }

        return $user->store_id === $store->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('Head Office');
    }

    public function update(User $user, Store $store): bool
    {
        return $user->hasRole('Head Office');
    }

    public function delete(User $user, Store $store): bool
    {
        return $user->hasRole('Head Office');
    }
}
