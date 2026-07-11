<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;

class ProjectAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects = Project::all();
        return view('admin.project', compact('projects'));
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
            'bahasa' => 'required',
            'link' => 'required|min:3',
        ]);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('ProjectFoto', $filename, 'public');
            
            Project::create(array_merge($validated, ['foto' => $filename]));
            return redirect()->back()->with('success', 'Foto berhasil ditambahkan!');
        }

        return redirect()->back()->with('error', 'Foto harus dipilih.');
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
        $projects = Project::all();
        $projectsDetail = Project::findOrFail($id);
        return view('admin.project', compact('projects', 'projectsDetail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'judul' => 'required|min:3',
            'deskripsi' => 'required|min:3',
            'bahasa' => 'required',
            'link' => 'required|min:3',
        ]);

        $projectsDetail = Project::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($projectsDetail->foto && Storage::disk('public')->exists('ProjectFoto/' . $projectsDetail->foto)) {
            Storage::disk('public')->delete('ProjectFoto/' . $projectsDetail->foto);
        }
            $file = $request->file('foto');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('ProjectFoto', $filename, 'public');
            
            $projectsDetail->update(array_merge($validated, ['foto' => $filename]));
            return redirect()->back()->with('success', 'Foto berhasil ditambahkan!');
        } else {
            $projectsDetail->update($validated);
        }
        

        return redirect()->back()->with('succes', 'data berhasil ditamabahkan tanpa foto');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $projectsDetail = Project::findOrFail($id);
        if ($projectsDetail->foto && Storage::disk('public')->exists('ProjectFoto/' . $projectsDetail->foto)) {
            Storage::disk('public')->delete('ProjectFoto/' . $projectsDetail->foto);
        }
        $projectsDetail->delete();
        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
