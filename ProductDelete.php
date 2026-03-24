<?php
require('connect.php');

if(isset($_POST['id'])){
    $id = $_POST['id'];

    $sql = "DELETE FROM sme_group_product WHERE sme_group_product_id = '$id'";

    if($conn->query($sql) === TRUE){
        echo "success";
    } else {
        echo "error";
    }
}
?>