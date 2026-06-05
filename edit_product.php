<?php include 'config/db.php'; ?>

<?php



$id = $_GET['id'];
$result = $conn->query("SELECT * FROM products WHERE id=$id");
$product = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];

    if (!empty($_FILES["image"]["name"])) {
        $target_dir = "uploads";
        $target_file = $target_dir . basename($_FILES["image"]["name"]);
        move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
        $conn->query("UPDATE products SET name='$name', description='$desc', price='$price', image='$target_file' WHERE id=$id");
    } else {
        $conn->query("UPDATE products SET name='$name', description='$desc', price='$price' WHERE id=$id");
    }
    echo "Product updated!";
}
?>


<!DOCTYPE html>
<html>
<head>
  <title>Edit Product</title>
  <style>
      /* ===== General Layout ===== */
body {
  font-family: Arial, sans-serif;
  background: #f4f6f9;
  margin: 0;
  padding: 0;
  color: #333;
}

.container {
  max-width: 900px;
  margin: 40px auto;
  background: #fff;
  padding: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* ===== Page Heading ===== */
h2 {
  text-align: center;
  color: #2c3e50;
  margin-bottom: 25px;
}

/* ===== Form Styling ===== */
form {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

label {
  font-weight: bold;
  margin-bottom: 5px;
}

input[type="text"],
input[type="number"],
input[type="file"],
textarea,
select {
  width: 100%;
  padding: 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  transition: border 0.3s, box-shadow 0.3s;
}

input:focus,
textarea:focus,
select:focus {
  border-color: #3498db;
  box-shadow: 0 0 5px rgba(52,152,219,0.4);
  outline: none;
}

/* ===== Buttons ===== */
button {
  background: #3498db;
  color: #fff;
  padding: 12px 18px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-size: 15px;
  font-weight: bold;
  transition: background 0.3s;
}

button:hover {
  background: #2980b9;
}

/* ===== Product Table ===== */
.product-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 40px;
}

.product-table th,
.product-table td {
  padding: 12px;
  border: 1px solid #ddd;
  text-align: center;
  font-size: 14px;
}

.product-table th {
  background: #2c3e50;
  color: #fff;
  text-transform: uppercase;
}

.product-table tr:nth-child(even) {
  background: #f9f9f9;
}

.product-table tr:hover {
  background: #f1f1f1;
}

/* ===== Action Buttons ===== */
.edit-btn,
.delete-btn {
  padding: 6px 12px;
  border-radius: 6px;
  text-decoration: none;
  font-size: 13px;
  font-weight: bold;
  color: #fff;
  transition: 0.3s;
}

.edit-btn {
  background: #27ae60;
}

.edit-btn:hover {
  background: #219150;
}

.delete-btn {
  background: #e74c3c;
}

.delete-btn:hover {
  background: #c0392b;
}

  </style>
</head>
<body>
<div class="container">
  <h2>Edit Product</h2>
  <form action="update_product.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">

    <label>Product Name</label>
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required>

    <label>Price (R)</label>
    <input type="number" name="price" step="0.01" value="<?php echo $product['price']; ?>" required>

    <label>Category</label>
    <select name="category">
      <option value="men" <?php if($product['category']=="men") echo "selected"; ?>>Men</option>
      <option value="women" <?php if($product['category']=="women") echo "selected"; ?>>Women</option>
      <option value="kids" <?php if($product['category']=="kids") echo "selected"; ?>>Kids</option>
      <option value="accessories" <?php if($product['category']=="accessories") echo "selected"; ?>>Accessories</option>
    </select>

    <label>Description</label>
    <textarea name="description" rows="4"><?php echo $product['description']; ?></textarea>

    <label>Current Image</label><br>
    <img src="uploads/<?php echo $product['image']; ?>" width="100"><br><br>
    <label>Upload New Image</label>
    <input type="file" name="image">

    <button type="submit">Update Product</button>
    <a href="admin_dashboard.php">Back to Dashboard</a>
  </form>
</div>
</body>
</html>

