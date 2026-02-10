<?php

namespace App\Http\Controllers;

use App\Models\Armada;
use Illuminate\Http\Request;

class ArmadaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $armadas = Armada::all();
        return view('admin.armada.index', compact('armadas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.armada.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'foto_cover' => 'required|image',
            'foto_slider.*' => 'image'
        ]);

        // upload cover
        $coverPath = $request->file('foto_cover')->store('armada', 'public');

        // upload slider
        $sliderPaths = [];
        if ($request->hasFile('foto_slider')) {
            foreach ($request->file('foto_slider') as $file) {
                $sliderPaths[] = $file->store('armada', 'public');
            }
        }

        Armada::create([
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'kapasitas' => $request->kapasitas,
            'fasilitas' => $request->fasilitas,
            'trayek' => $request->trayek,
            'foto_cover' => $coverPath,
            'foto_slider' => json_encode($sliderPaths)
        ]);

        return redirect()->route('armada.index')->with('success','Armada berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $armada = Armada::findOrFail($id);
        return view('admin.armada.show', compact('armada'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $armada = Armada::findOrFail($id);
        return view('admin.armada.edit', compact('armada'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $armada = Armada::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'foto_cover' => 'nullable|image',
            'foto_slider.*' => 'image'
        ]);

        // jika cover baru diupload
        if ($request->hasFile('foto_cover')) {
            $coverPath = $request->file('foto_cover')->store('armada', 'public');
            $armada->foto_cover = $coverPath;
        }

        // jika slider baru diupload
        if ($request->hasFile('foto_slider')) {
            $sliderPaths = [];
            foreach ($request->file('foto_slider') as $file) {
                $sliderPaths[] = $file->store('armada', 'public');
            }
            $armada->foto_slider = json_encode($sliderPaths);
        }

        $armada->nama = $request->nama;
        $armada->deskripsi = $request->deskripsi;
        $armada->kapasitas = $request->kapasitas;
        $armada->fasilitas = $request->fasilitas;
        $armada->trayek = $request->trayek;
        $armada->save();

        return redirect()->route('armada.index')->with('success','Armada berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $armada = Armada::findOrFail($id);
        $armada->delete();

        return redirect()->route('armada.index')->with('success','Armada berhasil dihapus');
    }
}
