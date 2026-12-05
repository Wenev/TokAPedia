<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory()->admin()->create([
            'name' => 'Admin TokAPedia',
            'username' => 'admin',
            'email' => 'admin@tokapedia.test',
        ]);

        User::factory()->create([
            'name' => 'Member TokAPedia',
            'username' => 'member',
            'email' => 'member@tokapedia.test',
        ]);
    }
}
