<?php
session_start();
include 'db.php';

// Allow only Admin
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) != 'admin') {
    header("Location: index.php");
    exit();
}

if(isset($_POST['save'])){

    $category_code = trim($_POST['category_code']);
    $category_name = trim($_POST['category_name']);
    $description   = trim($_POST['description']);
    $status        = trim($_POST['status']);

    // Check duplicate Category Code
    $check = $conn->query("SELECT * FROM categories WHERE category_code='$category_code'");

    if($check->num_rows > 0){

        echo "<script>
        alert('Category Code Already Exists');
        </script>";

    }else{

        $sql = "INSERT INTO categories
        (category_code,category_name,description,status)

        VALUES

        ('$category_code','$category_name','$description','$status')";

        if($conn->query($sql)){

            echo "<script>
            alert('Category Added Successfully');
            window.location='categories.php';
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

<title>Add Category</title>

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

width:550px;

margin:40px auto;

background:white;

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

input,
textarea,
select{

width:100%;

padding:12px;

margin-top:5px;

border:1px solid #ccc;

border-radius:6px;

font-size:15px;

}

textarea{

resize:none;

height:100px;

}

button{

margin-top:25px;

width:100%;

padding:14px;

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

<h2>Add Category</h2>

<form method="POST">

<label>Category Code</label>

<input
type="text"
name="category_code"
placeholder="CAT001"
required>

<label>Category Name</label>

<input
type="text"
name="category_name"
placeholder="Groceries"
required>

<label>Description</label>

<textarea
name="description"
placeholder="Enter category description"></textarea>

<label>Status</label>

<select name="status">

<option>Active</option>

<option>Inactive</option>

</select>

<button
type="submit"
name="save">

Save Category

</button>

</form>

<a href="categories.php" class="back">← Back to Categories</a>

</div>

</body>
</html>