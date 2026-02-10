<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Armada;

class BerandaController extends Controller
{
    public function index()
    {
        // ambil semua armada
        $armadas = Armada::all();

        // kirim ke view front.index
        return view('front.index', compact('armadas'));
    }
}
