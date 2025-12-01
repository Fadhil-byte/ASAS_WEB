@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-8">
        <h1 class="text-4xl font-extrabold text-blue-600">Admin Dashboard</h1>
        <a href="{{ route('games.create') }}" class="bg-blue-500 hover:bg-blue-600 px-6 py-3 rounded-full text-white shadow-lg transition">
            <i class="fas fa-plus mr-2"></i>Add New Game
        </a>
    </div>

    <!-- Search Bar -->
    <div class="mb-6">
        <form action="{{ route('admin.dashboard') }}" method="GET" class="max-w-lg mx-auto">
            <div class="relative">
                <input type="text" 
                       name="search" 
                       placeholder="Search games..." 
                       value="{{ request('search') }}"
                       class="w-full bg-white border border-gray-300 rounded-full px-4 py-3 pl-12 pr-4 text-gray-700 placeholder-gray-500 shadow focus:border-blue-500 focus:ring-2 focus:ring-blue-400 transition">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                @if(request('search'))
                    <a href="{{ route('admin.dashboard') }}" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    @if(session('success'))
        <div class="bg-blue-500 text-white p-4 rounded-lg mb-6 shadow-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- Results Info -->
    @if(request('search'))
    <div class="mb-4">
        <p class="text-gray-600 text-center">
            @if($games->count() > 0)
                Found <span class="font-bold">{{ $games->count() }}</span> game(s) for "<span class="font-semibold">{{ request('search') }}</span>"
            @else
                No games found for "<span class="font-semibold">{{ request('search') }}</span>"
            @endif
            <a href="{{ route('admin.dashboard') }}" class="text-blue-500 hover:text-blue-400 text-sm ml-4">
                <i class="fas fa-arrow-left mr-1"></i> Show all
            </a>
        </p>
    </div>
    @endif

    <!-- Games Table -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-blue-500 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Game</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Genre</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Developer</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Price</th>
                    <th class="px-6 py-4 text-left text-sm font-semibold uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($games as $game)
                <tr class="hover:bg-gray-100 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            @if($game->image)
                                <img class="h-12 w-12 rounded-full object-cover shadow" src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}">
                            @else
                                <div class="h-12 w-12 rounded-full bg-gray-300 flex items-center justify-center shadow">
                                    <i class="fas fa-gamepad text-gray-500"></i>
                                </div>
                            @endif
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-800">{{ $game->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-600">{{ $game->genre }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-600">{{ $game->developer }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-600">
                            @if($game->price)
                                ${{ number_format($game->price, 2) }}
                            @else
                                <span class="text-gray-400">Free</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-4">
                            <a href="{{ route('games.edit', $game) }}" class="text-blue-500 hover:text-blue-400 transition">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('games.destroy', $game) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-400 transition" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                
                @if($games->isEmpty())
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                        <i class="fas fa-gamepad text-5xl mb-4"></i>
                        <p>
                            @if(request('search'))
                                No games found for your search
                            @else
                                No games found. Add your first game!
                            @endif
                        </p>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection