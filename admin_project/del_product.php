<?php
    $id = $_GET['id'];
    include("connect.php");

    $query = "DELETE FROM tbl_product WHERE `tbl_product`.`product_id` = $id";
    $result = mysqli_query($con,$query);
    if($result>0){
        header('location:product.php');
    }
?>