# Movie Review Application

A complete movie review application built with Laravel, featuring a 5-star rating system, CRUD operations, and a modern UI.

## Features

- **Movie Management**: Add, view, edit, and delete movies
- **5-Star Rating System**: Interactive star rating for reviews
- **Review System**: Users can write detailed reviews with ratings
- **Responsive Design**: Modern UI built with Tailwind CSS
- **Real-time Rating Updates**: Automatic calculation of average ratings
- **Pagination**: Efficient browsing of large movie collections
- **Form Validation**: Server-side validation for all inputs
- **Flash Messages**: User-friendly success/error notifications

## Technologies Used

- **Laravel 12**: PHP framework for web applications
- **Eloquent ORM**: Database interactions and relationships
- **Blade Templates**: Laravel's templating engine
- **Tailwind CSS**: Utility-first CSS framework
- **Font Awesome**: Icon library
- **SQLite**: Lightweight database (can be changed to MySQL/PostgreSQL)

## Laravel Concepts Demonstrated

### MVC Architecture
- **Models**: `Movie` and `Review` models with Eloquent relationships
- **Views**: Blade templates in `resources/views/movies/`
- **Controllers**: `MovieController` and `ReviewController` with resource methods

### Database
- **Migrations**: Schema definitions for movies and reviews tables
- **Seeders**: Sample data for testing
- **Relationships**: One-to-many relationship (Movie has many Reviews)

### Routing
- Resource routes for movies
- Custom routes for reviews
- Route model binding

### Validation
- Request validation in controllers
- Error handling and display

### Blade Features
- Template inheritance with `@extends`
- Sections with `@section` and `@yield`
- Directives: `@if`, `@foreach`, `@for`
- Component slots with `@stack` and `@push`

## Installation

1. **Clone the repository**
   ```bash
   cd c:\wamp64\www\HELP!!
   # Project already created in movie-review-app folder
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Run migrations**
   ```bash
   php artisan migrate
   ```

5. **Seed the database** (optional - adds sample data)
   ```bash
   php artisan db:seed
   ```

6. **Start the development server**
   ```bash
   php artisan serve
   ```

7. **Access the application**
   Open your browser and navigate to `http://localhost:8000`

## Database Schema

### Movies Table
- `id`: Primary key
- `title`: Movie title
- `description`: Movie description
- `director`: Director name
- `release_year`: Year of release
- `genre`: Movie genre
- `poster_url`: URL to movie poster (optional)
- `average_rating`: Calculated average rating (0-5)
- `review_count`: Number of reviews
- `timestamps`: Created and updated timestamps

### Reviews Table
- `id`: Primary key
- `movie_id`: Foreign key to movies table
- `reviewer_name`: Name of the reviewer
- `rating`: Star rating (1-5)
- `review_text`: Review content
- `timestamps`: Created and updated timestamps

## Usage

### Adding a Movie
1. Click "Add Movie" button in the navigation
2. Fill in the movie details (title, director, year, genre, description)
3. Optionally add a poster URL
4. Click "Add Movie" to save

### Viewing Movies
- Browse all movies on the home page
- Click "View Details" on any movie card to see full details

### Writing a Review
1. Navigate to a movie's detail page
2. Scroll to the "Write a Review" section
3. Enter your name
4. Select a star rating (1-5)
5. Write your review (minimum 10 characters)
6. Click "Submit Review"

### Editing a Movie
1. Go to the movie's detail page
2. Click the "Edit" button
3. Update the movie information
4. Click "Update Movie"

### Deleting a Movie
1. Go to the movie's detail page
2. Click the "Delete" button
3. Confirm the deletion

### Deleting a Review
1. Go to the movie's detail page
2. Find the review you want to delete
3. Click the trash icon
4. Confirm the deletion

## Project Structure

```
movie-review-app/
├── app/
│   ├── Http/Controllers/
│   │   ├── MovieController.php
│   │   └── ReviewController.php
│   └── Models/
│       ├── Movie.php
│       └── Review.php
├── database/
│   ├── migrations/
│   │   ├── 2025_11_04_125538_create_movies_table.php
│   │   └── 2025_11_04_125539_create_reviews_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── MovieSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── movies/
│           ├── index.blade.php
│           ├── show.blade.php
│           ├── create.blade.php
│           └── edit.blade.php
└── routes/
    └── web.php
```

## Key Features Explained

### Star Rating System
- Interactive JavaScript-powered star selection
- Visual feedback on hover
- Displays rating labels (Poor, Fair, Good, Very Good, Excellent)
- Automatic calculation of average ratings

### Automatic Rating Updates
The `Movie` model includes an `updateRating()` method that:
- Counts total reviews
- Calculates average rating
- Updates the movie record automatically

### Validation Rules
- **Movie Title**: Required, max 255 characters
- **Director**: Required, max 255 characters
- **Release Year**: Required, between 1900 and current year + 5
- **Genre**: Required, max 255 characters
- **Description**: Required text
- **Poster URL**: Optional, must be valid URL
- **Review Rating**: Required, integer between 1-5
- **Review Text**: Required, minimum 10 characters
- **Reviewer Name**: Required, max 255 characters

## Future Enhancements

- User authentication and authorization
- User profiles and review history
- Movie search and filtering
- Advanced sorting options
- Image upload for posters
- Review editing functionality
- Like/dislike for reviews
- Movie recommendations
- API endpoints for mobile apps

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
