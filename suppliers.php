<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM suppliers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Supplier Management</title>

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

<h2>Supplier Management</h2>

<a href="add_supplier.php" class="add-btn">
+ Add Supplier
</a>

</div>

<table>

<tr>

<th>ID</th>
<th>Supplier Code</th>
<th>Supplier Name</th>
<th>Contact Person</th>
<th>Phone</th>
<th>Email</th>
<th>Status</th>
<th>Action</th>

</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['supplier_code']; ?></td>

<td><?php echo $row['supplier_name']; ?></td>

<td><?php echo $row['contact_person']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a class="edit"
href="edit_supplier.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_supplier.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this supplier?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>