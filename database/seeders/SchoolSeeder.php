<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $school = School::firstOrCreate([
            'name' => 'Default School',
        ], [
            'address' => '123 School Street',
            'contact_email' => 'admin@school.com',
        ]);

        $admin = User::firstOrCreate([
            'email' => 'admin@school.com',
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'school_id' => $school->id,
        ]);

        $admin->assignRole('super-admin');
    }
}
