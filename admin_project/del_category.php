<?php
    $id = $_GET['id'];
    include('connect.php');

    $query = "DELETE FROM category WHERE `category`.`cat_id` = $id";
    $result = mysqli_query($con,$query);
    if($result>0){
        header('location:category.php');
    }

?>