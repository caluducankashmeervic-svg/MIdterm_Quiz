<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'movie_id',
        'reviewer_name',
        'rating',
        'review_text'
    ];

    /**
     * Get the movie that owns the review.
     */
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }
}
