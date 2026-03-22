<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RoomFactory extends Factory
{
    public function definition(): array
    {
        $types = ['Standard', 'Deluxe', 'Suite'];
        $type  = $this->faker->randomElement($types);

        $prices = [
            'Standard' => 2000,
            'Deluxe'   => 3500,
            'Suite'    => 7500,
        ];

        return [
            'name'            => $type . ' Room ' . $this->faker->unique()->bothify('##?'),
            'type'            => $type,
            'capacity'        => $this->faker->randomElement([2, 2, 4, 4, 6]),
            'price_per_night' => $prices[$type],
            'status'          => 'available',
            'description'     => $this->faker->sentence(10),
            'amenities'       => implode(', ', $this->faker->randomElements(
                                     ['WiFi', 'AC', 'TV', 'Hot Water', 'Mini Bar', 'Balcony', 'Safe'],
                                     $this->faker->numberBetween(3, 5)
                                 )),
        ];
    }
}