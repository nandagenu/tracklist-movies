<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movie extends Model
{
    protected $table = 'movies';
    protected $fillable = [
        'title',
        'category_id',
        'release_year',
        'rate',
        'status',
        'review'
    ];

    public function category() : BelongsTo {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
