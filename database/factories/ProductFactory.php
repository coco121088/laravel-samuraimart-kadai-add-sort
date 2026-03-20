<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition()
    {
        $faker = \Faker\Factory::create('ja_JP');

        return [
            'name' => $faker->realText(10),
            'description' => $faker->realText(50),
            'price' => $faker->numberBetween(1000,200000),
            'category_id' => $faker->numberBetween(1,18),
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }
}