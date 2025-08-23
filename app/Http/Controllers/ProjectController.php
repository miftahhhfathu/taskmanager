<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ini biarkan saja, sudah benar
        $projects = Project::all();
        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     * =============================================
     * UBAH METHOD INI
     * =============================================
     */
    public function create()
    {
        // Method ini hanya bertugas untuk menampilkan file view yang tadi Anda buat
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     * =============================================
     * UBAH METHOD INI
     * =============================================
     */
    public function store(Request $request)
    {
        // 1. Lakukan validasi pada data yang dikirim dari form
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'status' => 'required|string',
        ]);

        // 2. Jika validasi berhasil, simpan data ke database
        Project::create($validatedData);

        // 3. Setelah disimpan, arahkan pengguna kembali ke halaman daftar proyek
        //    dan kirim pesan 'success'
        return redirect()->route('projects.index')
                         ->with('success', 'Proyek baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        //
    }
}
