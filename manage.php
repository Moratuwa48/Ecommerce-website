<?php
include 'config/db.php';

// Delete product if requested
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Delete image file first
    $getImage = $conn->prepare("SELECT image FROM products WHERE id=?");
    $getImage->bind_param("i", $id);
    $getImage->execute();
    $imgResult = $getImage->get_result()->fetch_assoc();
    if ($imgResult && file_exists("uploads/" . $imgResult['image'])) {
        unlink("uploads/" . $imgResult['image']);
    }

    // Delete product from database
    $delete = $conn->prepare("DELETE FROM products WHERE id=?");
    $delete->bind_param("i", $id);
    $delete->execute();

    echo "<p style='color:green;text-align:center;'>Product deleted successfully!</p>";
}

// Fetch all products
$result = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Products</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .container {
            width: 90%;
            margin: 20px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        h2 { text-align: center; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        table th {
            background: #222;
            color: #fff;
        }
        img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
        }
        .actions a {
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 14px;
        }
        .edit {
            background: #4CAF50;
            color: white;
        }
        .delete {
            background: #E53935;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Manage Products</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Picture</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price (R)</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><img src="uploads<?= htmlspecialchars($row['image']) ?>" alt=""></td>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td><?= number_format($row['price'], 2) ?></td>
                <td class="actions">
                    <a href="edit_product.php?id=<?= $row['id'] ?>" class="edit">Edit</a>
                    <a href="manage_products.php?delete=<?= $row['id'] ?>" class="delete" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                    <a href="delete.php?id=<?=$row['id']?>"onclick="return confirm('Are you sure you want to delete this product');">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>
