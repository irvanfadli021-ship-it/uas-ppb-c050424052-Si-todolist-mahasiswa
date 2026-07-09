<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreSubTaskRequest;
use App\Http\Requests\Api\UpdateSubTaskRequest;
use App\Http\Resources\Api\SubTaskResource;
use App\Models\SubTask;
use App\Models\Todo;
use Illuminate\Http\Request;

class SubTaskController extends Controller
{
    public function store(StoreSubTaskRequest $request, Todo $todo)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $subTask = $todo->subTasks()->create($request->validated());

        return response()->json([
            'message' => 'Sub-task berhasil dibuat',
            'data' => new SubTaskResource($subTask),
        ], 201);
    }

    public function update(UpdateSubTaskRequest $request, SubTask $subTask)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($subTask->todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $subTask->update($request->validated());

        return response()->json([
            'message' => 'Sub-task berhasil diupdate',
            'data' => new SubTaskResource($subTask),
        ]);
    }

    public function destroy(Request $request, SubTask $subTask)
    {
        $mahasiswa = $request->user()->mahasiswa;

        if ($subTask->todo->mahasiswa_id !== $mahasiswa->id) {
            return response()->json([
                'message' => 'Unauthorized',
            ], 403);
        }

        $subTask->delete();

        return response()->json([
            'message' => 'Sub-task berhasil dihapus',
        ]);
    }
}
