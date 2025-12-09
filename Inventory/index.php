<?php 
require "db.php"; 
$stmt = $pdo->query("SELECT * FROM items ORDER BY product_id ASC");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inventory System</title>
</head>
<body>
<h2>Inventory Items</h2>

<a href="add.php">Add New Item</a>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>Product ID</th>
        <th>Name</th>
        <th>Quantity</th>
        <th>Price (₱)</th>
        <th>Actions</th>
    </tr>

    <?php foreach ($items as $item): ?>
    <tr>
        <td><?= $item['product_id']; ?></td>
        <td><?= $item['name']; ?></td>
        <td><?= $item['quantity']; ?></td>
        <td><?= number_format($item['price'], 2); ?></td>
        <td>
            <a href="edit.php?id=<?= $item['product_id']; ?>">Edit</a> 
            | 
            <a href="delete.php?id=<?= $item['product_id']; ?>" onclick="return confirm('Delete this item?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
