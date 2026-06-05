<?php
session_start();
include 'config/db.php';



if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<h2>Your cart is empty 🛒</h2>";
    echo "<a href='shop.php'>Go back to shop</a>";
    exit();
}

// Handle remove item
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($_SESSION['cart'][$id]);
    header("Location: cart.php");
    exit();
}

// Fetch product details for cart
$ids = implode(",", array_keys($_SESSION['cart']));
$result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cart</title>
    <style>
        table { width: 80%; margin: auto; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #f4f4f4; }
        img { width: 80px; }
        .checkout { margin: 20px auto; display: block; width: 200px; padding: 10px; background: green; color: #fff; text-align: center; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

<h2 style="text-align:center;">🛒 Your Cart</h2>
<table>
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Subtotal</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): 
        $qty = $_SESSION['cart'][$row['id']];
        $subtotal = $row['price'] * $qty;
        $total += $subtotal;
    ?>
    <tr>
        <td><img src="uploads/<?= $row['image'] ?>"></td>
        <td><?= $row['name'] ?></td>
        <td>$<?= number_format($row['price'], 2) ?></td>
        <td><?= $qty ?></td>
        <td>$<?= number_format($subtotal, 2) ?></td>
        <td><a href="cart.php?remove=<?= $row['id'] ?>">❌ Remove</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<h3 style="text-align:center;">Total: R<?= number_format($total, 2) ?></h3>
<a class="checkout" href="checkout.php">Proceed to Checkout</a>
<a href="shop.php"> Back to shop</a>

</body>
</html>
