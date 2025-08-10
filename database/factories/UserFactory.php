<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    
    public function definition()
    {
        return [

            'nama' => $this->faker->name(),
            'job' => $this->faker->jobTitle(),
            'nohp' => $this->faker->phoneNumber(),
            'username' => $this->faker->unique()->safeEmail(),
            'password' => bcrypt('${1:12345'), // password
            'role' => $this->faker->randomElement(['0', '1']),
            'remember_token' => Str::random(60),
            'account_status' => $this->faker->randomElement(['0', '1']),
            'blokir' => $this->faker->randomElement(['0', '1']),

            // 'nama' => 'Administrator',
            // 'job' => 'Admin',
            // 'nohp' => '083154800533',
            // 'username' => 'admin@stitusa.ac.id',
            // 'password' => bcrypt('admin'), // password
            // 'role' => '1',
            // 'remember_token' => Str::random(64),
            // 'account_status' => '1',
            // 'last_login_at' => $this->faker->dateTime(),
            // 'last_login_ip' => '127.0.0.1',

        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     *
     * @return \Illuminate\Database\Eloquent\Factories\Factory
     */
    public function unverified()
    {
        return $this->state(function (array $attributes) {
            return [
                'email_verified_at' => null,
            ];
        });
    }
}
