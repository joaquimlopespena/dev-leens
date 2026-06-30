<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database with default roles.
     *
     * @return void
     */
    public function run(): void
    {
        // Seed default CTO user
        User::factory()->cto()->create([
            'name' => 'CTO DevLeens',
            'email' => 'cto@devleens.com',
        ]);

        // Seed default Recruiter user
        User::factory()->create([
            'name' => 'Recruiter DevLeens',
            'email' => 'recruiter@devleens.com',
        ]);
    }
}
