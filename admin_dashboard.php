<?php

session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: ../index.php");
    exit();
}

$result = $conn->query("SELECT COUNT(*) AS count FROM users");
$totalUsers = $result ? $result->fetch_assoc() : array('count'=>0);

// Temporary values
$totalProducts = array('count'=>0);
$todaysSales   = array('total'=>0);
$lowStock      = array('count'=>0);

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard - Mall Handling Software</title>
  <style>
body {
  margin: 0;
  font-family: Arial, sans-serif;
  background: #F5F7FA;
  display: flex;
}

.sidebar {
  width: 220px;
  background: #0F172A;
  color: #fff;
  min-height: 100vh;
  padding: 20px 0;
}

.sidebar .logo {
  text-align: center;
  font-size: 20px;
  margin-bottom: 20px;
}

.sidebar ul {
  list-style: none;
  padding: 0;
}

.sidebar ul li {
  padding: 12px 20px;
  cursor: pointer;
}

.sidebar ul li:hover {
  background: #2563EB;
}

.main-content {
  flex: 1;
  padding: 20px;
}

header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.cards {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin: 20px 0;
}

.card {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
  text-align: center;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.activities {
  background: #fff;
  padding: 20px;
  border-radius: 8px;
}

@media (max-width: 768px) {
  .cards {
    grid-template-columns: 1fr 1fr;
  }
}

@media (max-width: 480px) {
  .cards {
    grid-template-columns: 1fr;
  }
  .sidebar {
    width: 60px;
  }
  .sidebar ul li {
    font-size: 12px;
  }
}

.a{
    color: #fff;
    text-decoration: none;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 15px;
  font-family: Arial, sans-serif;
}

.header-right span {
  background: #2563EB;
  color: #fff;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 14px;
  font-weight: bold;
}

.header-right a {
  text-decoration: none;
  background: #DC2626;
  color: #fff;
  padding: 8px 16px;
  border-radius: 6px;
  font-size: 14px;
  transition: background 0.3s ease;
}

.header-right a:hover {
  background: #B91C1C;
}

.header-right button {
  background: #10B981;
  color: #fff;
  border: none;
  padding: 8px 16px;
  border-radius: 6px;
  font-size: 14px;
  cursor: pointer;
  transition: background 0.3s ease;
}

.header-right button:hover {
  background: #059669;
}


    </style>

</head>
<body>
  <div class="sidebar">
    <div class="logo">🏬 MHS</div>
    <ul>
      <li>🏠 Dashboard</li>
      <li><a href="user.php" class="a">👤 Users</a></li>
      <li><a href="product.php" class="a">📦 Products</a></li>
      <li><a href="categories.php" class="a">🗂 Categories</a></li>
      <li><a href="suppliers.php" class="a">🚚 Suppliers</a></li>
      <li><a href="inventory.php" class="a">📊 Inventory</a></li>
      <li><a href="sales.php" class="a">💰 Sales</a></li>
      <li><a href="reports.php" class="a">📈 Reports</a></li>
      <li><a href="settings.php" class="a">⚙ Settings</a></li>
      <li><a href="firstpage.php" class="a">🚪 Logout</a></li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      <h1>Mall Handling Software</h1>
    </header>

    <div class="header-right">
    🔔 <span><?php echo $_SESSION['full_name']; ?> (Admin)</span>
    <button onclick="alert('Notifications feature coming soon!')">Notifications</button>
    <a href="firstpage.php">Logout</a>
</div>

    <?php
include 'db.php';

// Users
$resultUsers = $conn->query("SELECT COUNT(*) AS count FROM users");
$totalUsers = 0;
if ($resultUsers) {
    $rowUsers = $resultUsers->fetch_assoc();
    $totalUsers = $rowUsers['count'];
}

// Products
$resultProducts = $conn->query("SELECT COUNT(*) AS count FROM products");
$totalProducts = 0;
if ($resultProducts) {
    $rowProducts = $resultProducts->fetch_assoc();
    $totalProducts = $rowProducts['count'];
}

// Sales
$resultSales = $conn->query("SELECT SUM(amount) AS total FROM sales WHERE DATE(created_at) = CURDATE()");
$todaysSales = 0;
if ($resultSales) {
    $rowSales = $resultSales->fetch_assoc();
    $todaysSales = $rowSales['total'];
}

// Inventory
$resultStock = $conn->query("SELECT COUNT(*) AS count FROM inventory WHERE quantity < 10");
$lowStock = 0;
if ($resultStock) {
    $rowStock = $resultStock->fetch_assoc();
    $lowStock = $rowStock['count'];
}
?>
<section class="cards">
  <div class="card">👤 Total Users <h2><?php echo $totalUsers; ?></h2></div>
  <div class="card">📦 Products <h2><?php echo $totalProducts; ?></h2></div>
  <div class="card">💰 Today's Sales <h2>₹<?php echo $todaysSales ? $todaysSales : 0; ?></h2></div>
  <div class="card">⚠ Low Stock Items <h2><?php echo $lowStock; ?></h2></div>
</section>

    <section class="activities">
      <h2>Recent Activities</h2>
      <ul>
        <li>✔ Product Added</li>
        <li>✔ New Employee Created</li>
        <li>✔ Stock Updated</li>
        <li>✔ Bill #125 Generated</li>
        <li>✔ Supplier Added</li>
      </ul>
    </section>
  </div>
</body>
</html>
