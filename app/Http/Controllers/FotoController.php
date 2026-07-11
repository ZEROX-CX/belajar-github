<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FotoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $fotos = Foto::all();
        return view('admin.about_me', compact('fotos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('fotos', $filename, 'public');
            
            Foto::create([
                'foto' => $filename,
            ]);
            return redirect()->back()->with('success', 'Foto berhasil ditambahkan!');
        }
        return redirect()->back()->with('error', 'Gagal upload foto!');

        
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $fotos = Foto::all();
        $fotosDetail = Foto::findOrFail($id);
        return view('admin.about_me', compact('fotos', 'fotosDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
                'file' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $foto = Foto::findOrFail($id);

            if ($request->hasFile('file')) {
                if (Storage::disk('public')->exists('fotos/' . $foto->foto)) {
                    Storage::disk('public')->delete('fotos/' . $foto->foto);
                }

                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->storeAs('fotos', $filename, 'public');

                $foto->update([
                    'foto' => $filename,
                ]);

                return redirect()->back()->with('success', 'Foto berhasil diperbarui!');
            }

            return redirect()->back()->with('error', 'Gagal memperbarui foto');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $fotosDetail = Foto::findOrFail($id);
        if (Storage::disk('public')->exists('fotos/' . $fotosDetail->foto)) {
        Storage::disk('public')->delete('fotos/' . $fotosDetail->foto);
        }
        $fotosDetail->delete();
        return redirect()->back()->with('success', 'Foto berhasil dihapus!');
    }
}
