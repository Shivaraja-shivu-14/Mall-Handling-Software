<?php
session_start();
include 'db.php';

// Allow only Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

// Check Product ID
if (!isset($_GET['id'])) {
    die("Invalid Product ID");
}

$id = intval($_GET['id']);

// Delete Product
$sql = "DELETE FROM products WHERE id = $id";

if ($conn->query($sql)) {

    echo "<script>
        alert('Product Deleted Successfully');
        window.location='product.php';
    </script>";

} else {

    echo "<script>
        alert('Delete Failed');
        window.location='product.php';
    </script>";

}

$conn->close();
?>