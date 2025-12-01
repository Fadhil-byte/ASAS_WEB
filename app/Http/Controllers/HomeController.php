<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $genre = $request->input('genre');
        $sort = $request->input('sort', 'newest');
        
        $games = Game::when($search, function($query, $search) {
            return $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('genre', 'like', '%'.$search.'%')
                  ->orWhere('developer', 'like', '%'.$search.'%')
                  ->orWhere('description', 'like', '%'.$search.'%');
            });
        })
        ->when($genre, function($query, $genre) {
            return $query->where('genre', 'like', '%'.$genre.'%');
        })
        ->when($sort, function($query, $sort) {
            return match($sort) {
                'oldest' => $query->oldest(),
                'price_high' => $query->orderBy('price', 'desc'),
                'price_low' => $query->orderBy('price', 'asc'),
                'name' => $query->orderBy('name', 'asc'),
                default => $query->latest(),
            };
        })
        ->paginate(12);

        // Get unique genres for filter
        $genres = Game::select('genre')->distinct()->get()->pluck('genre')->flatMap(function($genre) {
            return array_map('trim', explode(',', $genre));
        })->unique()->filter()->sort()->values();

        return view('home', compact('games', 'search', 'genres'));
    }
}