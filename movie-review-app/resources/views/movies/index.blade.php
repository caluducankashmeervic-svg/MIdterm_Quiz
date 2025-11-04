@extends('layouts.app')

@section('title', 'All Movies - Movie Review App')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-bold text-gray-800">
            <i class="fas fa-film text-purple-600"></i> All Movies
        </h1>
        <p class="text-gray-600">{{ $movies->total() }} movies found</p>
    </div>

    @if($movies->isEmpty())
        <div class="text-center py-12">
            <i class="fas fa-film text-gray-300 text-6xl mb-4"></i>
            <h2 class="text-2xl font-semibold text-gray-600 mb-2">No movies yet</h2>
            <p class="text-gray-500 mb-6">Be the first to add a movie!</p>
            <a href="{{ route('movies.create') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition inline-block">
                <i class="fas fa-plus mr-2"></i> Add Your First Movie
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($movies as $movie)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300">
                    <div class="h-64 bg-gradient-to-br from-purple-400 to-indigo-500 flex items-center justify-center">
                        @if($movie->poster_url)
                            <img src="{{ $movie->poster_url }}" alt="{{ $movie->title }}" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-film text-white text-6xl"></i>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $movie->title }}</h3>
                        <p class="text-sm text-gray-600 mb-2">
                            <i class="fas fa-user-tie mr-1"></i> {{ $movie->director }}
                        </p>
                        <p class="text-sm text-gray-600 mb-3">
                            <i class="fas fa-calendar mr-1"></i> {{ $movie->release_year }} | 
                            <i class="fas fa-tag ml-2 mr-1"></i> {{ $movie->genre }}
                        </p>
                        
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($movie->average_rating) ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                @endfor
                                <span class="ml-2 text-sm font-semibold text-gray-700">
                                    {{ number_format($movie->average_rating, 1) }}
                                </span>
                            </div>
                            <span class="text-xs text-gray-500">
                                {{ $movie->review_count }} {{ Str::plural('review', $movie->review_count) }}
                            </span>
                        </div>

                        <a href="{{ route('movies.show', $movie) }}" class="block w-full bg-purple-600 text-white text-center py-2 rounded-lg font-semibold hover:bg-purple-700 transition">
                            View Details
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $movies->links() }}
        </div>
    @endif
</div>
@endsection
