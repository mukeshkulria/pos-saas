<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Sale;
use Illuminate\Auth\Access\HandlesAuthorization;

class SalePolicy
{
    use HandlesAuthorization;

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Head Office', 'Store Manager', 'Cashier']);
    }

    public function view(User $user, Sale $sale): bool
    {
        if ($user->hasRole('Head Office')) {
            return true;
        }

        return $user->store_id === $sale->store_id;
    }

    public function create(User $user): bool
    {
        // Only managers and cashiers assigned to a store can create sales
        return $user->hasAnyRole(['Store Manager', 'Cashier']) && $user->store_id !== null;
    }

    public function viewReports(User $user): bool
    {
        return $user->hasAnyRole(['Head Office', 'Store Manager']);
    }
}
