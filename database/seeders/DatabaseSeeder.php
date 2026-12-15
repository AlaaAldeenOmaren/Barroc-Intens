<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Cose\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash as FacadesHash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            TicketSeeder::class,
        ]);

        $adminRole = Role::where('name', 'Admin')->first();
        $maintenanceRole = Role::where('name', 'Hoofd Maintenance')->first();
        $klantenserviceRole = Role::where('name', 'Klantenservice')->first();

        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name' => 'Admin User',
                'password' => 'password',
                'role_id' => $adminRole?->id,
            ]


        );

        User::firstOrCreate(
            ['email' => 'maintenance@test.com'],
            [
                'name' => 'Maintenance User',
                'password' => 'password',
                'role_id' => $maintenanceRole?->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'klantenservice@test.com'],
            [
                'name' => 'Klantenservice User',
                'password' => 'password',
                'role_id' => $klantenserviceRole?->id,
            ]
        );

        User::factory()->count(110)->create();
        Company::factory()->count(110)->create();
    }
}
