<?php
session_start();

// Manager access check
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== "manager") {
    header("Location: login.php");
    exit();
}

include __DIR__ . "/db.php";

// Total Sales
$total_sales_query = mysqli_query($conn, "SELECT SUM(total_amount) AS total FROM sales");
if (!$total_sales_query) {
    die("Total sales query failed: " . mysqli_error($conn));
}
$total_sales = mysqli_fetch_assoc($total_sales_query);

// Total Bills
$total_bill_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM sales");
if (!$total_bill_query) {
    die("Total bills query failed: " . mysqli_error($conn));
}
$total_bills = mysqli_fetch_assoc($total_bill_query);

// Today's Sales (use sale_date instead of created_at)
$today_sales_query = mysqli_query($conn,
    "SELECT SUM(total_amount) AS total 
     FROM sales 
     WHERE DATE(sale_date) = CURDATE()");
if (!$today_sales_query) {
    die("Today's sales query failed: " . mysqli_error($conn));
}
$today_sales = mysqli_fetch_assoc($today_sales_query);

// All Sales
$sales_query = mysqli_query($conn, "SELECT * FROM sales ORDER BY id DESC");
if (!$sales_query) {
    die("Sales list query failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manager Sales</title>
<link rel="stylesheet" href="../css/style.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
}
.main-content {
    margin-left: 260px;
    padding: 30px;
}
.cards {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.card {
    background: white;
    padding: 25px;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
.card h3 {
    margin-bottom: 10px;
}
.amount {
    font-size: 25px;
    font-weight: bold;
}
table {
    width: 100%;
    margin-top: 30px;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}
th {
    background: #1e293b;
    color: white;
    padding: 15px;
    text-align: left;
}
td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}
tr:hover {
    background: #f1f1f1;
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

<?php 
$sidebarPath = __DIR__ . "/manager_sidebar.php";
if (file_exists($sidebarPath)) {
    include $sidebarPath;
}
?>

<div class="sidebar">

<h3>
Manager Panel
</h3>

<a href="manager_dashboard.php">
🏠 Dashboard
</a>

<a href="manager_inventory.php">
📦 Inventory
</a>
</div>

<div class="main-content">
    <h2>Sales Management</h2>

    <div class="cards">
        <div class="card">
            <h3>Total Sales</h3>
            <div class="amount">
                ₹ <?php echo number_format(isset($total_sales['total']) ? $total_sales['total'] : 0, 2); ?>
            </div>
        </div>

        <div class="card">
            <h3>Total Bills</h3>
            <div class="amount">
                <?php echo isset($total_bills['total']) ? $total_bills['total'] : 0; ?>
            </div>
        </div>

        <div class="card">
            <h3>Today's Sales</h3>
            <div class="amount">
                ₹ <?php echo number_format(isset($today_sales['total']) ? $today_sales['total'] : 0, 2); ?>
            </div>
        </div>
    </div>

    <table>
        <tr>
            <th>Bill ID</th>
            <th>Invoice No</th>
            <th>Customer</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Payment Method</th>
        </tr>
        <?php if (mysqli_num_rows($sales_query) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($sales_query)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['invoice_no']); ?></td>
                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                    <td>₹ <?php echo number_format($row['total_amount'], 2); ?></td>
                    <td><?php echo $row['sale_date']; ?></td>
                    <td><?php echo htmlspecialchars($row['payment_method']); ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6" class="no-data">No Sales Found</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>
