<?php
require_once 'models/Expense.php';

class ExpensesController {
    private $expenseModel;

    public function __construct() {
        $this->expenseModel = new Expense();
    }

    public function index() {
        $expenses = $this->expenseModel->getAll();
        include 'views/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->expenseModel->create($_POST['title'], $_POST['amount'], $_POST['category'], $_POST['expense_date']);
            header("Location: index.php");
        } else {
            include 'views/create.php';
        }
    }

    public function edit($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->expenseModel->update($id, $_POST['title'], $_POST['amount'], $_POST['category'], $_POST['expense_date']);
            header("Location: index.php");
        } else {
            $expense = $this->expenseModel->getById($id);
            include 'views/edit.php';
        }
    }

    public function delete($id) {
        $this->expenseModel->delete($id);
        header("Location: index.php");
    }
}
?>
