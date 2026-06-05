<?php
include 'config/db.php'; // your DB connection

if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // ensure it's an integer

    // 1. Get image filename
    $stmt = $conn->prepare("SELECT image FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    if ($result) {
        $image = $result['image'];

        // 2. Delete image file if exists
        $filePath = "uploads" . $image;
        if (!empty($image) && file_exists($filePath)) {
            unlink($filePath);
        }

        // 3. Delete record from database
        $delete = $conn->prepare("DELETE FROM products WHERE id=?");
        $delete->bind_param("i", $id);
        if ($delete->execute()) {
            echo "<p style='color:green;text-align:center;'>Product deleted successfully!</p>";
        } else {
            echo "<p style='color:red;text-align:center;'>Error deleting product.</p>";
        }
    } else {
        echo "<p style='color:red;text-align:center;'>Product not found.</p>";
    }
} else {
    echo "<p style='color:red;text-align:center;'>No product ID given.</p>";
}
?>
