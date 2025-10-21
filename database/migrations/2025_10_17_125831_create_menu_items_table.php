<?php

use App\Models\WebPage;
use App\Models\MenuItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->foreignIdFor(MenuItem::class, 'parent_id')->nullable();
            $table->foreignIdFor(MenuItem::class, 'left_neighbour_id')->nullable();
            $table->foreignIdFor(WebPage::class)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
