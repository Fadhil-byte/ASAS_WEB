@extends('layouts.app')

@section('title', 'Edit Game')

@section('content')
<div class="max-w-5xl mx-auto px-6 py-10">
    <h1 class="text-4xl font-extrabold text-blue-600 mb-10 text-center">Edit Game: {{ $game->name }}</h1>

    <div class="bg-white rounded-xl shadow-xl p-8">
        <form action="{{ route('games.update', $game) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Game Name -->
                <div class="md:col-span-2">
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Game Name</label>
                    <input type="text" name="name" id="name" required
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition"
                           value="{{ old('name', $game->name) }}">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Genre -->
                <div>
                    <label for="genre" class="block text-sm font-semibold text-gray-700 mb-2">Genre</label>
                    <input type="text" name="genre" id="genre" required
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition"
                           value="{{ old('genre', $game->genre) }}">
                    @error('genre')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Developer -->
                <div>
                    <label for="developer" class="block text-sm font-semibold text-gray-700 mb-2">Developer</label>
                    <input type="text" name="developer" id="developer" required
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition"
                           value="{{ old('developer', $game->developer) }}">
                    @error('developer')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Price -->
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Price ($)</label>
                    <input type="number" name="price" id="price" step="0.01" min="0"
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition"
                           value="{{ old('price', $game->price) }}">
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- YouTube Trailer -->
                <div>
                    <label for="youtube_trailer" class="block text-sm font-semibold text-gray-700 mb-2">YouTube Trailer URL</label>
                    <input type="url" name="youtube_trailer" id="youtube_trailer"
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition"
                           value="{{ old('youtube_trailer', $game->youtube_trailer) }}">
                    @error('youtube_trailer')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Image Upload -->
                <div>
                    <label for="image" class="block text-sm font-semibold text-gray-700 mb-2">Game Image</label>
                    @if($game->image)
                        <div class="mb-4">
                            <img src="{{ asset('storage/' . $game->image) }}" alt="Current image" class="h-24 w-24 object-cover rounded-lg shadow">
                        </div>
                    @endif
                    <input type="file" name="image" id="image" accept="image/*"
                           class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition">
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div class="md:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                    <textarea name="description" id="description" rows="6" required
                              class="w-full bg-gray-100 border border-gray-300 rounded-lg px-4 py-3 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition">{{ old('description', $game->description) }}</textarea>
                    @error('description')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex justify-end space-x-4 mt-10">
                <a href="{{ route('admin.dashboard') }}" class="border border-gray-300 hover:border-gray-400 px-6 py-3 rounded-full text-gray-700 transition">
                    Cancel
                </a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-600 px-6 py-3 rounded-full text-white shadow-lg transition">
                    Update Game
                </button>
            </div>
        </form>
    </div>
</div>
@endsection