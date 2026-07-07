<?php
session_start();

// Manager access check
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== "manager") {
    header("Location: firstpage.php");
    exit();
}

include __DIR__ . "/db.php";

// Fetch Products
$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manager Inventory</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
.container {
    padding: 30px;
}
.title {
    margin-bottom: 20px;
    font-size: 28px;
    font-weight: bold;
    color: #333;
}
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
table th {
    background: #007bff;
    color: white;
    padding: 15px;
    text-align: left;
}
table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
tr:hover {
    background: #f1f1f1;
}
.stock-low {
    color: #dc3545;
    font-weight: bold;
}
.stock-ok {
    color: #28a745;
    font-weight: bold;
}
.no-data {
    text-align: center;
    padding: 20px;
    font-style: italic;
    color: #666;
}
/* Manager Sidebar */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px;
    height: 100vh;
    background: #1e293b;
    padding: 25px 15px;
    box-shadow: 5px 0 20px rgba(0,0,0,0.15);
    z-index: 1000;
}


.sidebar h3 {
    color: white;
    text-align: center;
    margin-bottom: 30px;
    font-size: 22px;
}


.sidebar a {
    display: block;
    color: #e2e8f0;
    text-decoration: none;
    padding: 14px 18px;
    margin: 8px 0;
    border-radius: 10px;
    font-size: 16px;
    transition: 0.3s ease;
}


.sidebar a:hover {
    background: #2563eb;
    color: white;
    transform: translateX(5px);
}


.sidebar a.active {
    background: #2563eb;
    color: white;
}


/* Main content adjustment */

.container,
.dashboard-container {
    margin-left: 270px;
    padding: 30px;
}


/* Mobile Responsive */

@media(max-width:768px){

    .sidebar{
        width:200px;
    }


    .container,
    .dashboard-container{
        margin-left:220px;
        padding:15px;
    }

}
</style>
</head>
<body>

<!-- Sidebar include (adjust path if sidebar file exists) -->
<?php 
$sidebarPath = __DIR__ . "/manager_sidebar.php";
if (file_exists($sidebarPath)) {
    include $sidebarPath;
}
?>
<div class="sidebar">

<h3>Manager Panel</h3>

<a href="manager_dashboard.php">
Dashboard
</a>

<a href="manager_inventory.php">
Inventory
</a>

<a href="manager_sales.php">
Sales
</a>

<a href="manager_customers.php">
Customers
</a>

<a href="manager_reports.php">
Reports
</a>

<a href="change_password.php">
Change Password
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="container">
    <h2 class="title">Inventory Management</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Product Name</th>
            <th>Category</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Status</th>
        </tr>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['product_name']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td>₹ <?php echo number_format($row['price'], 2); ?></td>
                    <td><?php echo $row['stock']; ?></td>
                    <td>
                        <?php if ($row['stock'] <= 10): ?>
                            <span class="stock-low">Low Stock</span>
                        <?php else: ?>
                            <span class="stock-ok">Available</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="no-data">No Products Found</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
