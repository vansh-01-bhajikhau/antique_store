<?php
include 'connect.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    die("Invalid Product ID");
}

$query = "SELECT * FROM tbl_product WHERE product_id = $id";
$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    die("Product not found!");
}

$product = mysqli_fetch_assoc($result);

$pid   = $product['product_id'];
$pname = mysqli_real_escape_string($con, $product['p_name']);
$pic   = mysqli_real_escape_string($con, $product['p_pic']);
$p_price = floatval(str_replace(",", "", $product['p_price']));

$ins_qry = "INSERT INTO tbl_order(pid, pname, pic, status, qty, price) 
            VALUES ('$pid', '$pname', '$pic', '0', '1', '$p_price')";

if (mysqli_query($con, $ins_qry)) {
    header("Location: cart.php");
    exit;
} else {
    die("Insert Error: " . mysqli_error($con));
}
?>
