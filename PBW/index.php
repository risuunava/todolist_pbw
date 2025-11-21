<?php
require_once "controllers/TodoController.php";

$controller = new TodoController();
$action = $_GET['action'] ?? null;

// ROUTING
switch ($action) {
    case 'add':
        $task = $_POST['task'] ?? '';
        if ($task != '') {
            $controller->add($task);
        }
        header("Location: index.php");
        exit;

    case 'complete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller->markAsCompleted($id);
        }
        header("Location: index.php");
        exit;

    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller->delete($id);
        }
        header("Location: index.php");
        exit;
}

// WAJIB: INIT DATA TUGAS
$todos = $controller->index();

// Load view
require "views/listTodos.php";
?>
