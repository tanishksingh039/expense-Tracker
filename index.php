<?php
// ======================
// Load Controller
// ======================
require_once 'controllers/ExpensesController.php';
$controller = new ExpensesController();

// ======================
// Routing Logic
// ======================
$action = $_GET['action'] ?? 'index'; // default action = list
$id     = $_GET['id'] ?? null;

switch ($action) {
    case 'create':
        $controller->create(); // Handles POST form submission or shows create form
        break;

    case 'edit':
        if ($id) {
            $controller->edit($id); // Handles edit form submission or shows edit form
        } else {
            echo "ID missing for edit!";
        }
        break;

    case 'delete':
        if ($id) {
            $controller->delete($id); // Deletes the expense and redirects
        } else {
            echo "ID missing for delete!";
        }
        break;

    default:
        // Default action = list all expenses
        $expenses = $controller->index(); // returns array of expenses
        break;
}
