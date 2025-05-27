<?php
/**
 * Document Management System
 * Clients Management Page
 */

// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Include required files
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/includes/Auth.php';

// Override redirect method in ClientController to fix URLs
class CustomClientController extends ClientController {
    public function redirect($url) {
        // Fix redirect URLs
        if ($url === '/clients/index.php') {
            $url = '/Document_Management_System/clients.php?action=index';
        } else if (strpos($url, '/clients/view.php?id=') === 0) {
            $id = substr($url, strrpos($url, '=') + 1);
            $url = '/Document_Management_System/clients.php?action=view&id=' . $id;
        } else if (strpos($url, '/clients/edit.php?id=') === 0) {
            $id = substr($url, strrpos($url, '=') + 1);
            $url = '/Document_Management_System/clients.php?action=edit&id=' . $id;
        }
        
        header('Location: ' . $url);
        exit;
    }
}

// Create controller instance
$controller = new CustomClientController();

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
            header('Location: clients.php');
            exit;
        }
        break;
    case 'edit':
        $id = $_GET['id'] ?? null;
        if ($id) {
            echo $controller->edit($id);
        } else {
            header('Location: clients.php');
            exit;
        }
        break;
    case 'update':
        $id = $_GET['id'] ?? null;
        if ($id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->update($id);
        } else {
            header('Location: clients.php');
            exit;
        }
        break;
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            $controller->delete($id);
        } else {
            header('Location: clients.php');
            exit;
        }
        break;
    case 'view':
        $id = $_GET['id'] ?? null;
        if ($id) {
            echo $controller->view($id);
        } else {
            header('Location: clients.php');
            exit;
        }
        break;
    default:
        echo $controller->index();
        break;
}
