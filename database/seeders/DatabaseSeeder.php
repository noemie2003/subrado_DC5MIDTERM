<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Appointment;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a test user
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create test appointments for the user
        Appointment::create([
            'patient_name' => 'John Doe',
            'doctor_name' => 'Dr. Sarah Smith',
            'appointment_datetime' => now()->addDays(2)->setTime(10, 0),
            'status' => 'Scheduled',
            'notes' => 'Regular checkup',
            'user_id' => $user->id,
        ]);

        Appointment::create([
            'patient_name' => 'Jane Smith',
            'doctor_name' => 'Dr. Michael Johnson',
            'appointment_datetime' => now()->addDays(3)->setTime(14, 30),
            'status' => 'Scheduled',
            'notes' => 'Dental exam',
            'user_id' => $user->id,
        ]);

        Appointment::create([
            'patient_name' => 'Robert Brown',
            'doctor_name' => 'Dr. Emily Davis',
            'appointment_datetime' => now()->addDays(1)->setTime(11, 15),
            'status' => 'Confirmed',
            'notes' => 'Follow-up visit',
            'user_id' => $user->id,
        ]);

        Appointment::create([
            'patient_name' => 'Lisa Anderson',
            'doctor_name' => 'Dr. James Wilson',
            'appointment_datetime' => now()->addDays(5)->setTime(9, 0),
            'status' => 'Scheduled',
            'notes' => 'Eye test',
            'user_id' => $user->id,
        ]);

        Appointment::create([
            'patient_name' => 'David Martin',
            'doctor_name' => 'Dr. Sarah Smith',
            'appointment_datetime' => now()->addDays(4)->setTime(15, 45),
            'status' => 'Pending',
            'notes' => 'Consultation',
            'user_id' => $user->id,
        ]);
    }
}
