<?php
session_start();
include 'db.php';

// Allow only Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

// Check Supplier ID
if (!isset($_GET['id'])) {
    die("Invalid Supplier ID");
}

$id = intval($_GET['id']);

// Fetch Supplier
$result = $conn->query("SELECT * FROM suppliers WHERE id='$id'");

if ($result->num_rows == 0) {
    die("Supplier Not Found");
}

$row = $result->fetch_assoc();

// Update Supplier
if(isset($_POST['update'])){

    $supplier_code = trim($_POST['supplier_code']);
    $supplier_name = trim($_POST['supplier_name']);
    $contact_person = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $status = trim($_POST['status']);

    $sql = "UPDATE suppliers SET

        supplier_code='$supplier_code',
        supplier_name='$supplier_name',
        contact_person='$contact_person',
        phone='$phone',
        email='$email',
        address='$address',
        status='$status'

        WHERE id='$id'";

    if($conn->query($sql)){

        echo "<script>
        alert('Supplier Updated Successfully');
        window.location='suppliers.php';
        </script>";

    }else{

        echo "<script>
        alert('".$conn->error."');
        </script>";

    }

}
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Edit Supplier</title>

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

<h2>Edit Supplier</h2>

<form method="POST">

<label>Supplier Code</label>

<input
type="text"
name="supplier_code"
value="<?php echo $row['supplier_code']; ?>"
required>

<label>Supplier Name</label>

<input
type="text"
name="supplier_name"
value="<?php echo $row['supplier_name']; ?>"
required>

<label>Contact Person</label>

<input
type="text"
name="contact_person"
value="<?php echo $row['contact_person']; ?>">

<label>Phone Number</label>

<input
type="text"
name="phone"
value="<?php echo $row['phone']; ?>">

<label>Email</label>

<input
type="email"
name="email"
value="<?php echo $row['email']; ?>">

<label>Address</label>

<textarea
name="address"><?php echo $row['address']; ?></textarea>

<label>Status</label>

<select name="status">

<option value="Active" <?php if($row['status']=="Active") echo "selected"; ?>>Active</option>

<option value="Inactive" <?php if($row['status']=="Inactive") echo "selected"; ?>>Inactive</option>

</select>

<button
type="submit"
name="update">

Update Supplier

</button>

</form>

<a href="suppliers.php" class="back">
← Back to Suppliers
</a>

</div>

</body>
</html>