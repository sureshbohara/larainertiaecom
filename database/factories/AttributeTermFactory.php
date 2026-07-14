<?php

namespace Database\Factories;

use App\Models\AttributeTerm;
use App\Models\Attribute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\AttributeTerm>
 */
class AttributeTermFactory extends Factory
{
    protected $model = AttributeTerm::class;

    public function definition(): array
    {
        return [
            'attribute_id' => Attribute::factory(),
            'name' => $this->faker->word(),
        ];
    }
}