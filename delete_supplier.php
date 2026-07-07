<?php
session_start();
include 'db.php';

// Allow only Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

// Check Supplier ID
if (!isset($_GET['id'])) {
    die("Invalid Supplier ID");
}

$id = intval($_GET['id']);

// Check if supplier exists
$check = $conn->query("SELECT * FROM suppliers WHERE id='$id'");

if ($check->num_rows == 0) {

    echo "<script>
    alert('Supplier Not Found');
    window.location='suppliers.php';
    </script>";

    exit();

}

// Delete Supplier
$sql = "DELETE FROM suppliers WHERE id='$id'";

if ($conn->query($sql)) {

    echo "<script>
    alert('Supplier Deleted Successfully');
    window.location='suppliers.php';
    </script>";

} else {

    echo "<script>
    alert('Delete Failed');
    window.location='suppliers.php';
    </script>";

}

$conn->close();
?>