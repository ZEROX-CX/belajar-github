<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Certificate;
use Illuminate\Support\Facades\Storage;

class CertificateAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $certificates = Certificate::all();
        return view('admin.certificate', compact('certificates'));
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
        $validated = $request->validate([
            'judul' => 'required|min:3',
            'deskripsi' => 'required|min:3',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('CertificateFoto', $filename, 'public');
            
            Certificate::create(array_merge($validated, ['foto' => $filename]));
            return redirect()->back()->with('success', 'Sertifikat berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Foto sertifikat harus dipilih.');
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
        $certificates = Certificate::all();
        $certificateDetail = Certificate::findOrFail($id);
        return view('admin.certificate', compact('certificates', 'certificateDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'judul' => 'required|min:3',
            'deskripsi' => 'required|min:3',
        ]);

        $certificateDetail = Certificate::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($certificateDetail->foto && Storage::disk('public')->exists('CertificateFoto/' . $certificateDetail->foto)) {
                Storage::disk('public')->delete('CertificateFoto/' . $certificateDetail->foto);
            }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('CertificateFoto', $filename, 'public');
            
            $certificateDetail->update(array_merge($validated, ['foto' => $filename]));
            return redirect()->back()->with('success', 'Sertifikat berhasil diperbarui!');
        } else {
            $certificateDetail->update($validated);
        }
        
        return redirect()->back()->with('success', 'Data sertifikat berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $certificateDetail = Certificate::findOrFail($id);
        if ($certificateDetail->foto && Storage::disk('public')->exists('CertificateFoto/' . $certificateDetail->foto)) {
            Storage::disk('public')->delete('CertificateFoto/' . $certificateDetail->foto);
        }
        $certificateDetail->delete();
        return redirect()->back()->with('success', 'Sertifikat berhasil dihapus');
    }
}
