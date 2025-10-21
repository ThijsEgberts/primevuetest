<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'label',
        'parent_id',
        'left_neighbour_id',
        'web_page_id',
    ];

    //add this attribute to JSON serialization
    protected $appends = [
        'expanded',
        'children',
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'parent_id');
    }

    public function leftNeighbour(): BelongsTo
    {
        return $this->belongsTo(MenuItem::class, 'left_neighbour_id');
    }

    public function webPage(): BelongsTo
    {
        return $this->belongsTo(WebPage::class);
    }

    protected function children(): Attribute
    {
        return new Attribute(
            get: fn () => [],
            set: fn ($value) => $value,
        );
    }

    //this attribute is needed for the frontend tree renderer so it's convenient to add it here
    protected function expanded(): Attribute
    {
        return new Attribute(
            get: fn () => true,
        );
    }
}
