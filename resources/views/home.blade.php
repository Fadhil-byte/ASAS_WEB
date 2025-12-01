@extends('layouts.app')

@section('title', 'Game Store - Discover Amazing Games')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-12">
    <!-- Hero Section -->
    <div class="relative bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-3xl shadow-lg p-12 text-center mb-12">
        <h1 class="text-5xl font-extrabold mb-6">Welcome to GameStore</h1>
        <p class="text-lg font-medium mb-8">
            Discover your next favorite game from our curated collection. From epic adventures to competitive battles, find everything you need.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="#games" class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-4 rounded-full font-semibold shadow-lg transition transform hover:scale-105">
                Explore Games
            </a>
            <a href="#trending" class="bg-white text-orange-500 hover:bg-orange-500 hover:text-white px-8 py-4 rounded-full font-semibold shadow-lg transition transform hover:scale-105">
                Trending Now
            </a>
        </div>
    </div>

    <!-- Search & Filter Section -->
    <div class="bg-white rounded-3xl shadow-lg p-8 mb-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Search Bar -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Search Games</label>
                <form action="{{ route('home') }}" method="GET" class="relative">
                    <input type="text" name="search" placeholder="Search by name, genre, developer..." value="{{ request('search') }}"
                           class="w-full bg-gray-100 border border-gray-300 rounded-full px-5 py-3 pl-12 text-gray-700 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </form>
            </div>

            <!-- Genre Filter -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Filter by Genre</label>
                <form action="{{ route('home') }}" method="GET">
                    <select name="genre" onchange="this.form.submit()" class="w-full bg-gray-100 border border-gray-300 rounded-full px-4 py-3 text-gray-700 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                        <option value="">All Genres</option>
                        @foreach($genres as $genre)
                            <option value="{{ $genre }}" {{ request('genre') == $genre ? 'selected' : '' }}>{{ $genre }}</option>
                        @endforeach
                    </select>
                </form>
            </div>

            <!-- Sort Options -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Sort By</label>
                <form action="{{ route('home') }}" method="GET">
                    <select name="sort" onchange="this.form.submit()" class="w-full bg-gray-100 border border-gray-300 rounded-full px-4 py-3 text-gray-700 focus:ring-2 focus:ring-orange-500 focus:border-orange-500 transition">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest First</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest First</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name: A-Z</option>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <!-- Games Section -->
    <section id="games" class="mb-12">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800">
                @if(request('search') || request('genre'))
                    Search Results
                @else
                    Featured Games
                @endif
            </h2>
            <p class="text-gray-500 text-sm">
                Showing {{ $games->firstItem() ?? 0 }}-{{ $games->lastItem() ?? 0 }} of {{ $games->total() }} games
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($games as $game)
            <div class="bg-gray-100 rounded-3xl shadow-lg overflow-hidden hover:shadow-xl transition transform hover:scale-105">
                <div class="relative">
                    @if($game->image)
                        <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="w-full h-48 object-cover">
                    @else
                        <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-gamepad text-4xl text-gray-400"></i>
                        </div>
                    @endif
                    <div class="absolute top-3 right-3">
                        @if($game->price && $game->price > 0)
                            <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                ${{ number_format($game->price, 2) }}
                            </span>
                        @else
                            <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-bold">
                                FREE
                            </span>
                        @endif
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-800 mb-2">{{ $game->name }}</h3>
                    <p class="text-sm text-gray-600 mb-4">{{ $game->description }}</p>
                    <a href="{{ route('games.show', $game) }}" class="text-orange-500 hover:text-orange-600 font-semibold">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>

        @if($games->isEmpty())
        <div class="text-center py-16">
            <i class="fas fa-gamepad text-6xl text-gray-400 mb-4"></i>
            <h3 class="text-2xl font-semibold text-gray-600">No Games Found</h3>
            <p class="text-gray-500 mt-2">Try adjusting your search criteria or browse all games.</p>
        </div>
        @endif
    </section>

    <!-- Pagination -->
    @if($games->hasPages())
    <div class="flex justify-center mt-12">
        {{ $games->links('vendor.pagination.tailwind') }}
    </div>
    @endif
</div>
@endsection