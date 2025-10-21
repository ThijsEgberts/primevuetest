<?php

namespace Database\Seeders;

use App\Models\MenuItem;
use Illuminate\Database\Seeder;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        //leftmost top-level item
        MenuItem::factory()->create([ //id 1
            'label' => 'First Menu',
            'parent_id' => null,
            'left_neighbour_id' => null,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //2
            'label' => 'Second Menu',
            'parent_id' => null,
            'left_neighbour_id' => 1,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //3
            'label' => 'Third Menu',
            'parent_id' => null,
            'left_neighbour_id' => 2,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //4
            'label' => 'Fourth Menu',
            'parent_id' => null,
            'left_neighbour_id' => 3,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //5
            'label' => 'Fifth Menu',
            'parent_id' => null,
            'left_neighbour_id' => 4,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //6
            'label' => '3_1',
            'parent_id' => 3,
            'left_neighbour_id' => null,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //7
            'label' => '3_2',
            'parent_id' => 3,
            'left_neighbour_id' => 6,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //8
            'label' => '2_1',
            'parent_id' => 2,
            'left_neighbour_id' => null,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //9
            'label' => '2_2',
            'parent_id' => 2,
            'left_neighbour_id' => 8,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //10
            'label' => '2_2_1',
            'parent_id' => 9,
            'left_neighbour_id' => null,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //11
            'label' => '2_2_2',
            'parent_id' => 9,
            'left_neighbour_id' => 10,
            'web_page_id' => null,
        ]);
        MenuItem::factory()->create([ //12
            'label' => '2_1_1',
            'parent_id' => 8,
            'left_neighbour_id' => null,
            'web_page_id' => null,
        ]);

    }
}
