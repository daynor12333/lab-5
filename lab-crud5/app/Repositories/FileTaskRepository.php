<?php

namespace App\Repositories;

use Illuminate\Support\Facades\Storage;

class FileTaskRepository implements TaskRepositoryInterface
{
    private $tasks;
    private $filePath = 'private/tasks.json';

    public function __construct()
    {
        if (Storage::disk('local')->exists($this->filePath)) {
            $this->tasks = json_decode(Storage::disk('local')->get($this->filePath), true);
        } else {
            $this->tasks = [];
        }
    }

    public function all()
    {
        return $this->tasks;
    }

    public function find(int $id)
    {
        foreach ($this->tasks as $task) {
            if ($task['id'] == $id) {
                return $task;
            }
        }
        return null;
    }

    public function create(array $data)
    {
        $task = [
            'id' => count($this->tasks) > 0 ? max(array_column($this->tasks, 'id')) + 1 : 1,
            'title' => $data['title'],
            'completed' => false
        ];
        $this->tasks[] = $task;
        $this->save();
        return $task;
    }

    public function update(int $id, array $data)
    {
        foreach ($this->tasks as $key => $task) {
            if ($task['id'] == $id) {
                $this->tasks[$key] = array_merge($task, $data);
                $this->save();
                return $this->tasks[$key];
            }
        }
        return null;
    }

    public function delete(int $id)
    {
        foreach ($this->tasks as $key => $task) {
            if ($task['id'] == $id) {
                unset($this->tasks[$key]);
                $this->tasks = array_values($this->tasks);
                $this->save();
                return true;
            }
        }
        return false;
    }

    private function save()
    {
        Storage::disk('local')->put($this->filePath, json_encode($this->tasks));
    }
}