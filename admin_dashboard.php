<?php include 'config/db.php';

session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef1f5;
            padding: 20px;
        }
        header {
            background: #007bff;
            color: #fff;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        header h2 {
            margin: 0;
        }
        header a {
            color: white;
            text-decoration: none;
            background: black;
            padding: 8px 12px;
            border-radius: 5px;
        }
        header a:hover {
            background: grey;
        }
        .content {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: center;
        }
        th {
            background: #007bff;
            color: #fff;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        
        





    </style>
</head>
<body>

<header>
<h2>Admin Dashboard</h2>
<a href="add_product.php">➕ Add New Product</a><br><br>
<a href = 'logout.php'>Logout</a>
<hr>
</header>

<div class="content">
    <h3>Product List</h3>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM products");
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>".$row['id']."</td>";
        echo "<td><img src='".$row['image']."' width='80'></td>";
        echo "<td>".$row['name']."</td>";
        echo "<td>".$row['description']."</td>";
        echo "<td>$".$row['price']."</td>";
        echo "<td>
                <a href='edit_product.php?id=".$row['id']."' >✏ Edit</a> | 
                <a href='delete_product.php?id=".$row['id']."' onclick=\"return confirm('Are you sure you want to delete this product?');>🗑 Delete</a>
                
            </td>";
       echo " </tr>";
        
    }
?>

</table>

</div>


    
</body>
</html>

