<?php include 'views/layouts/header.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Expense</title>
</head>
<body>
    <h1>Add Expense</h1>
    <form method="POST">
        <input type="text" name="title" placeholder="Title" required><br><br>
        <input type="number" name="amount" placeholder="Amount" required><br><br>
        <input type="text" name="category" placeholder="Category" required><br><br>
        <input type="date" name="expense_date" required><br><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>
<?php include 'views/layouts/footer.php'; ?>