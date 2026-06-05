<?php
session_start();
include 'config/db.php';

// Initialize cart if not exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];

    if (!isset($SESSION['users_id'])){
        header("Location: login.php");
        exit;
    }
}

// Add to cart
if (isset($_GET['add'])) {
    $product_id = (int)$_GET['add'];
    if (!isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] = 1; // first time adding
    } else {
        $_SESSION['cart'][$product_id]++; // increase quantity
    }
    header("Location: shop.php"); // refresh
    exit();
}

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Style_hub</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container { width: 90%; margin: auto; display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; }
        .product { background: #fff; border: 1px solid #ddd; width: 250px; text-align: center; padding: 15px; border-radius: 8px; }
        .product img { width: 200px; height: 200px; object-fit: cover; margin-bottom: 10px; border-radius: 5px; }
        .price { color: green; font-weight: bold; }
        .cart-link { display: block; text-align: right; margin: 10px; }
        button { background: #000; color: #fff; padding: 8px 15px; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #444; }
    </style>
</head>
<body>

<h2 style="text-align:center;">🛍 Style_hub</h2>

<h2>Welcome 👋</h2>
<a href="logout.php"><button>Logout</button></a>
<hr>



<a class="cart-link" href="cart.php"><button>🛒 View Cart (<?= array_sum($_SESSION['cart']) ?>)</button></a>


<div class="container">
    <?php while($row = $result->fetch_assoc()): ?>
        <div class="product">
            <img src="uploads/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['name']) ?>">
            <h3><?= htmlspecialchars($row['name']) ?></h3>
            <p><?= htmlspecialchars($row['description']) ?></p>
            <p class="price">R<?= number_format($row['price'], 2) ?></p>
            <a href="shop.php?add=<?= $row['id'] ?>"><button>Add to Cart</button></a>
            
        </div>
       
    <?php endwhile; ?>
</div>


</body>
</html>
