<?php

namespace Database\Factories;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $checkIn  = $this->faker->dateTimeBetween('-2 months', '+1 month');
        $nights   = $this->faker->numberBetween(1, 7);
        $checkOut = (clone $checkIn)->modify("+{$nights} days");

        $room = Room::inRandomOrder()->first();

        return [
            'user_id'          => User::where('role', 'client')->inRandomOrder()->first()?->id,
            'room_id'          => $room?->id,
            'check_in'         => $checkIn->format('Y-m-d'),
            'check_out'        => $checkOut->format('Y-m-d'),
            'nights'           => $nights,
            'total_amount'     => $nights * ($room?->price_per_night ?? 2000),
            'status'           => $this->faker->randomElement(['confirmed', 'confirmed', 'confirmed', 'cancelled']),
            'special_requests' => $this->faker->optional()->sentence(),
            'booking_ref'      => 'VB-' . strtoupper(Str::random(8)),
        ];
    }
}