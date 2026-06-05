<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password')";
    if ($conn->query($sql)) {
        echo "✅ Registration successful. ";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background: #f4f4f9;
            display: flex;
            height: 100v;
            justify-content: center;
            align-items: center;
        }
        .register-box{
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
            background: #28a745;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px; 
        }
        button:hover{
            background: #218838;      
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
            color:#28a745;
        }







    </style>
</head>
<body>
    <div class="register-box">
<h2>Customer Registration</h2>
<form method="post">
    <input type="text" name="name" placeholder="Full Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit">Register</button>
    
</form>
<div class="link">
    <p>Already have an account? <a href="login.php">Login Here</a></p>


</div>
</div>

    
</body>
</html>
