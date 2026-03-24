<?php
require('connect.php');

if(isset($_POST['name'])){
    $name = $_POST['name'];

    $sql = "INSERT INTO sme_group_product (sme_group_product_name)
            VALUES ('$name')";

    if($conn->query($sql) === TRUE){
        echo "success";
    } else {
        echo "error";
    }
}
?>