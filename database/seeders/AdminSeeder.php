<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => env('TRUCKFLOW_ADMIN_EMAIL', 'eggplant@gmail.com')],
            [
                'name' => env('TRUCKFLOW_ADMIN_NAME', 'TruckFlow Super Admin'),
                'password' => env('TRUCKFLOW_ADMIN_PASSWORD', 'Xml@2023*'),
                'is_superadmin' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
