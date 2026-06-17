<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To-Do List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-8SK4dtfOa4NqSMaH2R9G8RojG4puL+eacG1qB/n9tR1STV3pU0ivE3qvIek3QO5H" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            background: purple;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .todo-card {
            width: min(100%, 520px);
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.98);
            border: 2px solid rgba(255, 255, 255, 0.18);

        }
        .todo-body {
            padding: 35px;
        }
        .todo-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            gap: 16px;
        }
        .todo-title {
            margin: 0;
            font-size: 30px;
            font-weight: 700;
        }
        .todo-subtitle {
            margin: 6px 0 0;
            color: #64748b;
            font-size: 0.95rem;
        }
        .badge-icon {

            width: 40px;
            height: 40px;
            font-size: 25px;
            
           
        }
        .task-form {
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 12px;
            margin-bottom: 22px;
        }
        .task-input {
            border-radius: 50px;
            border: 1px solid #da243c;
            padding: 14px 18px;
            font-size: 10px;
            background: #f8fafc;
        }
        
        .add-button {
            border-radius: 50px;
            background: red;
            border: none;
            color: white;
            font-weight: 700;
            padding: 15px 20px;
        }
        .task-list {
            list-style: none;
            margin: 0;
            padding: 0;
            display: grid;
            gap: 12px;
        }
        .task-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 16px 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
        }
        .task-detail {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
            width: 100%;
        }
        .checkbox-btn {
            display: flex;
            align-items: center;
            gap: 14px;
            flex: 1;
            width: 100%;
            padding: 0;
            border: 0;
            background: transparent;
            text-align: left;
            cursor: pointer;
        }
        .checkbox-box {
            width: 18px;
            height: 18px;
            border-radius: 10px;
            border: 2px solid #cbd5e1;
            background: #ffffff;
            display: inline-block;
            flex: 0 0 18px;
            position: relative;
        }
        .checkbox-box.checked {
            background: red;
            border-color: transparent;
        }
        .checkbox-box.checked::after {
            content: '';
            position: absolute;
            left: 4px;
            top: 1px;
            width: 6px;
            height: 10px;
            border: solid white;
            border-width: 0 2px 2px 0;
            transform: rotate(45deg);
        }
        .task-text {
            margin: 0;
            color: #111827;
            font-size: 0.96rem;
            word-break: break-word;
            flex: 1;
            padding-left: 4px;
        }
        .task-item.completed .task-text {
            text-decoration: line-through;
            color: #64748b;
        }
        .task-delete {
            color: #6b7280;
            background: none;
            border: none;
            font-size: 1.35rem;
            line-height: 1;
            cursor: pointer;
            padding: 0;
        }
        
        .task-toggle {
            width: 100%;
        }
        .alert-no-tasks {
            margin: 0;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            color: #475569;
        }
    </style>
</head>
<body>
<div class="todo-card">
    <div class="todo-body">
        <div class="todo-header">
            <div>
                <h1 class="todo-title">To-do List</h1>
                <p class="todo-subtitle">Add a task, mark it done, and remove when finished.</p>
            </div>
            <span class="badge-icon">📝</span>
        </div>

        <form method="post" action="<?= site_url('todo/add') ?>" class="task-form">
            <input name="task" type="text" class="task-input" placeholder="Add your task" autocomplete="off" required>
            <button type="submit" class="add-button">ADD</button>
        </form>

        <?php if (empty($tasks)): ?>
            <div class="alert alert-secondary alert-no-tasks">No tasks yet. Add one to start.</div>
        <?php else: ?>
            <ul class="task-list">
                <?php foreach ($tasks as $task): ?>
                    <li class="task-item <?= $task['done'] ? 'completed' : '' ?>">
                        <form method="post" action="<?= site_url('todo/toggle/' . $task['id']) ?>" class="task-detail task-toggle m-0">
                            <input type="hidden" name="done" value="<?= $task['done'] ? '0' : '1' ?>">
                            <button type="submit" class="checkbox-btn" aria-label="<?= $task['done'] ? 'Mark pending' : 'Mark done' ?>">
                                <span class="checkbox-box <?= $task['done'] ? 'checked' : '' ?>"></span>
                                <span class="task-text"><?= esc($task['task']) ?></span>
                            </button>
                        </form>
                        <form method="post" action="<?= site_url('todo/delete/' . $task['id']) ?>" class="m-0">
                            <button type="submit" class="task-delete" aria-label="Delete">×</button>
                        </form>
                    </li>
                <?php endforeach ?>
            </ul>
        <?php endif ?>
    </div>
</div>

</body>
</html>
