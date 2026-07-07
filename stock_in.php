<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$products = $conn->query("SELECT id,product_name FROM products ORDER BY product_name");
$suppliers = $conn->query("SELECT id,supplier_name FROM suppliers ORDER BY supplier_name");

if(isset($_POST['save'])){

    $product_id = $_POST['product_id'];
    $supplier_id = $_POST['supplier_id'];
    $quantity = intval($_POST['quantity']);
    $purchase_price = $_POST['purchase_price'];
    $remarks = $_POST['remarks'];

    if($quantity <= 0){

        echo "<script>alert('Quantity must be greater than zero');</script>";

    }else{

        // Update Product Stock
        $conn->query("UPDATE products
                      SET stock = stock + $quantity
                      WHERE id='$product_id'");

        // Insert Inventory History
        $sql="INSERT INTO inventory
        (product_id,supplier_id,transaction_type,quantity,purchase_price,remarks)

        VALUES

        ('$product_id',
         '$supplier_id',
         'Stock In',
         '$quantity',
         '$purchase_price',
         '$remarks')";

        if($conn->query($sql)){

            echo "<script>
            alert('Stock Added Successfully');
            window.location='inventory.php';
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

<title>Stock In</title>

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

font-weight:bold;

}

select,
input,
textarea{

width:100%;

padding:12px;

margin-top:5px;

border:1px solid #ccc;

border-radius:6px;

}

textarea{

height:90px;

resize:none;

}

button{

width:100%;

padding:15px;

margin-top:25px;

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

<h2>📦 Stock In</h2>

<form method="POST">

<label>Supplier</label>

<select name="supplier_id" required>

<option value="">Select Supplier</option>

<?php while($row=$suppliers->fetch_assoc()){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['supplier_name']; ?>
</option>

<?php } ?>

</select>

<label>Product</label>

<select name="product_id" required>

<option value="">Select Product</option>

<?php while($row=$products->fetch_assoc()){ ?>

<option value="<?php echo $row['id']; ?>">
<?php echo $row['product_name']; ?>
</option>

<?php } ?>

</select>

<label>Quantity</label>

<input
type="number"
name="quantity"
required>

<label>Purchase Price</label>

<input
type="number"
step="0.01"
name="purchase_price"
required>

<label>Remarks</label>

<textarea
name="remarks"></textarea>

<button
type="submit"
name="save">

Save Stock

</button>

</form>

<a href="inventory.php" class="back">
← Back to Inventory
</a>

</div>

</body>

</html>