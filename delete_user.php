<?php
include 'db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i", $id); // integer

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Deleted Successfully'); window.location='http://localhost/Mall%20Handling%20Software/user.php';</script>";
    } else {
        echo "<script>alert('No record found with that ID'); window.location='http://localhost/Mall%20Handling%20Software/user.php';</script>";
    }
} else {
    echo "<script>alert('Delete Failed: " . $conn->error . "'); window.location='http://localhost/Mall%20Handling%20Software/user.php';</script>";
}

$stmt->close();
$conn->close();
?>
