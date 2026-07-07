<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

if (isset($_POST['save'])) {

    $user_id   = trim($_POST['user_id']);
    $full_name = trim($_POST['full_name']);
    $role      = trim($_POST['role']);
    $password  = trim($_POST['password']);
    $status    = trim($_POST['status']);

    // Check duplicate User ID
    $check = $conn->query("SELECT * FROM users WHERE user_id='$user_id'");

    if ($check->num_rows > 0) {

        echo "<script>
        alert('User ID already exists!');
        </script>";

    } else {

        $sql = "INSERT INTO users(user_id,full_name,password,role,status)
                VALUES('$user_id','$full_name','$password','$role','$status')";

        if ($conn->query($sql)) {

            echo "<script>
            alert('User Added Successfully');
            window.location='user.php';
            </script>";

        } else {

            echo "<script>
            alert('Error : ".$conn->error."');
            window.location='user.php';
            </script>";

        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Add User</title>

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

padding:12px;

margin-top:5px;

border:1px solid #ccc;

border-radius:6px;

}

button{

margin-top:25px;

width:100%;

padding:14px;

background:#2563eb;

color:white;

border:none;

font-size:18px;

cursor:pointer;

border-radius:8px;

}

button:hover{

background:#1d4ed8;

}

</style>

</head>

<body>

<div class="container">

<h2>Add New User</h2>

<form method="POST">

<label>User ID</label>

<input
type="text"
name="user_id"
placeholder="Example : E005"
required>

<label>Full Name</label>

<input
type="text"
name="full_name"
required>

<label>Role</label>

<select name="role">

<option>Admin</option>

<option>Manager</option>

<option>Employee</option>

<option>Cashier</option>

</select>

<label>Password</label>

<input
type="password"
name="password"
required>

<label>Status</label>

<select name="status">

<option>Active</option>

<option>Inactive</option>

</select>

<button
type="submit"
name="save">

Save User

</button>

</form>

</div>

</body>
</html>