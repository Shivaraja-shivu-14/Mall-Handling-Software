<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

// Save Settings
if(isset($_POST['save'])){
// Logo Upload

$logo = $row['logo'];

if(isset($_FILES['logo']) && $_FILES['logo']['name']!=""){

    $logo = time()."_".$_FILES['logo']['name'];

    move_uploaded_file(
        $_FILES['logo']['tmp_name'],
        "uploads/logo/".$logo
    );

}
    $mall_name=$_POST['mall_name'];
    $owner_name=$_POST['owner_name'];
    $phone=$_POST['phone'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $gst=$_POST['gst_number'];
    $currency=$_POST['currency_symbol'];

    $invoice_prefix=$_POST['invoice_prefix'];
$next_invoice_no=$_POST['next_invoice_no'];
$low_stock_limit=$_POST['low_stock_limit'];
$gst_percentage=$_POST['gst_percentage'];
$receipt_header=$_POST['receipt_header'];
$receipt_footer=$_POST['receipt_footer'];
    
    
$sql="UPDATE settings SET

mall_name='$mall_name',
owner_name='$owner_name',
phone='$phone',
email='$email',
address='$address',
gst_number='$gst',
currency_symbol='$currency',
logo='$logo',invoice_prefix='$invoice_prefix',
next_invoice_no='$next_invoice_no',
low_stock_limit='$low_stock_limit',
gst_percentage='$gst_percentage',
receipt_header='$receipt_header',
receipt_footer='$receipt_footer'

WHERE id=1";

    if($conn->query($sql)){

        echo "<script>

        alert('Settings Saved Successfully');

        window.location='settings.php';

        </script>";

    }else{

        echo "<script>

        alert('".$conn->error."');

        </script>";

    }

}

$result=$conn->query("SELECT * FROM settings WHERE id=1");
$row=$result->fetch_assoc();
?>

<!DOCTYPE html>
<html>

<head>

<meta charset="UTF-8">

<title>Settings</title>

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

width:700px;

margin:40px auto;

background:white;

padding:30px;

border-radius:10px;

box-shadow:0 10px 20px rgba(0,0,0,.15);

}

h1{

text-align:center;

margin-bottom:25px;

color:#2563eb;

}

label{

display:block;

margin-top:15px;

font-weight:bold;

}

input,
textarea{

width:100%;

padding:12px;

margin-top:5px;

border:1px solid #ccc;

border-radius:6px;

font-size:15px;

}

textarea{

height:100px;

resize:none;

}

button{

margin-top:25px;

width:100%;

padding:15px;

background:#2563eb;

color:white;

border:none;

font-size:18px;

border-radius:6px;

cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

</style>

</head>

<body>

<div class="container">

<h1>⚙ Mall Settings</h1>

<form method="POST" enctype="multipart/form-data">

<label>Mall Name</label>

<input
type="text"
name="mall_name"
value="<?php echo $row['mall_name']; ?>">

<label>Owner Name</label>

<input
type="text"
name="owner_name"
value="<?php echo $row['owner_name']; ?>">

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

<label>GST Number</label>

<input
type="text"
name="gst_number"
value="<?php echo $row['gst_number']; ?>">

<label>Currency Symbol</label>
<hr style="margin:25px 0;">

<h2>Billing Settings</h2>

<label>Invoice Prefix</label>

<input
type="text"
name="invoice_prefix"
value="<?php echo $row['invoice_prefix']; ?>"
placeholder="INV-">

<label>Next Invoice Number</label>

<input
type="number"
name="next_invoice_no"
value="<?php echo $row['next_invoice_no']; ?>">

<label>GST Percentage</label>

<input
type="number"
step="0.01"
name="gst_percentage"
value="<?php echo $row['gst_percentage']; ?>">

<label>Low Stock Alert</label>

<input
type="number"
name="low_stock_limit"
value="<?php echo $row['low_stock_limit']; ?>">

<hr style="margin:25px 0;">

<hr>

<h2>About</h2>

<label>System Version</label>

<input
type="text"

value="<?php echo $row['system_version'];?>"

readonly>

<label>Developed By</label>

<input
type="text"

value="<?php echo $row['developed_by'];?>"

readonly>
<hr>

<h2>Mall Logo</h2>

<?php

if($row['logo']!=""){

?>

<img
src="uploads/logo/<?php echo $row['logo'];?>"
width="120">

<br><br>


<?php } ?>

<input
type="file"
name="logo">
<hr style="margin:25px 0;">

<hr>

<h2>Appearance</h2>

<label>Theme</label>

<select name="theme">

<option
value="Light"

<?php

if($row['theme']=="Light")

echo "selected";

?>

>

Light

</option>

<option

value="Dark"

<?php

if($row['theme']=="Dark")

echo "selected";

?>

>

Dark

</option>

</select>
<h2>Receipt Settings</h2>

<label>Receipt Header</label>

<textarea
name="receipt_header"><?php echo $row['receipt_header']; ?></textarea>

<label>Receipt Footer</label>

<textarea
name="receipt_footer"><?php echo $row['receipt_footer']; ?></textarea>

<input
type="text"
name="currency_symbol"
value="<?php echo $row['currency_symbol']; ?>">

<hr>

<h2>Change Admin Password</h2>

<a
href="change_password.php">
<button
type="button">

Change Password

</button>

</a>
<hr>

<h2>Database</h2>

<a href="backup.php">

<button
type="button">

Backup Database

</button>

</a>

<br><br>

<a href="restore.php">

<button
type="button">

Restore Database

</button>

</a>

<button
type="submit"
name="save">

💾 Save Settings

</button>


</form>

</div>

</body>

</html>