<?php

namespace Database\Factories;

use App\Models\MenuItem;
use App\Models\WebPage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class MenuItemFactory extends Factory
{
    protected $model = MenuItem::class;

    public function definition(): array
    {
        //TODO make this work with existing relations
        return [
            'label' => $this->faker->word(),
            'parent_id' => $this->faker->randomNumber(),
            'left_neighbour_id' => $this->faker->randomNumber(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),

            'web_page_id' => WebPage::factory(),
        ];
    }
}
