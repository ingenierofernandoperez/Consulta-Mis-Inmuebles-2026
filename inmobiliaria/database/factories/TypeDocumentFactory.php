<?php

namespace Database\Factories;

use App\Models\TypeDocument;
use Illuminate\Database\Eloquent\Factories\Factory;

class TypeDocumentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = TypeDocument::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'name' => $this->faker->randomElement(['Tarjeta de Identidad', 'Cédula de Ciudadanía', 'Cédula de Extranjería', 'Pasaporte', 'Número de Identificación Personal', 'Número de Identificación Tributario', 'Sin Información']),
            'prefix' => $this->faker->randomElement(['TI', 'CC', 'CE', 'P', 'NIP', 'NIT', 'SI']),
        ];
    }
}
