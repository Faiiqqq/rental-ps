<?php

namespace App\Http\Controllers;

use App\Models\Playstation;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PlaystationController extends Controller
{

    public function index()
    {
        
        $playstations = Playstation::latest()->get();

        return view('playstation.main', compact('playstations'));
    }

    public function create()
    {
        return view('playstation.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tipe' => 'required',
            'hargaPerJam' => 'required|numeric',
        ]);

        Playstation::create([
            'tipe' => $request->tipe,
            'hargaPerJam' => $request->hargaPerJam,
            'status' => 'tersedia'
        ]);

        return redirect()->route('playstation.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $playstation = Playstation::findOrFail($id);

        return view('playstation.edit', compact('playstation'));
    }

    public function update(Request $request, $id)
    {
        $playstation = Playstation::findOrFail($id);

        $request->validate([
            'tipe' => 'required',
            'hargaPerJam' => 'required|numeric',
        ]);

        $playstation->update($request->all());

        return redirect()->route('playstation.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Playstation::destroy($id);

        return back()->with('success', 'Data berhasil dihapus');
    }
}
