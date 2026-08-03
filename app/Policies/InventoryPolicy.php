<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Inventory;
use Illuminate\Auth\Access\HandlesAuthorization;

class InventoryPolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Head Office', 'Store Manager', 'Cashier']);
    }

    public function view(User $user, Inventory $inventory): bool
    {
        if ($user->hasRole('Head Office')) {
            return true;
        }

        return $user->store_id === $inventory->store_id;
    }

    public function adjust(User $user, int $storeId): bool
    {
        if ($user->hasRole('Head Office')) {
            return true;
        }

        return $user->hasRole('Store Manager') && $user->store_id === $storeId;
    }

    public function transfer(User $user, int $fromStoreId): bool
    {
        if ($user->hasRole('Head Office')) {
            return true;
        }

        return $user->hasRole('Store Manager') && $user->store_id === $fromStoreId;
    }
}
