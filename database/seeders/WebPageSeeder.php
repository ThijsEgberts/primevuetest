<?php

namespace Database\Seeders;

use App\Models\WebPage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WebPageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->createSpecialPages();

        //course pages
        WebPage::factory()->create([
            'title' => 'Course overview',
            'slug' => 'course-overview',
            'content' => '<p>This is some course content!</p>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
        WebPage::factory()->create([
            'title' => 'Indoor Toprope',
            'slug' => 'indoor-toprope',
            'content' => '<p>Info about indoor toprope</p>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
        WebPage::factory()->create([
            'title' => 'Indoor Lead',
            'slug' => 'indoor-lead',
            'content' => '<p>Info about indoor lead</p>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
        WebPage::factory()->create([
            'title' => 'Outdoor Single Pitch',
            'slug' => 'outdoor-single-pitch',
            'content' => '<p>Info about OV-SP</p>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
        WebPage::factory()->create([
            'title' => 'Outdoor Multi Pitch',
            'slug' => 'outdoor-multi-pitch',
            'content' => '<p>Info about OV-MP</p>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
        WebPage::factory()->create([
            'title' => 'Becoming an instructor',
            'slug' => 'become-an-instructor',
            'content' => '<p>Some info about becoming an instructor here</p>',
            'slug_is_editable' => true,
            'deletable' => true,
        ]);
    }

    private function createSpecialPages(): void
    {
        WebPage::factory()->create([
            'title' => 'Home',
            'slug' => 'home',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Agenda',
            'slug' => 'agenda',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Test dashboard',
            'slug' => 'dashboard',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Member list',
            'slug' => 'member-list',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Sign up',
            'slug' => 'signup',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Zekeringen',
            'slug' => 'zekeringen',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Library',
            'slug' => 'library',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
        WebPage::factory()->create([
            'title' => 'Management',
            'slug' => 'management',
            'content' => '',
            'slug_is_editable' => false,
            'deletable' => false,
        ]);
    }
}
