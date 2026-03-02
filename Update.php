<?php
require 'database.php';
 
 
$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);
$data = $stmt->fetch();
 
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $item = $_POST['item'];
    $price = $_POST['price'];
    $qty = $_POST['qty'];
    $total = $price * $qty;

    if (!validateNumber($price) || !validateNumber($qty)) {
        die("Price and Quantity must be positive numbers.");
    }

    $total = computetotal($price, $qty);
 
    $sql = "UPDATE transactions 
            SET item=:item, price=:price, qty=:qty, total=:total
            WHERE id=:id";
 
 
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':item' => $item,
        ':price' => $price,
        ':qty' => $qty,
        ':total' => $total,
        ':id' => $id
    ]);
 
 
    header("Location: read.php");
}
?>

<form method="post">
    Item: <input type="text" name="item" required><br>
    Price: <input type="number" step="0.01" name="price" required><br>
    Quantity: <input type="number" name="qty" required><br>
    <button type="submit">Save</button>
</form>