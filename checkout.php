<?php
session_start();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<h2>Your cart is empty 🛒</h2>";
    echo "<a href='shop.php'>Go back to shop</a>";
    exit();
}

// Place order (for now just clear cart)
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $_SESSION['cart'] = [];
    echo "<h2>✅ Order placed successfully!</h2>";
    echo "<a href='shop.php'>Continue Shopping</a>";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            height: 100v;
            justify-content: center;
            align-items: center;
        }
        .login-box{
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            width: 350px;
        }
        input{
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px;
            border-radius: 6px;
        }
        button{
            width: 100%;
            padding: 12px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px; 
        }
        button:hover{
            background: #0056b3;
        }
        
        

    </style>
</head>
<body>
<h2>Checkout</h2>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="text" name="address" placeholder="Shipping Address" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <button type="submit">Place Order</button><br><br>
    <a href="cart.php">Back to Cart</a>

</form>
</body>
</html>
