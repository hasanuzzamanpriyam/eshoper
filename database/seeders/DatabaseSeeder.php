<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call([
            AdminLoginSeeder::class,
            PaymentGatewaysTableSeeder::class,
            BusinessSettingsDefaultSeeder::class,
            BlogRbacSeeder::class,
            OrderManagerSeeder::class,
        ]);
    }
}
