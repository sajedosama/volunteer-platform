<?php

namespace Database\Seeders;

use App\Models\Volunteer; 
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VolunteerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Volunteer::create([
        'name' => 'Sajed',
        'email' => 'Sajed@test.com',
        'phone' => '0597589209',
        'national_id' => '123456789',
        'address' => 'Gaza'
    ]);
    }
}
