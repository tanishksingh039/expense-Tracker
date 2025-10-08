<?php include 'views/layouts/header.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Expense</title>
</head>
<body>
    <h1>Edit Expense</h1>
    <form method="POST">
        <input type="text" name="title" value="<?= $expense['title'] ?>" required><br><br>
        <input type="number" name="amount" value="<?= $expense['amount'] ?>" required><br><br>
        <input type="text" name="category" value="<?= $expense['category'] ?>" required><br><br>
        <input type="date" name="expense_date" value="<?= $expense['expense_date'] ?>" required><br><br>
        <button type="submit">Update</button>
    </form>
</body>
</html>
<?php include 'views/layouts/footer.php'; ?>