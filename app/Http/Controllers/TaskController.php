<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User; // <-- 1. Jangan lupa import model User
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        // 'user' ditambahkan di sini untuk eager loading
        $tasks = Task::with('project', 'user')->get();
        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil data proyek dan pengguna untuk dropdown
        $projects = Project::all();
        $users = User::all();
        
        // Kirim kedua data tersebut ke view
        return view('tasks.create', compact('projects', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data, termasuk user_id
        $validatedData = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'nullable|exists:users,id', // nullable berarti boleh kosong
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|string',
        ]);

        Task::create($validatedData);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas baru berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $projects = Project::all();
        $users = User::all();
        return view('tasks.edit', compact('task', 'projects', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validatedData = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'user_id' => 'nullable|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline' => 'required|date',
            'status' => 'required|string',
        ]);

        $task->update($validatedData);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')
                         ->with('success', 'Tugas berhasil dihapus!');
    }
}
