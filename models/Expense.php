<?php
require_once 'config/database.php';

class Expense {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM expenses ORDER BY expense_date DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($title, $amount, $category, $expense_date) {
        $stmt = $this->conn->prepare("INSERT INTO expenses (title, amount, category, expense_date, created_at) VALUES (?, ?, ?, ?, NOW())");
        return $stmt->execute([$title, $amount, $category, $expense_date]);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM expenses WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $title, $amount, $category, $expense_date) {
        $stmt = $this->conn->prepare("UPDATE expenses SET title=?, amount=?, category=?, expense_date=? WHERE id=?");
        return $stmt->execute([$title, $amount, $category, $expense_date, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM expenses WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
