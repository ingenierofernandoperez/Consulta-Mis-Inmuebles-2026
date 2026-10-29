<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Gender;
use App\Models\TypeDocument;
use App\Models\TypePeople;
use App\Models\Country;
use App\Models\State;
use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = User::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->name(),
            'last_name' => $this->faker->last_name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phone_number(),
            'type_people_id' => function () {
                return factory(TypePeople::class)->create()->id;
            },
            'type_document_id' => function () {
                return factory(TypeDocument::class)->create()->id;
            },
            'document' => $this->faker->randomDigit(12),
            'country_document_id' => function () {
                return factory(Country::class)->create()->id;
            },
            'state_document_id' => function () {
                return factory(State::class)->create()->id;
            },
            'city_document_id' => function () {
                return factory(City::class)->create()->id;
            },
            'dob' => $this->facker->date($format = 'D-m-y', $max = '2021',$min = '1999'),
            'photo' => $this->faker->image('public/storage/images/users/photos',480,640, null, false),
            'gender_id' => function () {
                return factory(Gender::class)->create()->id;
            },
            'country_id' => function () {
                return factory(Country::class)->create()->id;
            },
            'state_id' => function () {
                return factory(State::class)->create()->id;
            },
            'city_id' => function () {
                return factory(City::class)->create()->id;
            },
            'address' => $this->faker->address(),
            'zipcode' => $this->faker->randomDigit(5),
            'details' => $this->faker->paragraph(5),
            'online' => $this->faker->boolean(),
            'email_verified_at' => now(),
            'password' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', // password
            'remember_token' => Str::random(10),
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
