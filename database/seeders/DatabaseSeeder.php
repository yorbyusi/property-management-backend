<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Unit;
use App\Models\Booking;
use App\Models\Billing;
use App\Models\ActivityHistory;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::factory()->create([
            'name' => 'Admin PMS',
            'email' => 'admin@pms.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Tenant
        $tenant = User::factory()->create([
            'name' => 'John Tenant',
            'email' => 'tenant@pms.com',
            'password' => Hash::make('password'),
            'role' => 'tenant',
        ]);

        // Units
        $unit1 = Unit::create([
            'name' => 'Deluxe Kost A1',
            'type' => 'Kost',
            'price' => 1500000,
            'status' => 'available',
            'description' => 'Exclusive room with private bathroom, AC, and high-speed WiFi.',
            'image_url' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&q=80&w=800'
        ]);

        $unit2 = Unit::create([
            'name' => 'Premium Room B2',
            'type' => 'Kost',
            'price' => 2000000,
            'status' => 'occupied',
            'description' => 'Premium large room with balcony view.',
            'image_url' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&q=80&w=800'
        ]);

        $unit3 = Unit::create([
            'name' => 'Studio Apartment 101',
            'type' => 'Apartment',
            'price' => 4500000,
            'status' => 'available',
            'description' => 'Modern studio apartment with kitchen set and luxury interior.',
            'image_url' => 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&q=80&w=800'
        ]);

        // Mock History
        ActivityHistory::create([
            'user_id' => $tenant->id,
            'activity_type' => 'login',
            'description' => 'Tenant logged into the system'
        ]);
    }
}
