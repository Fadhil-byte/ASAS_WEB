<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $games = Game::when($search, function($query, $search) {
            return $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('genre', 'like', '%'.$search.'%')
                        ->orWhere('developer', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
        })->latest()->get();

        return view('games.index', compact('games', 'search'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'developer' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'youtube_trailer' => 'nullable|url'
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('game-images', 'public');
        }

        Game::create([
            'name' => $request->name,
            'genre' => $request->genre,
            'developer' => $request->developer,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'youtube_trailer' => $request->youtube_trailer
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Game berhasil ditambahkan!');
    }

    public function show(Game $game)
    {
        return view('games.show', compact('game'));
    }

    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'developer' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'youtube_trailer' => 'nullable|url'
        ]);

        $imagePath = $game->image;
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($game->image) {
                Storage::disk('public')->delete($game->image);
            }
            $imagePath = $request->file('image')->store('game-images', 'public');
        }

        $game->update([
            'name' => $request->name,
            'genre' => $request->genre,
            'developer' => $request->developer,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imagePath,
            'youtube_trailer' => $request->youtube_trailer
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Game berhasil diupdate!');
    }

    public function destroy(Game $game)
    {
        // Hapus gambar jika ada
        if ($game->image) {
            Storage::disk('public')->delete($game->image);
        }
        
        $game->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Game berhasil dihapus!');
    }
}