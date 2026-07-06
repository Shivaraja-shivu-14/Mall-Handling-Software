<?php
session_start();
include 'db.php';

// Only Admin can access
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != "admin") {
    header("Location: index.php");
    exit();
}

// Get User ID
if (!isset($_GET['id'])) {
    die("Invalid User ID");
}

$id = $_GET['id'];

// Fetch User
$result = $conn->query("SELECT * FROM users WHERE id=$id");

if ($result->num_rows == 0) {
    die("User Not Found");
}

$user = $result->fetch_assoc();

// Update User
if (isset($_POST['update'])) {

    $user_id   = $_POST['user_id'];
    $full_name = $_POST['full_name'];
    $role      = $_POST['role'];
    $status    = $_POST['status'];

    $sql = "UPDATE users
            SET user_id='$user_id',
                full_name='$full_name',
                role='$role',
                status='$status'
            WHERE id=$id";

    if ($conn->query($sql)) {

        echo "<script>
        alert('User Updated Successfully');
        window.location='admin_dashboard.php';
        </script>";

    } else {

        echo "<script>
        alert('Failed to Update User');
        </script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit User</title>

<style>

body{
    font-family:Arial;
    background:#f4f4f4;
}

.container{

    width:500px;

    margin:40px auto;

    background:white;

    padding:30px;

    border-radius:10px;

    box-shadow:0 5px 20px rgba(0,0,0,.2);

}

h2{

    text-align:center;

    margin-bottom:20px;

}

label{

    display:block;

    margin-top:15px;

    font-weight:bold;

}

input,select{

    width:100%;

    padding:10px;

    margin-top:5px;

}

button{

    width:100%;

    padding:12px;

    margin-top:25px;

    background:#2563eb;

    color:white;

    border:none;

    cursor:pointer;

    font-size:18px;

    border-radius:5px;

}

button:hover{

    background:#1d4ed8;

}

.input{
    cursor: not-allowed;
}

.select{
    cursor: pointer;
}
</style>

</head>

<body>

<div class="container">

<h2>Edit User</h2>

<form method="POST">

<label>User ID</label>

<input
type="text"readonly
name="user_id"div class="input"
value="<?php echo $user['user_id']; ?>"
required>

<label>Full Name</label>

<input
type="text" 
name="full_name"
value="<?php echo $user['full_name']; ?>"
required>

<label>Role</label>

<select name="role" class="select">

<option <?php if($user['role']=="Admin") echo "selected"; ?>>Admin</option>

<option <?php if($user['role']=="Manager") echo "selected"; ?>>Manager</option>

<option <?php if($user['role']=="Employee") echo "selected"; ?>>Employee</option>

<option <?php if($user['role']=="Cashier") echo "selected"; ?>>Cashier</option>

</select>

<label>Status</label>

<select name="status" class="select">

<option <?php if($user['status']=="Active") echo "selected"; ?>>Active</option>

<option <?php if($user['status']=="Inactive") echo "selected"; ?>>Inactive</option>

</select>

<button name="update">
Update User
</button>

</form>

</div>

</body>

</html>