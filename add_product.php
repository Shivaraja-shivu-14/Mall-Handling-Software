<?php

session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

if(isset($_POST['save'])){

    $product_code = trim($_POST['product_code']);
    $product_name = trim($_POST['product_name']);
    $category     = trim($_POST['category']);
    $brand         = trim($_POST['brand']);
    $purchase      = trim($_POST['purchase_price']);
    $selling       = trim($_POST['selling_price']);
    $stock         = trim($_POST['stock']);
    $unit          = trim($_POST['unit']);
    $status        = trim($_POST['status']);

    // Check duplicate Product Code
    $check = $conn->query("SELECT * FROM products WHERE product_code='$product_code'");

    if($check->num_rows > 0){

        echo "<script>
        alert('Product Code Already Exists');
        </script>";

    }else{

        $sql = "INSERT INTO products
        (product_code,product_name,category,brand,purchase_price,selling_price,stock,unit,status)

        VALUES

        ('$product_code','$product_name','$category','$brand','$purchase','$selling','$stock','$unit','$status')";

        if($conn->query($sql)){

            echo "<script>
            alert('Product Added Successfully');
            window.location='product.php';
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

<title>Add Product</title>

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

margin:30px auto;

background:white;

padding:30px;

border-radius:10px;

box-shadow:0 10px 25px rgba(0,0,0,.2);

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

padding:15px;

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

<h2>Add Product</h2>

<form method="POST">

<label>Product Code</label>

<input
type="text"
name="product_code"
placeholder="P001"
required>

<label>Product Name</label>

<input
type="text"
name="product_name"
required>

<label>Category</label>

<input
type="text"
name="category"
required>

<label>Brand</label>

<input
type="text"
name="brand">

<label>Purchase Price</label>

<input
type="number"
step="0.01"
name="purchase_price"
required>

<label>Selling Price</label>

<input
type="number"
step="0.01"
name="selling_price"
required>

<label>Stock</label>

<input
type="number"
name="stock"
required>

<label>Unit</label>

<select name="unit">

<option>Piece</option>
<option>Kg</option>
<option>Litre</option>
<option>Pack</option>
<option>Box</option>

</select>

<label>Status</label>

<select name="status">

<option>Available</option>
<option>Out of Stock</option>

</select>

<button
type="submit"
name="save">

Save Product

</button>

</form>

</div>

</body>

</html>