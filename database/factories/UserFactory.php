<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

     protected $model = User::class;

     public function definition(): array
     {
        // Password format: @ + first name + day of their birthday
        $firstName = fake()->firstName;
        $nameParts = explode(' ', $firstName);
        $concatenatedName = Str::of($nameParts[0]);
        for ($i = 1; $i < count($nameParts); $i++) {
            $concatenatedName .= Str::lower($nameParts[$i]);
        }
        $birthDate = fake()->dateTimeBetween('-14 years','-13 years');
        $formattedDate = $birthDate->format('d-m-Y');
        $day = $birthDate->format('d');
        $random_uppercase_letter = chr(rand(65, 90));
        $lastName = fake()->lastName;


        // Email without special characters
        $email = 'am'.strtolower(substr(preg_replace('/[^A-Za-z0-9]/', '', $firstName), 0, 1) . preg_replace('/[^A-Za-z0-9]/', '', $lastName)) . '@gmail.com';
        $address = fake()->city.', '.fake()->streetName;
        return [
            'fname' => $firstName,
            'm_initial' => $random_uppercase_letter,
            'lname' => $lastName,
            'birth_date' => $formattedDate,
            'address' => $address,
            'street' => fake()->streetName,
            'city' => fake()->city,
            'email' => $email,
            'email_verified_at' => now(),
            'password' => bcrypt('AM'.$concatenatedName.'123'),
            'remember_token' => Str::random(10),
        ];
     }
    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
