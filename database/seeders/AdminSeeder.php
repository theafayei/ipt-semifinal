<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Room;
use App\Models\Reservation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@venuebook.com',
            'password' => bcrypt('password12345'),
            'role'     => 'admin',
        ]);

        // Create sample client accounts
        $clients = [
            ['name' => 'Juan dela Cruz',  'email' => 'juan@example.com'],
            ['name' => 'Maria Santos',    'email' => 'maria@example.com'],
            ['name' => 'Pedro Reyes',     'email' => 'pedro@example.com'],
        ];

        foreach ($clients as $client) {
            User::create([
                'name'     => $client['name'],
                'email'    => $client['email'],
                'password' => Hash::make('password'),
                'role'     => 'client',
            ]);
        }

        // Create 10 rooms using factory
        Room::factory(10)->create();

        // Create 15 reservations manually
        // (bypasses Observer so no emails fire during seeding)
        $clientIds = User::where('role', 'client')->pluck('id');
        $rooms     = Room::all();

        $statuses = ['confirmed', 'confirmed', 'confirmed', 'cancelled'];

        for ($i = 0; $i < 15; $i++) {
            $room     = $rooms->random();
            $checkIn  = now()->subDays(rand(1, 60))->addDays(rand(0, 30));
            $nights   = rand(1, 7);
            $checkOut = $checkIn->copy()->addDays($nights);
            $status   = $statuses[array_rand($statuses)];

            Reservation::create([
                'user_id'          => $clientIds->random(),
                'room_id'          => $room->id,
                'check_in'         => $checkIn->toDateString(),
                'check_out'        => $checkOut->toDateString(),
                'nights'           => $nights,
                'total_amount'     => $nights * $room->price_per_night,
                'status'           => $status,
                'special_requests' => rand(0, 1) ? fake()->sentence() : null,
                'booking_ref'      => 'VB-' . strtoupper(Str::random(8)),
            ]);
        }
    }
}