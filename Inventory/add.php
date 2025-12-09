<?php
require "db.php";

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_id = strtoupper(trim($_POST['product_id']));
    $name       = trim($_POST['name']);
    $qty        = trim($_POST['quantity']);
    $price      = trim($_POST['price']);

    // Validate Product ID format (AAA-12345)
    if (!preg_match("/^[A-Z]{3}-[0-9]{5}$/", $product_id)) {
        $errors[] = "Product ID must follow the format AAA-12345.";
    }

    // Check existing product ID
    $stmt = $pdo->prepare("SELECT * FROM items WHERE product_id = ?");
    $stmt->execute([$product_id]);

    if ($stmt->rowCount() > 0) {
        $errors[] = "Product ID already exists. Use another.";
    }

    // Validate name
    if (empty($name)) {
        $errors[] = "Item name is required.";
    }

    // Validate quantity
    if (!ctype_digit($qty) || (int)$qty < 0) {
        $errors[] = "Quantity must be a non-negative integer.";
    }

    // Validate price
    if (!is_numeric($price) || (float)$price < 0) {
        $errors[] = "Price must be a non-negative number.";
    }

    // Save if no errors
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO items (product_id, name, quantity, price) VALUES (?, ?, ?, ?)");
        $stmt->execute([$product_id, $name, $qty, $price]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Add Item</title></head>
<body>

<h2>Add New Item</h2>

<?php if (!empty($errors)): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    Product ID (AAA-12345): <br>
    <input type="text" name="product_id"><br><br>

    Item Name: <br>
    <input type="text" name="name"><br><br>

    Quantity: <br>
    <input type="number" name="quantity"><br><br>

    Price: <br>
    <input type="text" name="price"><br><br>

    <button type="submit">Add Item</button>
</form>

</body>
</html>
