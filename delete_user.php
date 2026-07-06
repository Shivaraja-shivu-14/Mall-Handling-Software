<?php

include 'db.php';

$id = $_GET['id'];

$sql = "DELETE FROM users WHERE user_id='$id'";

if($conn->query($sql)){
    echo "Deleted Successfully";
}else{
    echo "Delete Failed";
}

?>