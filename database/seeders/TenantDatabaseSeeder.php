<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Store;
use App\Models\Category;
use App\Models\Product;
use App\Models\Inventory;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class TenantDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Reset Spatie Permission Cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // 2. Create Permissions
        $permissions = [
            'view stores', 'manage stores',
            'view products', 'manage products',
            'view inventory', 'manage inventory', 'transfer inventory', 'adjust inventory',
            'pos billing',
            'view reports',
            'view users', 'manage users'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 3. Create Roles & Sync Permissions
        $headOfficeRole = Role::firstOrCreate(['name' => 'Head Office']);
        $headOfficeRole->syncPermissions(Permission::all());

        $storeManagerRole = Role::firstOrCreate(['name' => 'Store Manager']);
        $storeManagerRole->syncPermissions([
            'view products',
            'view inventory', 'manage inventory', 'adjust inventory',
            'pos billing',
            'view reports'
        ]);

        $cashierRole = Role::firstOrCreate(['name' => 'Cashier']);
        $cashierRole->syncPermissions([
            'view products',
            'view inventory',
            'pos billing'
        ]);

        // 4. Seed Stores depending on current Tenant
        $tenantId = tenant('id');
        $storeNames = [];

        if ($tenantId === 'dmart') {
            $storeNames = ['Chandigarh', 'Panchkula', 'Delhi', 'Jaipur'];
        } elseif ($tenantId === 'vishal') {
            $storeNames = ['Panchkula Vishal', 'Delhi Vishal'];
        } else {
            $storeNames = ['Chandigarh Reliance', 'Mumbai Reliance'];
        }

        $stores = [];
        foreach ($storeNames as $name) {
            $stores[] = Store::firstOrCreate(
                ['name' => $name],
                [
                    'address' => $name . " Sector 17",
                    'phone' => '9876543210'
                ]
            );
        }

        // 5. Seed Users
        // Head Office User (No store associated, views all stores)
        $hoUser = User::updateOrCreate(
            ['email' => "headoffice@{$tenantId}.com"],
            [
                'name' => Str::title($tenantId) . ' HO User',
                'password' => Hash::make('password'),
                'store_id' => null,
            ]
        );
        $hoUser->assignRole($headOfficeRole);

        // Store Managers and Cashiers for each store
        foreach ($stores as $store) {
            $storeSlug = Str::slug($store->name);

            // Store Manager
            $manager = User::updateOrCreate(
                ['email' => "manager.{$storeSlug}@{$tenantId}.com"],
                [
                    'name' => $store->name . ' Manager',
                    'password' => Hash::make('password'),
                    'store_id' => $store->id,
                ]
            );
            $manager->assignRole($storeManagerRole);

            // Cashier
            $cashier = User::updateOrCreate(
                ['email' => "cashier.{$storeSlug}@{$tenantId}.com"],
                [
                    'name' => $store->name . ' Cashier',
                    'password' => Hash::make('password'),
                    'store_id' => $store->id,
                ]
            );
            $cashier->assignRole($cashierRole);
        }

        // 6. Seed Categories
        $grocery = Category::firstOrCreate(['name' => 'Grocery'], ['description' => 'Daily essential groceries']);
        $electronics = Category::firstOrCreate(['name' => 'Electronics'], ['description' => 'Devices and gadgets']);
        $clothing = Category::firstOrCreate(['name' => 'Clothing'], ['description' => 'Apparels and clothing']);

        // 7. Seed Products
        $productsData = [
            [
                'name' => 'Premium Milk 1L',
                'sku' => 'MILK001',
                'barcode' => '111111',
                'price' => 60.00,
                'cost' => 45.00,
                'category_id' => $grocery->id,
            ],
            [
                'name' => 'Wheat Bread 400g',
                'sku' => 'BREAD001',
                'barcode' => '222222',
                'price' => 40.00,
                'cost' => 30.00,
                'category_id' => $grocery->id,
            ],
            [
                'name' => 'Smart LED TV 32"',
                'sku' => 'LED32TV',
                'barcode' => '333333',
                'price' => 15000.00,
                'cost' => 12000.00,
                'category_id' => $electronics->id,
            ],
            [
                'name' => 'Cotton Polo T-Shirt',
                'sku' => 'POLOTSHIRT',
                'barcode' => '444444',
                'price' => 499.00,
                'cost' => 300.00,
                'category_id' => $clothing->id,
            ]
        ];

        $products = [];
        foreach ($productsData as $pData) {
            $products[] = Product::firstOrCreate(['sku' => $pData['sku']], $pData);
        }

        // 8. Seed Inventory
        foreach ($stores as $store) {
            foreach ($products as $product) {
                // Determine stock based on category
                $stock = ($product->category_id === $grocery->id) ? 100 : 10;
                
                Inventory::firstOrCreate(
                    ['store_id' => $store->id, 'product_id' => $product->id],
                    ['stock_quantity' => $stock]
                );
            }
        }

        // 9. Seed Suppliers and Customers
        Supplier::firstOrCreate(
            ['name' => 'Supreme Distribution'],
            [
                'contact_name' => 'Rajesh Kumar',
                'email' => 'supreme@dist.com',
                'phone' => '9988776655'
            ]
        );
        Supplier::firstOrCreate(
            ['name' => 'Global Tech Wholesalers'],
            [
                'contact_name' => 'Amit Sharma',
                'email' => 'global@tech.com',
                'phone' => '8877665544'
            ]
        );

        Customer::firstOrCreate(['phone' => '9999999999'], ['name' => 'Loyal Customer', 'email' => 'customer1@gmail.com']);
        Customer::firstOrCreate(['phone' => '8888888888'], ['name' => 'Walk-in Customer', 'email' => 'customer2@gmail.com']);
    }
}
