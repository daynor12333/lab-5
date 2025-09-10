<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\TaskRepositoryInterface;

class TaskController extends Controller
{
    protected $taskRepository;

    public function __construct(TaskRepositoryInterface $taskRepository)
    {
        $this->taskRepository = $taskRepository;
    }

    public function index()
    {
        return response()->json($this->taskRepository->all());
    }

    public function store(Request $request)
    {
        $task = $this->taskRepository->create($request->all());
        return response()->json($task, 201);
    }

    public function show(int $id)
    {
        $task = $this->taskRepository->find($id);
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function update(Request $request, int $id)
    {
        $task = $this->taskRepository->update($id, $request->all());
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json($task);
    }

    public function destroy(int $id)
    {
        if (!$this->taskRepository->delete($id)) {
            return response()->json(['message' => 'Task not found'], 404);
        }
        return response()->json(['message' => 'Task deleted']);
    }
}