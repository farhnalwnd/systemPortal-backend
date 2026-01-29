<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\menu_mgt>
 */
class menu_mgtFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'menu_name' => $this->faker->word(),
            'module_id' => \App\Models\modul_mgt::factory(),
            'content_id' => \App\Models\content_mgt::factory(),
            'display_order' => $this->faker->numberBetween(1, 100),
            'menu_level' => $this->faker->numberBetween(1, 5),
            'is_active' => $this->faker->boolean(),
        ];
    }
}
