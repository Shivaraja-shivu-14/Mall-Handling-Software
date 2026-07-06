<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location:index.php");
    exit();
}

$result = $conn->query("SELECT * FROM users ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Management</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    background:#f4f7fc;
}

.header{
    background:#0f172a;
    color:white;
    padding:20px;
    font-size:24px;
    font-weight:bold;
}

.container{
    width:95%;
    margin:30px auto;
}

.top-bar{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

.top-bar input{
    width:300px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

.add-btn{
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:10px 20px;
    border-radius:8px;
}

table{
    width:100%;
    background:white;
    border-collapse:collapse;
    box-shadow:0 5px 20px rgba(0,0,0,.1);
}

th{
    background:#2563eb;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f9f9f9;
}

.edit{
    background:#10b981;
    color:white;
    padding:6px 15px;
    border-radius:5px;
    text-decoration:none;
}

.delete{
    background:#ef4444;
    color:white;
    padding:6px 15px;
    border-radius:5px;
    text-decoration:none;
}

</style>

</head>

<body>

<div class="header">
Mall Handling Software - User Management
</div>

<div class="container">

<div class="top-bar">

<input type="text" placeholder="Search User">

<a href="add_user.php" class="add-btn">
+ Add User
</a>

</div>

<table>

<tr>
<th>ID</th>
<th>User ID</th>
<th>Full Name</th>
<th>Role</th>
<th>Status</th>
<th>Created</th>
<th>Action</th>
</tr>

<?php

while($row = $result->fetch_assoc())
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['user_id']; ?></td>

<td><?php echo $row['full_name']; ?></td>

<td><?php echo $row['role']; ?></td>

<td><?php echo $row['status']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a class="edit" href="edit_user.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_user.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this user?')">
Delete
</a>

</td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>