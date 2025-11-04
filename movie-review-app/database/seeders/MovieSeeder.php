<?php

namespace Database\Seeders;

use App\Models\Movie;
use App\Models\Review;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $movies = [
            [
                'title' => 'The Shawshank Redemption',
                'description' => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
                'director' => 'Frank Darabont',
                'release_year' => 1994,
                'genre' => 'Drama',
                'poster_url' => 'https://images.unsplash.com/photo-1536440136628-849c177e76a1?w=400',
            ],
            [
                'title' => 'The Dark Knight',
                'description' => 'When the menace known as the Joker wreaks havoc and chaos on the people of Gotham, Batman must accept one of the greatest psychological and physical tests.',
                'director' => 'Christopher Nolan',
                'release_year' => 2008,
                'genre' => 'Action',
                'poster_url' => 'https://images.unsplash.com/photo-1509347528160-9a9e33742cdb?w=400',
            ],
            [
                'title' => 'Inception',
                'description' => 'A thief who steals corporate secrets through the use of dream-sharing technology is given the inverse task of planting an idea into the mind of a C.E.O.',
                'director' => 'Christopher Nolan',
                'release_year' => 2010,
                'genre' => 'Sci-Fi',
                'poster_url' => 'https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=400',
            ],
            [
                'title' => 'Pulp Fiction',
                'description' => 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence and redemption.',
                'director' => 'Quentin Tarantino',
                'release_year' => 1994,
                'genre' => 'Thriller',
                'poster_url' => 'https://images.unsplash.com/photo-1485846234645-a62644f84728?w=400',
            ],
            [
                'title' => 'Forrest Gump',
                'description' => 'The presidencies of Kennedy and Johnson, the Vietnam War, and other historical events unfold from the perspective of an Alabama man.',
                'director' => 'Robert Zemeckis',
                'release_year' => 1994,
                'genre' => 'Drama',
                'poster_url' => 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=400',
            ],
        ];

        foreach ($movies as $movieData) {
            $movie = Movie::create($movieData);

            // Add some sample reviews
            $reviews = [
                [
                    'reviewer_name' => 'John Doe',
                    'rating' => 5,
                    'review_text' => 'Absolutely amazing! One of the best movies I have ever seen. The storytelling is phenomenal and the acting is superb.',
                ],
                [
                    'reviewer_name' => 'Jane Smith',
                    'rating' => 4,
                    'review_text' => 'Great movie with excellent direction. Highly recommend watching it. Some parts could be better but overall fantastic.',
                ],
                [
                    'reviewer_name' => 'Mike Johnson',
                    'rating' => 5,
                    'review_text' => 'A masterpiece! This movie sets the standard for its genre. Every scene is crafted with precision and care.',
                ],
            ];

            foreach ($reviews as $reviewData) {
                $reviewData['movie_id'] = $movie->id;
                Review::create($reviewData);
            }

            // Update movie rating
            $movie->updateRating();
        }
    }
}
