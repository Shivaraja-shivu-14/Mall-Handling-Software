<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM categories ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Category Management</title>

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

.container{
width:95%;
margin:30px auto;
}

.header{
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:20px;
}

h2{
color:#2563eb;
}

.add-btn{

background:#2563eb;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:8px;

}

table{

width:100%;
border-collapse:collapse;
background:white;
box-shadow:0 10px 20px rgba(0,0,0,.1);

}

th{

background:#2563eb;
color:white;
padding:15px;

}

td{

padding:12px;
text-align:center;
border-bottom:1px solid #ddd;

}

.edit{

background:#16a34a;
color:white;
padding:8px 14px;
text-decoration:none;
border-radius:5px;

}

.delete{

background:#dc2626;
color:white;
padding:8px 14px;
text-decoration:none;
border-radius:5px;

}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h2>Category Management</h2>

<a href="add_category.php" class="add-btn">

+ Add Category

</a>

</div>

<table>

<tr>

<th>ID</th>
<th>Category Code</th>
<th>Category Name</th>
<th>Description</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row=$result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_code']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a class="edit"
href="edit_category.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_category.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this category?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>