<?php

namespace Database\Factories;

use App\Models\WebPage;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class WebPageFactory extends Factory
{
    protected $model = WebPage::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->words(2),
            'slug' => $this->faker->slug,
            'content' => $this->faker->paragraphs(6, true),
            'slug_is_editable' => true,
            'deletable' => true,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
