<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            ['name' => 'Chidinma Eze', 'email' => 'chidinma.eze@example.com', 'phone' => '08011112222'],
            ['name' => 'Ibrahim Musa', 'email' => 'ibrahim.musa@example.com', 'phone' => '08033334444'],
            ['name' => 'Grace Adebayo', 'email' => 'grace.adebayo@example.com', 'phone' => '08055556666'],
        ];

        foreach ($customers as $customer) {
            User::updateOrCreate(['email' => $customer['email']], [
                'name' => $customer['name'],
                'phone' => $customer['phone'],
                'password' => 'password',
                'is_admin' => false,
            ]);
        }
    }
}
