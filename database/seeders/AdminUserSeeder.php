<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = Str::password(16);

        User::updateOrCreate(
            ['email' => 'admin@wowcard.test'],
            [
                'name' => 'Wow Card Admin',
                'phone' => '08000000000',
                'password' => $password,
                'is_admin' => true,
            ]
        );

        $this->command->info('Admin login: admin@wowcard.test / '.$password);
    }
}
