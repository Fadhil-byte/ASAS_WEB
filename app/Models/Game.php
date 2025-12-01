<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'genre',
        'developer',
        'description',
        'price',
        'image',
        'youtube_trailer'
    ];

    // Method untuk search
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', '%'.$search.'%')
                    ->orWhere('genre', 'like', '%'.$search.'%')
                    ->orWhere('developer', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
    }
}