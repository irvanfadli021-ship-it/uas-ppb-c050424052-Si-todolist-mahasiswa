<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreTodoRequest;
use App\Http\Requests\Api\UpdateTodoRequest;
use App\Http\Requests\Api\UpdateTodoStatusRequest;
use App\Http\Resources\Api\TodoResource;
use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function index(Request $request)
    {
        $mahasiswa = $request->user()->mahasiswa;

        $query = $mahasiswa->todos()->with('kategori', 'subTasks');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by kategori_id
        if ($request->has('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Sort
        $sort = $request->get('sort', 'created_at');
        if ($sort === 'deadline') {
            $query->orderBy('deadline', 'asc');
        } else {
            $query->orderByDesc($sort);
        }

        $todos = $query->paginate();

        return response()->json([
            'data' => TodoResource::collection($todos),
            'meta' => [
                'current_page' => $todos->currentPage(),
                'per_page' => $todos->perPage(),
                'total' => $todos->total(),
                'last_page' => $todos->lastPage(),
            ],
        ]);
    }

    public function store(StoreTodoRequest $request)
    {
        $mahasiswa = $request->user()->mahasiswa;

        $todo = $mahasiswa->todos()->create($request->validated());

        return response()->json([
            'message' => 'Todo berhasil dibuat',
            'data' => new TodoResource($todo->load('kategori', 'subTasks')),
        ], 201);
    }

    public function show(Request $request, Todo $todo)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'data' => new TodoResource($todo->load('kategori', 'subTasks')),
        ]);
    }

    public function update(UpdateTodoRequest $request, Todo $todo)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $todo->update($request->validated());

        return response()->json([
            'message' => 'Todo berhasil diupdate',
            'data' => new TodoResource($todo->load('kategori', 'subTasks')),
        ]);
    }

    public function destroy(Request $request, Todo $todo)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $todo->delete();

        return response()->json([
            'message' => 'Todo berhasil dihapus',
        ]);
    }

    public function updateStatus(UpdateTodoStatusRequest $request, Todo $todo)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $todo->update(['status' => $request->status]);

        return response()->json([
            'message' => 'Status todo berhasil diupdate',
            'data' => new TodoResource($todo->load('kategori', 'subTasks')),
        ]);
    }
}
