<?php

namespace App\Models\Old;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OldBook extends Model
{
    use SoftDeletes;

    protected $connection = 'old_database_mysql';
    protected $table = 'books';

    protected $fillable = [
        'title',
        'year',
        'country',
        'type',
        'code',
    ];
}
