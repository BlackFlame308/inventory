<?php
require "db.php";

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Fetch existing data
$stmt = $pdo->prepare("SELECT * FROM items WHERE product_id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$item) {
    die("Item not found.");
}

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = trim($_POST['name']);
    $qty   = trim($_POST['quantity']);
    $price = trim($_POST['price']);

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

    // Save if valid
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE items SET name=?, quantity=?, price=? WHERE product_id=?");
        $stmt->execute([$name, $qty, $price, $id]);
        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head><title>Edit Item</title></head>
<body>

<h2>Edit Item</h2>

<?php if (!empty($errors)): ?>
    <ul style="color:red;">
        <?php foreach ($errors as $e): ?>
            <li><?= $e ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="POST">
    Product ID (cannot change): <br>
    <input type="text" value="<?= $item['product_id'] ?>" disabled><br><br>

    Item Name: <br>
    <input type="text" name="name" value="<?= $item['name'] ?>"><br><br>

    Quantity: <br>
    <input type="number" name="quantity" value="<?= $item['quantity'] ?>"><br><br>

    Price: <br>
    <input type="text" name="price" value="<?= $item['price'] ?>"><br><br>

    <button type="submit">Save Changes</button>
</form>

</body>
</html>
