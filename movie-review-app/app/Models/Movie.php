<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'director',
        'release_year',
        'genre',
        'poster_url',
        'average_rating',
        'review_count'
    ];

    /**
     * Get the reviews for the movie.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Update the average rating and review count for the movie.
     */
    public function updateRating()
    {
        $this->review_count = $this->reviews()->count();
        $this->average_rating = $this->reviews()->avg('rating') ?? 0;
        $this->save();
    }
}
