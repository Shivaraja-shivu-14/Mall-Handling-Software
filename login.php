<?php
session_start();
include 'db.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $selected_role = strtolower(trim($_POST['role']));
    $user_input    = trim($_POST['username']); 
    $pass_input    = trim($_POST['password']);

    // Map form role values to DB role values
    $role_map = array(
        'administrator' => 'Admin',
        'manager'       => 'Manager',
        'employee'      => 'Employee',
        'cashier'       => 'Cashier'
    );
    
    $db_role = isset($role_map[$selected_role]) ? $role_map[$selected_role] : '';

    $stmt = $conn->prepare("SELECT id, user_id, full_name, password, role 
                        FROM users 
                        WHERE user_id = ? AND LOWER(role) = ?");
$db_role = strtolower($selected_role); // 'manager'
$stmt->bind_param("ss", $user_input, $db_role);
    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    $stmt->bind_param("ss", $user_input, $db_role);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

      if ($pass_input === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = strtolower($user['role']);

    switch (strtolower($user['role'])) {
        case 'admin':
            header("Location: admin_dashboard.php");
            break;
        case 'manager':
            header("Location: manager_dashboard.php");
            break;
        case 'cashier':
            header("Location: cashier_dashboard.php");
            break;
        default:
            header("Location: employee_dashboard.php");
    }
    exit();
} else {
    echo "<script>alert('Incorrect Password!'); window.location.href='firstpage.php';</script>";
}

    } else {
        echo "<script>alert('No user found with those credentials or matching role!'); window.location.href='firstpage.php';</script>";
    }

    $stmt->close();
}
$conn->close();
?>
