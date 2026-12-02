<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Purchase;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            StorageOptionsSeeder::class,
            IphoneModelsSeeder::class,
            ColorsSeeder::class,
            SuppliersSeeder::class,
        ]);
        // Customer::factory(10)->create();
        // Purchase::factory(10)->create();
        // Usuario demo solo en local. En producción crea el tuyo con:
        // php artisan make:filament-user
        if (app()->environment('local')) {
            User::query()->updateOrCreate(
                ['email' => 'admin@example.com'],
                ['name' => 'Demo Admin', 'password' => bcrypt('password')],
            );
        }
    }
}
