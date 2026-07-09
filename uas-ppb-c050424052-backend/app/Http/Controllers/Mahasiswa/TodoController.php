<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $query = $mahasiswa->todos()->with('kategori');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('prioritas')) {
            $query->where('prioritas', $request->prioritas);
        }

        if ($request->query('sort') === 'deadline') {
            $query->orderBy('deadline');
        } else {
            $query->orderByDesc('created_at');
        }

        $todos = $query->paginate(12)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('mahasiswa.todos.index', compact('todos', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('mahasiswa.todos.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kategori_id' => ['nullable', 'exists:kategoris,id'],
            'prioritas' => ['required', 'in:rendah,sedang,tinggi'],
            'deadline' => ['nullable', 'date'],
        ]);

        Auth::user()->mahasiswa->todos()->create($validated + [
            'status' => 'belum_dikerjakan',
        ]);

        return redirect()->route('mahasiswa.todos.index')->with('success', 'Todo berhasil dibuat.');
    }

    public function show(Todo $todo)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        abort_unless($todo->mahasiswa_id === $mahasiswa->id, 403);

        $todo->load('kategori', 'subTasks');

        return view('mahasiswa.todos.show', compact('todo'));
    }

    public function edit(Todo $todo)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($todo->mahasiswa_id === $mahasiswa->id, 403);

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('mahasiswa.todos.edit', compact('todo', 'kategoris'));
    }

    public function update(Request $request, Todo $todo)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($todo->mahasiswa_id === $mahasiswa->id, 403);

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'kategori_id' => ['nullable', 'exists:kategoris,id'],
            'prioritas' => ['required', 'in:rendah,sedang,tinggi'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:belum_dikerjakan,sedang_dikerjakan,selesai'],
        ]);

        $todo->update($validated);

        return redirect()->route('mahasiswa.todos.show', $todo)->with('success', 'Todo berhasil diperbarui.');
    }

    public function destroy(Todo $todo)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        abort_unless($todo->mahasiswa_id === $mahasiswa->id, 403);

        $todo->delete();

        return redirect()->route('mahasiswa.todos.index')->with('success', 'Todo berhasil dihapus.');
    }
}
