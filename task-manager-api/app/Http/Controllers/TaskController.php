<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // GET /api/tasks — Listar todas las tareas
    public function index()
    {
        $tasks = Task::with('user')->get();

        return response()->json([
            'success' => true,
            'data'    => $tasks
        ], 200);
    }

    // POST /api/tasks — Crear tarea
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'in:pending,in_progress,completed',
            'user_id'     => 'required|exists:users,id'
        ]);

        $task = Task::create($validated);

        return response()->json([
            'success' => true,
            'data'    => $task
        ], 201);
    }

    // GET /api/tasks/{id} — Ver una tarea
    public function show(Task $task)
    {
        return response()->json([
            'success' => true,
            'data'    => $task->load('user')
        ], 200);
    }

    // PUT /api/tasks/{id} — Actualizar tarea completa
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'in:pending,in_progress,completed',
            'user_id'     => 'required|exists:users,id'
        ]);

        $task->update($validated);

        return response()->json([
            'success' => true,
            'data'    => $task
        ], 200);
    }

    // DELETE /api/tasks/{id} — Eliminar tarea
    public function destroy(Task $task)
    {
        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ], 204);
    }
}
