<?php

// Include necessary files
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/controllers/TaskController.php';

// Get the database connection
$pdo = getDBConnection();

// Create an instance of the controller
$taskController = new TaskController($pdo);

// --- Basic Routing ---
// Determine the action from the URL, default to 'index'
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'add':
        $taskController->add();
        break;
    case 'delete':
        $taskController->delete();
        break;
    case 'toggle':
        $taskController->toggle();
        break;
    case 'index':
    default:
        $taskController->index();
        break;
}
