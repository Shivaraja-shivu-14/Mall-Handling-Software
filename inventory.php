<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM products ORDER BY product_name ASC");
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Inventory Management</title>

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

.btn{
padding:10px 18px;
background:#2563eb;
color:white;
text-decoration:none;
border-radius:6px;
margin-left:10px;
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
padding:14px;
}

td{
padding:12px;
text-align:center;
border-bottom:1px solid #ddd;
}

.low{
color:red;
font-weight:bold;
}

.good{
color:green;
font-weight:bold;
}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h2>Inventory Management</h2>

<div>

<a href="stock_in.php" class="btn">
📦 Stock In
</a>

<a href="stock_out.php" class="btn">
📤 Stock Out
</a>

</div>

</div>

<table>

<tr>

<th>Code</th>
<th>Product</th>
<th>Category</th>
<th>Current Stock</th>
<th>Purchase Price</th>
<th>Selling Price</th>
<th>Status</th>

</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['product_code']; ?></td>

<td><?php echo $row['product_name']; ?></td>

<td><?php echo $row['category']; ?></td>

<td>

<?php

if($row['stock'] <= 10){

echo "<span class='low'>".$row['stock']." (Low)</span>";

}else{

echo "<span class='good'>".$row['stock']."</span>";

}

?>

</td>

<td>₹ <?php echo $row['purchase_price']; ?></td>

<td>₹ <?php echo $row['selling_price']; ?></td>

<td><?php echo $row['status']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>

</html>