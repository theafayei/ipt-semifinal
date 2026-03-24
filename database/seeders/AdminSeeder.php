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
      
        User::create([
            'name'     => 'Admin',
            'email'    => 'admin@venuebook.com',
            'password' => Hash::make('password12345'),
            'role'     => 'admin',
        ]);

        
        $clients = [
            ['name' => 'Althea Faye Dumalaoron',  'email' => 'theafaye@email.com'],
            ['name' => 'Khloe Vanderwood',    'email' => 'nikhole@email.com'],
            ['name' => 'Thea Rebucas',     'email' => 'rebb@email.com'],
            ['name' => 'Divine SongWei',     'email' => 'weilong@email.com'],
            ['name' => 'Barbie Que',     'email' => 'bbq@email.com'],
            ['name' => 'Faye Cemine',     'email' => 'cemine@email.com'],
            ['name' => 'Jane Doe',     'email' => 'test1@email.com'],
            ['name' => 'John Juan',     'email' => 'juantest2@email.com'],
            ['name' => 'Micha Shclemming',     'email' => 'micaah@email.com'],
        ];

        foreach ($clients as $client) {
            User::create([
                'name'     => $client['name'],
                'email'    => $client['email'],
                'password' => Hash::make('password'),
                'role'     => 'client',
            ]);
        }

      
        Room::factory(20)->create();

        
        $clientIds = User::where('role', 'client')->pluck('id');
        $rooms     = Room::all();
        $statuses  = ['confirmed', 'confirmed', 'confirmed', 'cancelled'];

        \Illuminate\Database\Eloquent\Model::withoutEvents(function () use ($clientIds, $rooms, $statuses) {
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
        });
    }
}