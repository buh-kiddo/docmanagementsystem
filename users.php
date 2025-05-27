<?php
/**
 * Document Management System
 * Users Management Page
 */

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include required files
require_once __DIR__ . '/controllers/UserController.php';

// Create controller instance
$controller = new UserController();

// Handle different actions
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        echo $controller->create();
        break;
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->store();
        } else {
            header('Location: users.php');
            exit;
        }
        break;
    case 'edit':
        $id = $_GET['id'] ?? null;
        if ($id) {
            echo $controller->edit($id);
        } else {
            header('Location: users.php');
            exit;
        }
        break;
    case 'update':
        $id = $_GET['id'] ?? null;
        if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update($id);
        } else {
            header('Location: users.php');
            exit;
        }
        break;
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller->delete($id);
        } else {
            header('Location: users.php');
            exit;
        }
        break;
    case 'view':
        $id = $_GET['id'] ?? null;
        if ($id) {
            echo $controller->view($id);
        } else {
            header('Location: users.php');
            exit;
        }
        break;
    default:
        echo $controller->index();
        break;
}
