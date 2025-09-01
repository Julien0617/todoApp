<?php

require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    private Task $taskModel;

    public function __construct(PDO $pdo)
    {
        $this->taskModel = new Task($pdo);
    }

    /**
     * Displays the list of all tasks.
     */
    public function index(): void
    {
        $tasks = $this->taskModel->getAll();
        // The view will have access to the $tasks variable
        require __DIR__ . '/../views/tasks.php';
    }

    /**
     * Handles the creation of a new task.
     */
    public function add(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            if (!empty($title)) {
                $this->taskModel->create($title);
            }
        }
        // Redirect to the main page to prevent form resubmission on refresh
        header('Location: index.php');
        exit;
    }

    /**
     * Handles the deletion of a task.
     */
    public function delete(): void
    {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $this->taskModel->delete($id);
        }
        header('Location: index.php');
        exit;
    }

    /**
     * Handles toggling the status of a task.
     */
    public function toggle(): void
    {
        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $isCompleted = isset($_GET['completed']) && $_GET['completed'] === '1';
            $this->taskModel->toggleStatus($id, !$isCompleted);
        }
        header('Location: index.php');
        exit;
    }
}
