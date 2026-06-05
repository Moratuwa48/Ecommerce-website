<?php
include 'config/db.php';

// Get products grouped by categories
$categories = ["Men", "Women", "Kids", "Accessories"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shop</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f8f8f8; margin: 0; padding: 0; }
        h2 { background: #222; color: #fff; padding: 10px; margin: 0; }
        .category-section { padding: 20px; }
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 20px;
        }
        .product-card {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
            padding: 15px;
            text-align: center;
        }
        .product-card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 6px;
        }
        .product-card h3 {
            margin: 10px 0 5px;
        }
        .product-card p {
            margin: 5px 0;
            font-size: 14px;
            color: #555;
        }
        .price {
            color: green;
            font-weight: bold;
        }
        .buy-btn {
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
            background: #222;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
        .buy-btn:hover {
            background: #444;
        }
    </style>
</head>
<body>

<?php foreach ($categories as $cat): ?>
    <h2><?php echo $cat; ?> Collection</h2>
    <div class="category-section">
        <div class="product-grid">
        <?php
            $stmt = $conn->prepare("SELECT * FROM products WHERE category=?");
            $stmt->bind_param("s", $cat);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="product-card">';
                    echo '<img src="uploads' . $row['image'] . '" alt="' . $row['name'] . '">';
                    echo '<h3>' . $row['name'] . '</h3>';
                    echo '<p>' . $row['description'] . '</p>';
                    echo '<p class="price">$' . number_format($row['price'], 2) . '</p>';
                    echo '<a class="buy-btn" href="#">Buy Now</a>';
                    echo '</div>';
                }
            } else {
                echo "<p>No products available in this category.</p>";
            }
        ?>
        </div>
    </div>
<?php endforeach; ?>

</body>
</html>



