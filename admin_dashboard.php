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

    </style>

</head>
<body>
  <div class="sidebar">
    <div class="logo">🏬 MHS</div>
    <ul>
      <li>🏠 Dashboard</li>
      <li><a href="user.php" class="a">👤 Users</a></li>
      <li>📦 Products</li>
      <li>🗂 Categories</li>
      <li>🚚 Suppliers</li>
      <li>📊 Inventory</li>
      <li>💰 Sales</li>
      <li>📈 Reports</li>
      <li>⚙ Settings</li>
      <li>👤 Profile</li>
      <li>🚪 Logout</li>
    </ul>
  </div>

  <div class="main-content">
    <header>
      <h1>Mall Handling Software</h1>
      <div class="header-right">
        🔔 <span><?php echo $_SESSION['full_name']; ?> (Admin)</span>
        <a href="../logout.php">Logout</a>
      </div>
    </header>

    <section class="cards">
      <div class="card">👤 Total Users <h2>15</h2></div>
      <div class="card">📦 Products <h2>128</h2></div>
      <div class="card">💰 Today's Sales <h2>₹25,450</h2></div>
      <div class="card">⚠ Low Stock Items <h2>9</h2></div>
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
