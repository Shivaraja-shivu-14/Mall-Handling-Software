<?php
session_start();

// Always use __DIR__ to avoid path confusion
include __DIR__ . "/db.php";

// Manager access check (normalize role to lowercase)
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== "manager") {
    header("Location: firstpage.php");
    exit();
}

// Dashboard Data

// Total Products
$product_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
if (!$product_query) {
    die("Products query failed: " . mysqli_error($conn));
}
$product_data = mysqli_fetch_assoc($product_query);

// Total Customers
$customer_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM customers");
if (!$customer_query) {
    die("Customers query failed: " . mysqli_error($conn));
}
$customer_data = mysqli_fetch_assoc($customer_query);

// Total Sales
$sales_query = mysqli_query($conn, "SELECT SUM(total_amount) AS total FROM sales");
if (!$sales_query) {
    die("Sales query failed: " . mysqli_error($conn));
}
$sales_data = mysqli_fetch_assoc($sales_query);

// Low Stock Products
$stock_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products WHERE stock <= 10");
if (!$stock_query) {
    die("Stock query failed: " . mysqli_error($conn));
}
$stock_data = mysqli_fetch_assoc($stock_query);
?>
<!DOCTYPE html>
<html>
<head>
<head>

<meta charset="UTF-8">

<title>Manager Dashboard</title>

<link rel="stylesheet" href="../css/style.css">

</head>

<style>
.dashboard-container{padding:30px;}
.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
.card{padding:25px;border-radius:15px;background:white;box-shadow:0 5px 20px rgba(0,0,0,0.1);transition:.3s;}
.card:hover{transform:translateY(-5px);}
.card h3{margin-bottom:10px;}
.number{font-size:28px;font-weight:bold;}
.welcome{background:#222;color:white;padding:25px;border-radius:15px;margin-bottom:25px;}
.actions{margin-top:30px;display:flex;gap:20px;}
.actions a{text-decoration:none;padding:15px 25px;background:#007bff;color:white;border-radius:10px;}
</style>
</head>
<body>


<div class="dashboard-container">
  <div class="welcome">
    <h1>Welcome Manager 👋</h1>
    <h2><p>Manage inventory, sales and customer activities from here.</p></h2>
  </div>

  <div class="cards">
    <div class="card">
      <h3>Total Products</h3>
      <div class="number"><div class="number">
  <?php echo isset($product_data['total']) ? $product_data['total'] : 0; ?>
</div>

<div class="number">
  <?php echo isset($customer_data['total']) ? $customer_data['total'] : 0; ?>
</div>

<div class="number">
  ₹ <?php echo number_format(isset($sales_data['total']) ? $sales_data['total'] : 0, 2); ?>
</div>

<div class="number">
  <?php echo isset($stock_data['total']) ? $stock_data['total'] : 0; ?>
</div>


    <div class="card">
      <h3>Total Customers</h3>
      <div class="number"><div class="number">
  <?php echo isset($product_data['total']) ? $product_data['total'] : 0; ?>
</div>

<div class="number">
  <?php echo isset($customer_data['total']) ? $customer_data['total'] : 0; ?>
</div>

<div class="number">
  ₹ <?php echo number_format(isset($sales_data['total']) ? $sales_data['total'] : 0, 2); ?>
</div>

<div class="number">
  <?php echo isset($stock_data['total']) ? $stock_data['total'] : 0; ?>
</div>

    <div class="card">
  <h3>Total Products</h3>
  <div class="number">
    <?php echo isset($product_data['total']) ? $product_data['total'] : 0; ?>
  </div>
</div>

<div class="card">
  <h3>Total Customers</h3>
  <div class="number">
    <?php echo isset($customer_data['total']) ? $customer_data['total'] : 0; ?>
  </div>
</div>

<div class="card">
  <h3>Total Sales</h3>
  <div class="number">
    ₹ <?php echo number_format(isset($sales_data['total']) ? $sales_data['total'] : 0, 2); ?>
  </div>
</div>

<div class="card">
  <h3>Low Stock</h3>
  <div class="number">
    <?php echo isset($stock_data['total']) ? $stock_data['total'] : 0; ?>
  </div>
</div>
  <div class="actions">
    <a href="manager_inventory.php">Inventory</a>
    <a href="manager_sales.php">Sales</a>
    <a href="manager_customers.php">Customers</a>
    <a href="manager_reports.php">Reports</a>
  </div>
</div>

</body>
</html>
