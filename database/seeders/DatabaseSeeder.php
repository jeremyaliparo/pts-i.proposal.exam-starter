<?php

namespace Database\Seeders;

use App\Enums\Division;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $accounts = [
            ['name' => 'Pia Proponent', 'email' => 'proponent@example.test', 'role' => Role::Proponent, 'division' => Division::RICUD],
            ['name' => 'Carlo Chief', 'email' => 'chief@example.test', 'role' => Role::DivisionChief, 'division' => Division::RICUD],
            ['name' => 'Sofia Senior', 'email' => 'senior@example.test', 'role' => Role::SeniorOfficer, 'division' => Division::RICUD],
            ['name' => 'Marco Manager', 'email' => 'pm@example.test', 'role' => Role::ProjectManager, 'division' => Division::RICUD],
            ['name' => 'Rita Proponent', 'email' => 'proponent2@example.test', 'role' => Role::Proponent, 'division' => Division::RDMD],
            ['name' => 'Dina Chief', 'email' => 'chief2@example.test', 'role' => Role::DivisionChief, 'division' => Division::RDMD],
            ['name' => 'Samuel Senior', 'email' => 'senior2@example.test', 'role' => Role::SeniorOfficer, 'division' => Division::RDMD],
            ['name' => 'Mila Manager', 'email' => 'pm2@example.test', 'role' => Role::ProjectManager, 'division' => Division::RDMD],
        ];

        foreach ($accounts as $account) {
            User::factory()->create([
                ...$account,
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]);
        }
    }
}
