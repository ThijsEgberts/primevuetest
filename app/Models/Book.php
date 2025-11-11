<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperBook
 */
class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'year',
        'code',
        'country',
        'type',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }
}
