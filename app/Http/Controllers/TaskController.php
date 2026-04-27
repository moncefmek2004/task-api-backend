<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TaskController extends Controller
{
    // GET /api/tasks — Liste les tâches de l'utilisateur connecté
    public function index(Request $request): JsonResponse
    {
        $tasks = Task::where('user_id', $request->user()->id)
                     ->latest()    
                     ->get();      

        return response()->json($tasks); 
    }

    // POST /api/tasks — Crée une nouvelle tâche
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',  
        ]);

        $task = Task::create([
            'user_id'     => $request->user()->id, 
            'title'       => $validated['title'],
            'description' => $validated['description'] ?? null, 
        ]);

        return response()->json($task, 201); 
    }

    // PUT /api/tasks/{id} — Modifie une tâche existante
    public function update(Request $request, Task $task): JsonResponse
    {

        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Accès refusé.'], 403); 
        }

        $validated = $request->validate([
            'title'       => 'sometimes|string|max:255', 
            'completed'   => 'sometimes|boolean',
        ]);

        $task->update($validated); 

        return response()->json($task);
    }

    // DELETE /api/tasks/{id} — Supprime une tâche
    public function destroy(Request $request, Task $task): JsonResponse
    {
        if ($task->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Accès refusé.'], 403);
        }

        $task->delete(); 

        return response()->json(null, 204); 
    }    
}