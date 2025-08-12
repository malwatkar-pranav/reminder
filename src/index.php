<?php
require_once 'functions.php';
require 'vendor/autoload.php'; // If installed via Composer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$message = '';
$error = '';

// Handle task addition
if (isset($_POST['task-name'])) {
    $task_name = trim($_POST['task-name']);
    if (empty($task_name)) {
        $error = "Task name cannot be empty";
    } else {
        if (addTask($task_name)) {
            $message = "Task added successfully";
        } else {
            $error = "Task already exists";
        }
    }
}

// Handle email subscription
if (isset($_POST['email'])) {
    $email = trim($_POST['email']);
    if (empty($email)) {
        $error = "Email cannot be empty";
    } else {
        try {
            if (subscribeEmail($email)) {
                $message = "Verification email sent. Please check your inbox.";
            }
        } catch (Exception $e) {
            $error = $e->getMessage();
        }
    }
}

// Handle task status update
if (isset($_POST['task_id']) && isset($_POST['completed'])) {
    $task_id = $_POST['task_id'];
    $completed = $_POST['completed'] === 'true';
    markTaskAsCompleted($task_id, $completed);
}

// Handle task deletion
if (isset($_POST['delete_task'])) {
    $task_id = $_POST['delete_task'];
    deleteTask($task_id);
}

$tasks = getAllTasks();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Planner</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .message {
            color: green;
            margin: 10px 0;
        }
        .error {
            color: red;
            margin: 10px 0;
        }
        .tasks-list {
            list-style: none;
            padding: 0;
        }
        .task-item {
            display: flex;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid #eee;
        }
        .task-item.completed span {
            text-decoration: line-through;
            color: #888;
        }
        .task-item input[type="checkbox"] {
            margin-right: 10px;
        }
        .task-item span {
            flex-grow: 1;
        }
        .delete-task {
            background: #ff4444;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }
        form {
            margin: 20px 0;
        }
        input[type="text"],
        input[type="email"] {
            padding: 8px;
            width: 300px;
        }
        button {
            padding: 8px 15px;
            background: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: #45a049;
        }
        .form-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 20px;
        }
        .form-row {
            display: contents; /* Makes the children participate in the grid */
        }
        .form-column {
            display: flex;
            align-items: center;
            gap: 10px; /* Space between input and button */
        }
    </style>
</head>
<body>
    <h1>Task Planner</h1>
    
    <?php if ($message): ?>
        <div class="message"><?php echo htmlspecialchars($message); ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <div class="form-container">
        <div class="form-row">
            <!-- Task Management Form -->
            <form method="POST" class="form-column">
                <input type="text" name="task-name" id="task-name" placeholder="Enter new task" required>
                <button type="submit" id="add-task">Add Task</button>
            </form>
        </div>

        <!-- Task List -->
        <ul class="tasks-list">
            <?php foreach ($tasks as $task): ?>
                <li class="task-item <?php echo $task['completed'] ? 'completed' : ''; ?>">
                    <input type="checkbox" class="task-status" 
                           <?php echo $task['completed'] ? 'checked' : ''; ?>
                           onchange="updateTaskStatus('<?php echo $task['id']; ?>', this.checked)">
                    <span><?php echo htmlspecialchars($task['name']); ?></span>
                    <button class="delete-task" onclick="deleteTask('<?php echo $task['id']; ?>')">Delete</button>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Email Subscription Form -->
        <form method="POST" class="form-column">
            <input type="email" name="email" placeholder="Enter your email" required>
            <button type="submit" id="submit-email">Subscribe to Reminders</button>
        </form>
    </div>

    <script>
        function updateTaskStatus(taskId, completed) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.innerHTML = `
                <input type="hidden" name="task_id" value="${taskId}">
                <input type="hidden" name="completed" value="${completed}">
            `;
            document.body.appendChild(form);
            form.submit();
        }

        function deleteTask(taskId) {
            if (confirm('Are you sure you want to delete this task?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="delete_task" value="${taskId}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html> 