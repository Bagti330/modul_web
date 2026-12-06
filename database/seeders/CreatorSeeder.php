<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        User::forceCreate([
            'name' => 'Creator FlipPlay',
            'email' => 'creator@flipplay.com',
            'password' => '11223344',
            'role' => 'creator',
        ]);
    }
}
