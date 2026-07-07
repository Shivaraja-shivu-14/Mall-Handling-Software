<?php
session_start();
include 'db.php';

// Allow only Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

// Check Product ID
if (!isset($_GET['id'])) {
    die("Invalid Product ID");
}

$id = $_GET['id'];

// Fetch Product
$result = $conn->query("SELECT * FROM products WHERE id='$id'");

if ($result->num_rows == 0) {
    die("Product Not Found");
}

$product = $result->fetch_assoc();

// Update Product
if (isset($_POST['update'])) {

    $product_code   = trim($_POST['product_code']);
    $product_name   = trim($_POST['product_name']);
    $category       = trim($_POST['category']);
    $brand          = trim($_POST['brand']);
    $purchase_price = trim($_POST['purchase_price']);
    $selling_price  = trim($_POST['selling_price']);
    $stock          = trim($_POST['stock']);
    $unit           = trim($_POST['unit']);
    $status         = trim($_POST['status']);

    $sql = "UPDATE products SET

            product_code='$product_code',
            product_name='$product_name',
            category='$category',
            brand='$brand',
            purchase_price='$purchase_price',
            selling_price='$selling_price',
            stock='$stock',
            unit='$unit',
            status='$status'

            WHERE id='$id'";

    if ($conn->query($sql)) {

        echo "<script>
        alert('Product Updated Successfully');
        window.location='product.php';
        </script>";

        exit();

    } else {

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

<title>Edit Product</title>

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

width:650px;

margin:40px auto;

background:#fff;

padding:30px;

border-radius:12px;

box-shadow:0 10px 25px rgba(0,0,0,.2);

}

h2{

text-align:center;

margin-bottom:20px;

color:#2563eb;

}

label{

display:block;

margin-top:15px;

font-weight:600;

}

input,
select{

width:100%;

padding:12px;

margin-top:5px;

border:1px solid #ccc;

border-radius:6px;

font-size:15px;

}

button{

margin-top:25px;

width:100%;

padding:14px;

background:#2563eb;

color:#fff;

border:none;

border-radius:6px;

font-size:18px;

cursor:pointer;

}

button:hover{

background:#1d4ed8;

}

.back{

display:inline-block;

margin-top:15px;

text-decoration:none;

color:#2563eb;

}

</style>

</head>

<body>

<div class="container">

<h2>Edit Product</h2>

<form method="POST">

<label>Product Code</label>

<input
type="text"
name="product_code"
value="<?php echo $product['product_code']; ?>"
required>

<label>Product Name</label>

<input
type="text"
name="product_name"
value="<?php echo $product['product_name']; ?>"
required>

<label>Category</label>

<input
type="text"
name="category"
value="<?php echo $product['category']; ?>"
required>

<label>Brand</label>

<input
type="text"
name="brand"
value="<?php echo $product['brand']; ?>">

<label>Purchase Price</label>

<input
type="number"
step="0.01"
name="purchase_price"
value="<?php echo $product['purchase_price']; ?>"
required>

<label>Selling Price</label>

<input
type="number"
step="0.01"
name="selling_price"
value="<?php echo $product['selling_price']; ?>"
required>

<label>Stock</label>

<input
type="number"
name="stock"
value="<?php echo $product['stock']; ?>"
required>

<label>Unit</label>

<select name="unit">

<option <?php if($product['unit']=="Piece") echo "selected"; ?>>Piece</option>
<option <?php if($product['unit']=="Kg") echo "selected"; ?>>Kg</option>
<option <?php if($product['unit']=="Litre") echo "selected"; ?>>Litre</option>
<option <?php if($product['unit']=="Pack") echo "selected"; ?>>Pack</option>
<option <?php if($product['unit']=="Box") echo "selected"; ?>>Box</option>

</select>

<label>Status</label>

<select name="status">

<option <?php if($product['status']=="Available") echo "selected"; ?>>Available</option>
<option <?php if($product['status']=="Out of Stock") echo "selected"; ?>>Out of Stock</option>

</select>

<button
type="submit"
name="update">

Update Product

</button>

</form>

<a class="back" href="product.php">← Back to Product List</a>

</div>

</body>
</html>