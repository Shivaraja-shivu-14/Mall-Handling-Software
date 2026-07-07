<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$result = $conn->query("SELECT * FROM sales ORDER BY sale_date DESC");

$totalSales = $conn->query("SELECT SUM(total_amount) AS total FROM sales")->fetch_assoc();
$totalBills = $conn->query("SELECT COUNT(*) AS bills FROM sales")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Sales Management</title>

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

.header{

display:flex;

justify-content:space-between;

align-items:center;

margin-bottom:20px;

}

.cards{

display:flex;

gap:20px;

margin-bottom:25px;

}

.card{

flex:1;

background:white;

padding:20px;

border-radius:10px;

box-shadow:0 5px 15px rgba(0,0,0,.15);

text-align:center;

}

.card h2{

color:#2563eb;

margin-top:10px;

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

tr:hover{

background:#f8f8f8;

}

</style>

</head>

<body>

<div class="container">

<div class="header">

<h1>Sales Management</h1>

</div>

<div class="cards">

<div class="card">

<h3>Total Bills</h3>

<h2>

<?php

echo $totalBills['bills'];

?>

</h2>

</div>

<div class="card">

<h3>Total Sales</h3>

<h2>

₹
<?php
if($totalSales['total'] == NULL){
    echo number_format(0,2);
}else{
    echo number_format($totalSales['total'],2);
}
?>
</h2>

</div>

</div>

<table>

<tr>

<th>ID</th>

<th>Invoice No</th>

<th>Customer Name</th>

<th>Total Amount</th>

<th>Payment Method</th>

<th>Sale Date</th>

</tr>

<?php

while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['invoice_no']; ?></td>

<td><?php echo $row['customer_name']; ?></td>

<td>₹ <?php echo number_format($row['total_amount'],2); ?></td>

<td><?php echo $row['payment_method']; ?></td>

<td><?php echo $row['sale_date']; ?></td>

</tr>

<?php

}

?>

</table>

</div>

</body>

</html>