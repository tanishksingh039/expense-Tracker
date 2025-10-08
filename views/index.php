<?php include 'views/layouts/header.php'; ?>

<h2>All Expenses</h2>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Amount</th>
            <th>Category</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($expenses)): ?>
            <?php foreach ($expenses as $exp): ?>
                <tr>
                    <td><?= $exp['id'] ?></td>
                    <td><?= htmlspecialchars($exp['title']) ?></td>
                    <td>₹<?= number_format($exp['amount'], 2) ?></td>
                    <td><?= htmlspecialchars($exp['category']) ?></td>
                    <td><?= $exp['expense_date'] ?></td>
                    <td>
                        <a href="index.php?action=edit&id=<?= $exp['id'] ?>">✏️ Edit</a> |
                        <a href="index.php?action=delete&id=<?= $exp['id'] ?>" onclick="return confirmDelete()">🗑️ Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" style="text-align:center;">No expenses found</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

<?php include 'views/layouts/footer.php'; ?>
