<?php

namespace App\Controllers;

use App\Models\TodoModel;
use CodeIgniter\Controller;

class Todo extends Controller
{
    protected $todoModel;
    protected $helpers = ['url'];

    public function __construct()
    {
        $this->todoModel = new TodoModel();
    }

    public function index()
    {
        return view('todo_list', [
            'tasks' => $this->todoModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function add()
    {
        $task = trim((string) $this->request->getPost('task'));

        if ($task !== '') {
            $this->todoModel->insert(['task' => $task, 'done' => 0]);
        }

        return redirect()->to('/');
    }

    public function toggle($id = null)
    {
        if ($id) {
            $done = $this->request->getPost('done') ? 1 : 0;
            $this->todoModel->update($id, ['done' => $done]);
        }

        return redirect()->to('/');
    }

    public function delete($id = null)
    {
        if ($id) {
            $this->todoModel->delete($id);
        }

        return redirect()->to('/');
    }
}
