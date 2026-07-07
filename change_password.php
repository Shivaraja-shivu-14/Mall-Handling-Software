<?php
session_start();
include 'db.php';

// Check Login
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if(isset($_POST['change'])){

    $current_password = trim($_POST['current_password']);
    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Get current password
    $result = $conn->query("SELECT password FROM users WHERE id='$user_id'");

    if($result->num_rows == 1){

        $row = $result->fetch_assoc();

        if($current_password != $row['password']){

            echo "<script>alert('Current Password is Incorrect');</script>";

        }
        elseif($new_password != $confirm_password){

            echo "<script>alert('New Password and Confirm Password do not match');</script>";

        }
        else{

            $sql = "UPDATE users
                    SET password='$new_password'
                    WHERE id='$user_id'";

            if($conn->query($sql)){

                echo "<script>
                alert('Password Changed Successfully');
                window.location='settings.php';
                </script>";

            }else{

                echo "<script>alert('Password Update Failed');</script>";

            }

        }

    }

}
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Change Password</title>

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

width:450px;
margin:50px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 10px 20px rgba(0,0,0,.15);

}

h2{

text-align:center;
margin-bottom:20px;
color:#2563eb;

}

label{

display:block;
margin-top:15px;
font-weight:bold;

}

input{

width:100%;
padding:12px;
margin-top:5px;
border:1px solid #ccc;
border-radius:6px;

}

button{

width:100%;
padding:15px;
margin-top:25px;
background:#2563eb;
color:white;
border:none;
border-radius:6px;
font-size:17px;
cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

.back{

display:block;
text-align:center;
margin-top:20px;
text-decoration:none;
color:#2563eb;

}

</style>

</head>

<body>

<div class="container">

<h2>🔒 Change Password</h2>

<form method="POST">

<label>Current Password</label>

<input
type="password"
name="current_password"
required>

<label>New Password</label>

<input
type="password"
name="new_password"
required>

<label>Confirm Password</label>

<input
type="password"
name="confirm_password"
required>

<button
type="submit"
name="change">

Change Password

</button>

</form>

<a href="settings.php" class="back">
← Back to Settings
</a>

</div>

</body>

</html>