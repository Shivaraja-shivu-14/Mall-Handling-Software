<?php
session_start();
include 'db.php';

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

$products = $conn->query("SELECT id,product_name,stock FROM products ORDER BY product_name");

if(isset($_POST['save'])){

    $product_id = $_POST['product_id'];
    $quantity = intval($_POST['quantity']);
    $reason = trim($_POST['reason']);
    $remarks = trim($_POST['remarks']);

    // Get Current Stock
    $result = $conn->query("SELECT stock FROM products WHERE id='$product_id'");
    $product = $result->fetch_assoc();

    $currentStock = $product['stock'];

    if($quantity <= 0){

        echo "<script>alert('Quantity must be greater than zero');</script>";

    }
    elseif($quantity > $currentStock){

        echo "<script>alert('Insufficient Stock Available');</script>";

    }
    else{

        // Reduce Stock
        $conn->query("UPDATE products
                      SET stock = stock - $quantity
                      WHERE id='$product_id'");

        // Save History
        $sql = "INSERT INTO inventory
        (product_id,supplier_id,transaction_type,quantity,purchase_price,remarks)

        VALUES

        ('$product_id',
         NULL,
         'Stock Out',
         '$quantity',
         '0',
         '$reason - $remarks')";

        if($conn->query($sql)){

            echo "<script>
            alert('Stock Removed Successfully');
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

<title>Stock Out</title>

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

color:#dc2626;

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

background:#dc2626;

color:white;

border:none;

font-size:18px;

border-radius:8px;

cursor:pointer;

}

button:hover{

background:#b91c1c;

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

<h2>📤 Stock Out</h2>

<form method="POST">

<label>Product</label>

<select name="product_id" required>

<option value="">Select Product</option>

<?php while($row = $products->fetch_assoc()){ ?>

<option value="<?php echo $row['id']; ?>">

<?php
echo $row['product_name']." (Available : ".$row['stock'].")";
?>

</option>

<?php } ?>

</select>

<label>Quantity</label>

<input
type="number"
name="quantity"
required>

<label>Reason</label>

<input
type="text"
name="reason"
placeholder="Damaged / Expired / Returned"
required>

<label>Remarks</label>

<textarea
name="remarks"></textarea>

<button
type="submit"
name="save">

Remove Stock

</button>

</form>

<a href="inventory.php" class="back">
← Back to Inventory
</a>

</div>

</body>
</html>