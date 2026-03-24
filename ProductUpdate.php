<?php
require('connect.php');

if(isset($_POST['id']) && isset($_POST['name'])){
    $id = $_POST['id'];
    $name = $_POST['name'];

    $sql = "UPDATE sme_group_product 
            SET sme_group_product_name = '$name'
            WHERE sme_group_product_id = '$id'";

    if($conn->query($sql) === TRUE){
        echo "success";
    } else {
        echo "error";
    }
}
?>