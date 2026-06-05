<?php
session_start();
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $users = $result->fetch_assoc();
        if (password_verify($password, $users['password'])) {
            $_SESSION['users'] = $users['id'];
            $_SESSION['users_name'] = $users['name'];
            header("Location: shop.php");
            exit();
        } else {
            echo "❌ Invalid password.";
        }
    } else {
        echo "❌ No account found with this email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
        .error{
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
        .link{
            text-align: center;
            color: #007bff;
        }
        .link a{
            text-decoration: none;
            color:#007bff;
        }




    </style>
</head>
<body>
<div class="login-box">
<h2>Customer Login</h2>
<form method="post">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Login</button>
    
</form>
<div class="link">
<p>You don't have account? <a href="register.php">Register Here</a></p>
<a href="public.html">Back to Home</a>

</div>
</div>
    
</body>
</html>
