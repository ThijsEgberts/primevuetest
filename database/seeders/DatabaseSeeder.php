<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\WebPage;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Book::factory()->count(10)->create();

        WebPage::factory()->create([
            'title' => 'Courses',
            'slug' => 'courses',
            'content' => '<p>This is some course content!</p><p>And this is a second paragraph!</p><h1>And this is a heading</h1>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
        WebPage::factory()->create([
            'title' => 'Instructors',
            'slug' => 'instructors',
            'content' => '<ol><li>1<ol><li>2<ol><li>3<ol><li>4<ol><li>5<ol><li>6<ol><li>7<ol><li>8<ol><li>9</li></ol></li></ol></li></ol></li></ol></li></ol></li></ol></li></ol></li></ol></li></ol>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
//        WebPage::factory()->count(10)->create();

        $this->call(MenuItemSeeder::class);
    }
}
