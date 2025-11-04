<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a newly created review in storage.
     */
    public function store(Request $request, Movie $movie)
    {
        $validated = $request->validate([
            'reviewer_name' => 'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'review_text' => 'required|string|min:10',
        ]);

        $validated['movie_id'] = $movie->id;
        
        Review::create($validated);
        
        // Update movie's average rating
        $movie->updateRating();

        return redirect()->route('movies.show', $movie)
            ->with('success', 'Review added successfully!');
    }

    /**
     * Remove the specified review from storage.
     */
    public function destroy(Review $review)
    {
        $movie = $review->movie;
        $review->delete();
        
        // Update movie's average rating
        $movie->updateRating();

        return redirect()->route('movies.show', $movie)
            ->with('success', 'Review deleted successfully!');
    }
}
