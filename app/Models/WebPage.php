<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'slug_is_editable',
        'deletable',
    ];

    protected function casts(): array
    {
        return [
            'slug_is_editable' => 'boolean',
            'deletable' => 'boolean',
        ];
    }
}
