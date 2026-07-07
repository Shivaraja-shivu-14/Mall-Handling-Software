<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

// Total Products
$product = $conn->query("SELECT COUNT(*) AS total FROM products");
$product = $product->fetch_assoc();

// Total Categories
$category = $conn->query("SELECT COUNT(*) AS total FROM categories");
$category = $category->fetch_assoc();

// Total Suppliers
$supplier = $conn->query("SELECT COUNT(*) AS total FROM suppliers");
$supplier = $supplier->fetch_assoc();

// Total Users
$user = $conn->query("SELECT COUNT(*) AS total FROM users");
$user = $user->fetch_assoc();

// Total Sales
$sales = $conn->query("SELECT SUM(total_amount) AS total FROM sales");
$sales = $sales->fetch_assoc();

// Today's Sales
$today = $conn->query("SELECT SUM(total_amount) AS total FROM sales WHERE DATE(sale_date)=CURDATE()");
$today = $today->fetch_assoc();

// Low Stock
$low = $conn->query("SELECT COUNT(*) AS total FROM products WHERE stock<=10");
$low = $low->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Reports</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial,sans-serif;
}

body{
background:#f4f7fc;
}

.container{
width:95%;
margin:30px auto;
}

h1{
margin-bottom:25px;
color:#2563eb;
}

.cards{

display:grid;
grid-template-columns:repeat(3,1fr);
gap:20px;
margin-bottom:30px;

}

.card{

background:white;
padding:25px;
border-radius:10px;
text-align:center;
box-shadow:0 5px 15px rgba(0,0,0,.15);

}

.card h2{

margin-top:10px;
color:#2563eb;

}

table{

width:100%;
background:white;
border-collapse:collapse;
box-shadow:0 5px 15px rgba(0,0,0,.15);

}

th{

background:#2563eb;
color:white;
padding:14px;

}

td{

padding:12px;
border-bottom:1px solid #ddd;
text-align:center;

}

</style>

</head>

<body>

<div class="container">

<h1>System Reports</h1>

<div class="cards">

<div class="card">
<h3>Total Products</h3>
<h2><?php echo $product['total']; ?></h2>
</div>

<div class="card">
<h3>Total Categories</h3>
<h2><?php echo $category['total']; ?></h2>
</div>

<div class="card">
<h3>Total Suppliers</h3>
<h2><?php echo $supplier['total']; ?></h2>
</div>

<div class="card">
<h3>Total Users</h3>
<h2><?php echo $user['total']; ?></h2>
</div>

<div class="card">
<h3>Total Sales</h3>
<h2>
₹
<?php
if($sales['total']==NULL)
echo "0.00";
else
echo number_format($sales['total'],2);
?>
</h2>
</div>

<div class="card">
<h3>Today's Sales</h3>
<h2>
₹
<?php
if($today['total']==NULL)
echo "0.00";
else
echo number_format($today['total'],2);
?>
</h2>
</div>

<div class="card">
<h3>Low Stock Items</h3>
<h2><?php echo $low['total']; ?></h2>
</div>

</div>

<h2 style="margin-bottom:15px;">Recent Sales</h2>

<table>

<tr>

<th>Invoice</th>
<th>Customer</th>
<th>Amount</th>
<th>Payment</th>
<th>Date</th>

</tr>

<?php

$result = $conn->query("SELECT * FROM sales ORDER BY sale_date DESC LIMIT 10");

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['invoice_no']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td>₹ <?php echo number_format($row['total_amount'],2); ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td><?php echo $row['sale_date']; ?></td>

</tr>

<?php } ?>

</table>

</div>

</body>
</html>