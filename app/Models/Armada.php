<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Armada extends Model
{
    protected $fillable = [
        'nama', 
        'deskripsi', 
        'kapasitas', 
        'fasilitas', 
        'trayek', 
        'foto_cover', 
        'foto_slider'
    ];

    protected $casts = [
        'foto_slider' => 'array', // otomatis array
    ];
}