<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CentralDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create central super admin user
        User::updateOrCreate(
            ['email' => 'superadmin@pos.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
            ]
        );

        // 2. Create Tenants & Domains (Commented out for manual demonstration)
        /*
        $tenants = [
            [
                'id' => 'dmart',
                'company_name' => 'D-Mart',
                'domain' => 'dmart.localhost',
            ],
            [
                'id' => 'vishal',
                'company_name' => 'Vishal Mega Mart',
                'domain' => 'vishal.localhost',
            ],
            [
                'id' => 'reliance',
                'company_name' => 'Reliance Smart',
                'domain' => 'reliance.localhost',
            ],
        ];

        foreach ($tenants as $t) {
            $tenant = Tenant::updateOrCreate(
                ['id' => $t['id']],
                [
                    'company_name' => $t['company_name'],
                    'status' => 'active'
                ]
            );

            // Create Domain
            if ($tenant->wasRecentlyCreated || !$tenant->domains()->where('domain', $t['domain'])->exists()) {
                $tenant->domains()->create(['domain' => $t['domain']]);
            }
        }
        */
    }
}
