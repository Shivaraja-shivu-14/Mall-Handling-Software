<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM products ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Product Management</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Poppins,sans-serif;
}

body{
    background:#f5f7fa;
}

.header{
    background:#0f172a;
    color:#fff;
    padding:20px;
    font-size:24px;
    font-weight:bold;
}

.container{
    width:95%;
    margin:30px auto;
}

.top{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

input[type=text]{
    width:300px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:8px;
}

.add-btn{
    background:#2563eb;
    color:#fff;
    text-decoration:none;
    padding:10px 20px;
    border-radius:8px;
}

table{
    width:100%;
    border-collapse:collapse;
    background:#fff;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

th{
    background:#2563eb;
    color:#fff;
    padding:15px;
}

td{
    padding:12px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

.edit{
    background:#10b981;
    color:#fff;
    padding:6px 12px;
    text-decoration:none;
    border-radius:5px;
}

.delete{
    background:#ef4444;
    color:#fff;
    padding:6px 12px;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>

<body>

<div class="header">
📦 Product Management
</div>

<div class="container">

<div class="top">

<input type="text" placeholder="Search Product">

<a href="add_product.php" class="add-btn">
+ Add Product
</a>

</div>

<table>

<tr>
<th>ID</th>
<th>Code</th>
<th>Product Name</th>
<th>Category</th>
<th>Brand</th>
<th>Purchase</th>
<th>Selling</th>
<th>Stock</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['product_code']; ?></td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td><?php echo $row['brand']; ?></td>

<td>₹<?php echo $row['purchase_price']; ?></td>

<td>₹<?php echo $row['selling_price']; ?></td>

<td><?php echo $row['stock']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a class="edit"
href="edit_product.php?id=<?php echo $row['id']; ?>">
Edit
</a>

<a class="delete"
href="delete_product.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('Delete this product?')">
Delete
</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>