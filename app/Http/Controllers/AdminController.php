<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $search = $request->input('search');
        
        $games = Game::when($search, function($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('genre', 'like', '%'.$search.'%')
                        ->orWhere('developer', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
        })->latest()->get();

        return view('admin.dashboard', compact('games', 'search'));
    }
}