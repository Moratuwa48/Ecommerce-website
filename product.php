<?php
include 'db.php';

if(isset($_POST['submit'])){
    $name = $_POST['name'];
    $price = $_POST['price'];

    $image_name = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    $target = "uploads/" . basename($image_name);

    if(move_uploaded_file($image_tmp, $target)){
        $sql = "INSERT INTO products (name, price, image) VALUES ('$name', '$price', '$target')";
        if($conn->query($sql)){
            echo "Product uploaded successfully!";
        } else {
            echo "Database error: " . $conn->error;
        }
    } else {
        echo "Failed to upload image!";
    }
}
?>

<h2>Upload Product</h2>
<form method="POST" enctype="multipart/form-data">
    Product Name: <input type="text" name="name" required><br><br>
    Price: <input type="number" name="price" step="0.01" required><br><br>
    Image: <input type="file" name="image" accept="image/*" required><br><br>
    <button type="submit" name="submit">Upload Product</button>
</form>
