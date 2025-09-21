<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class BookFactory extends Factory
{
    protected $model = Book::class;
    private const BOOK_TYPES = ['Books', 'Alpine topos', 'Sport climbing topos', 'Bouldering topos'];
    public function definition(): array
    {
        return [
            'title' => $this->faker->words(3, true),
            'code' => $this->faker->bothify('?###'), //? is a letter and # is a number
            'year' => $this->faker->year(),
            'country' => $this->faker->country(),
            'type' => $this->faker->randomElement(self::BOOK_TYPES),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
