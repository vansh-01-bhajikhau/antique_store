<?php
    $id = $_GET['id'];
    include("connect.php");

    $query = "DELETE FROM tbl_order WHERE `tbl_order`.`oid` = $id";
    $result = mysqli_query($con,$query);
    if($result>0){
        header('location:uproduct.php');
    }
?>