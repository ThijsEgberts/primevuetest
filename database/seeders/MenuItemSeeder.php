<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use App\Models\WebPage;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        //leftmost top-level item
        MenuItem::factory()->create([
            'label' => 'Home',
            'parent_id' => null,
            'left_neighbour_id' => null,
            'web_page_id' => WebPage::where('slug', 'home')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Agenda',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Home')->first()->id,
            'web_page_id' => WebPage::where('slug', 'agenda')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Dashboard',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Agenda')->first()->id,
            'web_page_id' => WebPage::where('slug', 'dashboard')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Member list',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Dashboard')->first()->id,
            'web_page_id' => WebPage::where('slug', 'member-list')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Signup',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Member list')->first()->id,
            'web_page_id' => WebPage::where('slug', 'signup')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Zekeringen',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Signup')->first()->id,
            'web_page_id' => WebPage::where('slug', 'zekeringen')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Library',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Zekeringen')->first()->id,
            'web_page_id' => WebPage::where('slug', 'library')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Management',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Library')->first()->id,
            'web_page_id' => WebPage::where('slug', 'management')->first()->id,
        ]);

        MenuItem::factory()->create([
            'label' => 'Courses',
            'parent_id' => null,
            'left_neighbour_id' => MenuItem::where('label', 'Management')->first()->id,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([
            'label' => 'Course Overview',
            'parent_id' => MenuItem::where('label', 'Courses')->first()->id,
            'left_neighbour_id' => null,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([
            'label' => 'Indoor Toprope',
            'parent_id' => MenuItem::where('label', 'Course Overview')->first()->id,
            'left_neighbour_id' => null,
            'web_page_id' => WebPage::where('slug', 'indoor-toprope')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Indoor Lead',
            'parent_id' => MenuItem::where('label', 'Course Overview')->first()->id,
            'left_neighbour_id' => MenuItem::where('label', 'Indoor Toprope')->first()->id,
            'web_page_id' => WebPage::where('slug', 'indoor-lead')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Outdoor Single Pitch',
            'parent_id' => MenuItem::where('label', 'Course Overview')->first()->id,
            'left_neighbour_id' => MenuItem::where('label', 'Indoor Lead')->first()->id,
            'web_page_id' => WebPage::where('slug', 'outdoor-single-pitch')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Outdoor Multi Pitch',
            'parent_id' => MenuItem::where('label', 'Course Overview')->first()->id,
            'left_neighbour_id' => MenuItem::where('label', 'Outdoor Single Pitch')->first()->id,
            'web_page_id' => WebPage::where('slug', 'outdoor-multi-pitch')->first()->id,
        ]);
        MenuItem::factory()->create([
            'label' => 'Becoming an instructor',
            'parent_id' => MenuItem::where('label', 'Courses')->first()->id,
            'left_neighbour_id' => MenuItem::where('label', 'Course Overview')->first()->id,
            'web_page_id' => WebPage::where('slug', 'become-an-instructor')->first()->id,
        ]);
    }
}
