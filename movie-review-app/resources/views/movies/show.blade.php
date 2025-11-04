@extends('layouts.app')

@section('title', $movie->title . ' - Movie Review App')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <!-- Movie Details -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <div class="md:flex">
            <div class="md:w-1/3 h-96 bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center">
                @if($movie->poster_url)
                    <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                @else
                    <i class="fas fa-film text-white text-8xl"></i>
                @endif
            </div>
            <div class="md:w-2/3 p-8">
                <div class="flex justify-between items-start mb-4">
                    <h1 class="text-4xl font-bold text-gray-800">{{ $movie->title }}</h1>
                    <div class="flex space-x-2">
                        <a href="{{ route('movies.edit', $movie) }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600 transition">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('movies.destroy', $movie) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this movie?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="flex items-center mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star text-2xl {{ $i <= round($movie->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                        @endfor
                        <span class="ml-3 text-2xl font-bold text-gray-700">
                            {{ number_format($movie->average_rating, 1) }}
                        </span>
                        <span class="ml-2 text-gray-500">
                            ({{ $movie->review_count }} {{ Str::plural('review', $movie->review_count) }})
                        </span>
                    </div>
                </div>

                <div class="space-y-3 mb-6">
                    <p class="text-gray-700">
                        <i class="fas fa-user-tie text-purple-600 mr-2"></i>
                        <strong>Director:</strong> {{ $movie->director }}
                    </p>
                    <p class="text-gray-700">
                        <i class="fas fa-calendar text-purple-600 mr-2"></i>
                        <strong>Release Year:</strong> {{ $movie->release_year }}
                    </p>
                    <p class="text-gray-700">
                        <i class="fas fa-tag text-purple-600 mr-2"></i>
                        <strong>Genre:</strong> {{ $movie->genre }}
                    </p>
                </div>

                <div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-2">Description</h3>
                    <p class="text-gray-600 leading-relaxed">{{ $movie->description }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Review Form -->
    <div class="bg-white rounded-lg shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-pen text-purple-600"></i> Write a Review
        </h2>
        <form action="{{ route('reviews.store', $movie) }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="reviewer_name" class="block text-gray-700 font-semibold mb-2">Your Name</label>
                <input type="text" name="reviewer_name" id="reviewer_name" value="{{ old('reviewer_name') }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600" 
                    required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 font-semibold mb-2">Rating</label>
                <div class="flex items-center space-x-2">
                    <div class="star-rating" id="star-rating">
                        @for($i = 5; $i >= 1; $i--)
                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="hidden" {{ old('rating') == $i ? 'checked' : '' }}>
                            <label for="star{{ $i }}" class="star text-3xl">
                                <i class="fas fa-star"></i>
                            </label>
                        @endfor
                    </div>
                    <span id="rating-text" class="text-gray-600 ml-4"></span>
                </div>
            </div>

            <div class="mb-4">
                <label for="review_text" class="block text-gray-700 font-semibold mb-2">Your Review</label>
                <textarea name="review_text" id="review_text" rows="5" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600" 
                    required>{{ old('review_text') }}</textarea>
                <p class="text-sm text-gray-500 mt-1">Minimum 10 characters</p>
            </div>

            <button type="submit" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                <i class="fas fa-paper-plane mr-2"></i> Submit Review
            </button>
        </form>
    </div>

    <!-- Reviews List -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">
            <i class="fas fa-comments text-purple-600"></i> Reviews ({{ $movie->reviews->count() }})
        </h2>

        @if($movie->reviews->isEmpty())
            <div class="text-center py-8">
                <i class="fas fa-comments text-gray-300 text-5xl mb-4"></i>
                <p class="text-gray-500">No reviews yet. Be the first to review this movie!</p>
            </div>
        @else
            <div class="space-y-6">
                @foreach($movie->reviews as $review)
                    <div class="border-b border-gray-200 pb-6 last:border-b-0">
                        <div class="flex justify-between items-start mb-3">
                            <div>
                                <h4 class="font-semibold text-gray-800 text-lg">{{ $review->reviewer_name }}</h4>
                                <div class="flex items-center mt-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-sm {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                    <span class="ml-2 text-sm text-gray-600">{{ $review->rating }}/5</span>
                                </div>
                            </div>
                            <div class="flex items-center space-x-4">
                                <span class="text-sm text-gray-500">{{ $review->created_at->diffForHumans() }}</span>
                                <form action="{{ route('reviews.destroy', $review) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this review?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <p class="text-gray-700 leading-relaxed">{{ $review->review_text }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Star rating interactive functionality
    const stars = document.querySelectorAll('.star-rating label');
    const ratingText = document.getElementById('rating-text');
    const ratingLabels = ['Poor', 'Fair', 'Good', 'Very Good', 'Excellent'];

    stars.forEach((star, index) => {
        star.addEventListener('click', function() {
            const rating = 5 - index;
            ratingText.textContent = ratingLabels[rating - 1];
            updateStars(rating);
        });

        star.addEventListener('mouseenter', function() {
            const rating = 5 - index;
            updateStars(rating);
        });
    });

    document.querySelector('.star-rating').addEventListener('mouseleave', function() {
        const checkedStar = document.querySelector('input[name="rating"]:checked');
        if (checkedStar) {
            updateStars(parseInt(checkedStar.value));
        } else {
            updateStars(0);
        }
    });

    function updateStars(rating) {
        stars.forEach((star, index) => {
            if (5 - index <= rating) {
                star.classList.add('active');
            } else {
                star.classList.remove('active');
            }
        });
    }

    // Initialize stars if there's an old value
    const checkedStar = document.querySelector('input[name="rating"]:checked');
    if (checkedStar) {
        const rating = parseInt(checkedStar.value);
        updateStars(rating);
        ratingText.textContent = ratingLabels[rating - 1];
    }
</script>
@endpush
