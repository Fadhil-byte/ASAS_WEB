@extends('layouts.app')

@section('title', $game->name)

@section('content')
<div class="max-w-6xl mx-auto px-6 py-10">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
        <div class="md:flex">
            <!-- Game Image -->
            <div class="md:w-1/3">
                @if($game->image)
                    <img src="{{ asset('storage/' . $game->image) }}" alt="{{ $game->name }}" class="w-full h-72 md:h-full object-cover rounded-l-2xl">
                @else
                    <div class="w-full h-72 md:h-full bg-gray-200 flex items-center justify-center rounded-l-2xl">
                        <i class="fas fa-gamepad text-7xl text-gray-400"></i>
                    </div>
                @endif
            </div>
            
            <!-- Game Details -->
            <div class="md:w-2/3 p-10">
                <div class="flex justify-between items-start mb-6">
                    <h1 class="text-4xl font-extrabold text-gray-800">{{ $game->name }}</h1>
                    @if($game->price)
                        <div class="bg-blue-500 text-white px-5 py-2 rounded-full text-lg font-bold shadow">
                            ${{ number_format($game->price, 2) }}
                        </div>
                    @endif
                </div>
                
                <div class="flex items-center space-x-8 text-gray-600 mb-8">
                    <div class="flex items-center">
                        <i class="fas fa-tag mr-2 text-blue-500"></i>
                        <span class="font-medium">{{ $game->genre }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-code mr-2 text-blue-500"></i>
                        <span class="font-medium">{{ $game->developer }}</span>
                    </div>
                </div>
                
                <div class="text-gray-700 leading-relaxed mb-8">
                    <p>{{ $game->description }}</p>
                </div>
                
                <div class="flex items-center space-x-6">
                    @if($game->youtube_trailer)
                        <a href="{{ $game->youtube_trailer }}" target="_blank" class="bg-red-500 hover:bg-red-600 px-6 py-3 rounded-full text-white font-medium shadow-lg flex items-center transition">
                            <i class="fab fa-youtube mr-2"></i>
                            Watch Trailer
                        </a>
                    @endif
                    <a href="{{ route('home') }}" class="bg-gray-100 hover:bg-gray-200 px-6 py-3 rounded-full text-gray-700 font-medium shadow transition">
                        Back to Store
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection