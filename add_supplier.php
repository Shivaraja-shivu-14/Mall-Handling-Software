<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

if(isset($_POST['save'])){

    $supplier_code = trim($_POST['supplier_code']);
    $supplier_name = trim($_POST['supplier_name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $status = trim($_POST['status']);

    $check = $conn->query("SELECT * FROM suppliers WHERE supplier_code='$supplier_code'");

    if($check->num_rows > 0){

        echo "<script>
        alert('Supplier Code Already Exists');
        </script>";

    }else{

        $sql = "INSERT INTO suppliers
        (supplier_code,supplier_name,contact_person,phone,email,address,status)

        VALUES

        ('$supplier_code','$supplier_name','$contact_person','$phone','$email','$address','$status')";

        if($conn->query($sql)){

            echo "<script>
            alert('Supplier Added Successfully');
            window.location='suppliers.php';
            </script>";

        }else{

            echo "<script>
            alert('".$conn->error."');
            </script>";

        }

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Add Supplier</title>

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

width:600px;

margin:40px auto;

background:#fff;

padding:30px;

border-radius:10px;

box-shadow:0 10px 20px rgba(0,0,0,.2);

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

input,
textarea,
select{

width:100%;

padding:12px;

margin-top:5px;

border:1px solid #ccc;

border-radius:6px;

}

textarea{

height:100px;

resize:none;

}

button{

width:100%;

margin-top:25px;

padding:15px;

background:#2563eb;

color:white;

border:none;

font-size:18px;

border-radius:8px;

cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

.back{

display:inline-block;

margin-top:20px;

text-decoration:none;

color:#2563eb;

}

</style>

</head>

<body>

<div class="container">

<h2>Add Supplier</h2>

<form method="POST">

<label>Supplier Code</label>

<input
type="text"
name="supplier_code"
placeholder="SUP001"
required>

<label>Supplier Name</label>

<input
type="text"
name="supplier_name"
required>

<label>Contact Person</label>

<input
type="text"
name="contact_person">

<label>Phone Number</label>

<input
type="text"
name="phone">

<label>Email</label>

<input
type="email"
name="email">

<label>Address</label>

<textarea
name="address"></textarea>

<label>Status</label>

<select name="status">

<option>Active</option>

<option>Inactive</option>

</select>

<button
type="submit"
name="save">

Save Supplier

</button>

</form>

<a href="suppliers.php" class="back">
← Back to Supplier List
</a>

</div>

</body>
</html>