<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\SubTask;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubTaskController extends Controller
{
    public function store(Request $request, Todo $todo)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($todo->mahasiswa_id === $mahasiswa->id, 403);

        $validated = $request->validate([
            'judul_subtask' => ['required', 'string', 'max:255'],
        ]);

        $todo->subTasks()->create($validated + ['urutan' => $todo->subTasks()->count()]);

        return back()->with('success', 'Sub-task berhasil ditambahkan.');
    }

    public function update(Request $request, Todo $todo, SubTask $subtask)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($todo->mahasiswa_id === $mahasiswa->id && $subtask->todo_id === $todo->id, 403);

        $validated = $request->validate([
            'is_selesai' => ['required', 'boolean'],
        ]);

        $subtask->update($validated);

        return back();
    }
}
