<?php
include 'connect.php';
$query = "SELECT * FROM category";
$result = mysqli_query($con, $query);
$car = [];
while ($row = mysqli_fetch_assoc($result)) {
    $car[] = $row;
}
?>


<?php
include("admin_header.php");
?>

<div class="main-content m-5">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="card text-start">
            <div class="card-header bg-dark text-white">
                Add product details
            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-tag"></i></span>
                    <input type="text" name="pname" class="form-control" placeholder="Enter product name" aria-label="Productname" aria-describedby="basic-addon1">
                </div>

            </div>
            <div class="card-body">
                <script type="text/javascript" src="//code.jquery.com/jquery-1.10.2.min.js"></script>

                <div class="file-upload">
                    <input type="file" name="image" class="form-control" placeholder="Enter your product's image." />
                </div>
            </div>
            <div class="card-body">
                <div class="form-floating">
                    <textarea class="form-control" placeholder="Enter product's description here." name="pdese" id="floatingTextarea2" style="height: 100px"></textarea>
                </div>
            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-list"></i></span>
                    <select class="form-select form-control" name="pcat" aria-label="Default select example">
                        <option selected>Choose product category:</option>
                        <?php foreach ($car as $c) { ?>
                            <option value="<?= $c['cat_name'] ?>"> <?= $c['cat_name']; ?></option>
                        <?php } ?>
                    </select>
                </div>

            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-dollar-sign"></i></span>
                    <input type="text" class="form-control" name="price" placeholder="Enter product price" aria-label="Productprice" aria-describedby="basic-addon1">
                </div>

            </div>
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-ruler-combined"></i></span>
                    <input type="text" class="form-control" name="psize" placeholder="Enter product size" aria-label="Productsize" aria-describedby="basic-addon1">
                </div>

            </div>

            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-brush"></i></span>
                    <input type="text" class="form-control" name="pfinish" placeholder="Enter product finishing" aria-label="Productsize" aria-describedby="basic-addon1">
                </div>

            </div>

            <div class="card-body">
                <select class="form-select form-control" name="pcolor" aria-label="Default select example">
                    <option selected>Choose product color:</option>
                    <option value="Silver">Silver</option>
                    <option value="Gold">Gold</option>
                    <option value="Bronze">Bronze</option>
                    <option value="None">None</option>
                </select>
            </div>

            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="fas fa-calendar-alt"></i></span>
                    <input type="text" class="form-control" name="pyc" placeholder="Enter product year created date." aria-label="Product_year_created" aria-describedby="basic-addon1">
                </div>
            </div>


            <button name="btnsub" type="submit" class="btn btn-primary">Submit</button>
        </div>


    </form>

</div>


<?php
include("admin_footer.php");
?>


<?php
include "connect.php";
if (isset($_POST['btnsub'])) {
    $pname = $_POST['pname'];
    $pdese = $_POST['pdese'];
    $pcat = $_POST['pcat'];
    $price = $_POST['price'];
    $psize = $_POST['psize'];
    $pfinish = $_POST['pfinish'];
    $pcolor = $_POST['pcolor'];
    $pyc = $_POST['pyc'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $m_file = "pro_pics/" . $_FILES['image']['name'];


    if (empty($pname)) {
        echo "<script>alert('Please enter product name.');</script>";
    }

    if (empty($tmp_name)) {
        echo "<script>alert('Please enter product image.');</script>";
    }

    if (empty($pdese)) {
        echo "<script>alert('Please enter product description.');</script>";
    }

    if (empty($pcat)) {
        echo "<script>alert('Please enter product category.');</script>";
    }

    if (empty($price)) {
        echo "<script>alert('Please enter price.');</script>";
    }

    if (empty($psize)) {
        echo "<script>alert('Please enter product size.');</script>";
    }

    if (empty($pfinish)) {
        echo "<script>alert('Please enter finishing.');</script>";
    }

    if (empty($pcolor)) {
        echo "<script>alert('Please enter color.');</script>";
    }

    if (empty($pyc)) {
        echo "<script>alert(\"Please enter product's year date.\");</script>";
    }



    $query = "INSERT INTO `tbl_product` (`product_id`, `p_name`, `p_pic`, `p_desc`, `p_category`, `p_price`, `p_size`, `p_finishing`, `p_color`, `p_year_created`) 
VALUES (NULL, '$pname', '$m_file', '$pdese', '$pcat', '$price', '$psize', '$pfinish', '$pcolor', '$pyc')";
    $result = mysqli_query($con, $query);


    if ($result > 0) {
        move_uploaded_file($tmp_name, $m_file);
        echo "<script>alert('Success');</script>";
    } else {
        echo "<script>alert('Not Inserted!');</script>";
        echo mysqli_error($con);
    }
}

?>