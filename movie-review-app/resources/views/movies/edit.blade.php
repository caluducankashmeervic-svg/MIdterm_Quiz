@extends('layouts.app')

@section('title', 'Edit ' . $movie->title . ' - Movie Review App')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">
            <i class="fas fa-edit text-purple-600"></i> Edit Movie
        </h1>

        <form action="{{ route('movies.update', $movie) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-semibold mb-2">
                    Movie Title <span class="text-red-500">*</span>
                </label>
                <input type="text" name="title" id="title" value="{{ old('title', $movie->title) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 @error('title') border-red-500 @enderror" 
                    required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="director" class="block text-gray-700 font-semibold mb-2">
                    Director <span class="text-red-500">*</span>
                </label>
                <input type="text" name="director" id="director" value="{{ old('director', $movie->director) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 @error('director') border-red-500 @enderror" 
                    required>
                @error('director')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label for="release_year" class="block text-gray-700 font-semibold mb-2">
                        Release Year <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="release_year" id="release_year" value="{{ old('release_year', $movie->release_year) }}" 
                        min="1900" max="{{ date('Y') + 5 }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 @error('release_year') border-red-500 @enderror" 
                        required>
                    @error('release_year')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="genre" class="block text-gray-700 font-semibold mb-2">
                        Genre <span class="text-red-500">*</span>
                    </label>
                    <select name="genre" id="genre" 
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 @error('genre') border-red-500 @enderror" 
                        required>
                        <option value="">Select Genre</option>
                        <option value="Action" {{ old('genre', $movie->genre) == 'Action' ? 'selected' : '' }}>Action</option>
                        <option value="Comedy" {{ old('genre', $movie->genre) == 'Comedy' ? 'selected' : '' }}>Comedy</option>
                        <option value="Drama" {{ old('genre', $movie->genre) == 'Drama' ? 'selected' : '' }}>Drama</option>
                        <option value="Horror" {{ old('genre', $movie->genre) == 'Horror' ? 'selected' : '' }}>Horror</option>
                        <option value="Romance" {{ old('genre', $movie->genre) == 'Romance' ? 'selected' : '' }}>Romance</option>
                        <option value="Sci-Fi" {{ old('genre', $movie->genre) == 'Sci-Fi' ? 'selected' : '' }}>Sci-Fi</option>
                        <option value="Thriller" {{ old('genre', $movie->genre) == 'Thriller' ? 'selected' : '' }}>Thriller</option>
                        <option value="Animation" {{ old('genre', $movie->genre) == 'Animation' ? 'selected' : '' }}>Animation</option>
                        <option value="Documentary" {{ old('genre', $movie->genre) == 'Documentary' ? 'selected' : '' }}>Documentary</option>
                        <option value="Fantasy" {{ old('genre', $movie->genre) == 'Fantasy' ? 'selected' : '' }}>Fantasy</option>
                    </select>
                    @error('genre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label for="poster_url" class="block text-gray-700 font-semibold mb-2">
                    Poster URL <span class="text-gray-500 text-sm font-normal">(Optional)</span>
                </label>
                <input type="url" name="poster_url" id="poster_url" value="{{ old('poster_url', $movie->poster_url) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 @error('poster_url') border-red-500 @enderror" 
                    placeholder="https://example.com/poster.jpg">
                @error('poster_url')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="description" class="block text-gray-700 font-semibold mb-2">
                    Description <span class="text-red-500">*</span>
                </label>
                <textarea name="description" id="description" rows="6" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-600 @error('description') border-red-500 @enderror" 
                    required>{{ old('description', $movie->description) }}</textarea>
                @error('description')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-purple-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-purple-700 transition">
                    <i class="fas fa-save mr-2"></i> Update Movie
                </button>
                <a href="{{ route('movies.show', $movie) }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-400 transition">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
