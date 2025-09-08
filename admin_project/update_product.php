<?php
include 'connect.php';

// Fetch all categories
$uquery = "SELECT * FROM category";
$uresult = mysqli_query($con, $uquery);
$car = [];
while ($row = mysqli_fetch_assoc($uresult)) {
    $car[] = $row;
}

// Get product by ID
$id = $_GET['id'];
$squery = "SELECT * FROM tbl_product WHERE product_id = $id";
$row = mysqli_fetch_assoc(mysqli_query($con, $squery));

if (isset($_POST['btnsub'])) {
    $pname   = $_POST['pname'];
    $pdese   = $_POST['pdese'];
    $pcat    = $_POST['pcat'];   // ✅ FIX: get category
    $price   = $_POST['price'];
    $psize   = $_POST['psize'];
    $pfinish = $_POST['pfinish'];
    $pcolor  = $_POST['pcolor'];
    $pyc     = $_POST['pyc'];

    $tmp_name = $_FILES['image']['tmp_name'];
    $file_name = $_FILES['image']['name'];

    // ✅ Fix: keep old image if no new one uploaded
    if (!empty($file_name)) {
        $m_file = "pro_pics/" . $file_name;
        move_uploaded_file($tmp_name, $m_file);
    } else {
        $m_file = $row['p_pic'];
    }

    if (empty($pname)) {
        echo "<script>alert('Please enter product name.');</script>";
    } else if (empty($pdese)) {
        echo "<script>alert('Please enter description.');</script>";
    } else if (empty($pcat)) {
        echo "<script>alert('Please select category.');</script>";
    } else if (empty($price)) {
        echo "<script>alert('Please enter price.');</script>";
    } else if (empty($psize)) {
        echo "<script>alert('Please enter size.');</script>";
    } else if (empty($pfinish)) {
        echo "<script>alert('Please enter finishing.');</script>";
    } else if (empty($pcolor)) {
        echo "<script>alert('Please select color.');</script>";
    } else if (empty($pyc)) {
        echo "<script>alert('Please enter year created.');</script>";
    } else {
        $query = "UPDATE `tbl_product` 
                  SET `p_name` = '$pname',
                      `p_pic` = '$m_file',
                      `p_desc` = '$pdese',
                      `p_category` = '$pcat',
                      `p_price` = '$price',
                      `p_size` = '$psize',
                      `p_finishing` = '$pfinish',
                      `p_color` = '$pcolor',
                      `p_year_created` = '$pyc'
                  WHERE `product_id` = $id";

        $result = mysqli_query($con, $query);

        if ($result > 0) {
            header('location:product.php');
            exit();
        } else {
            echo "<script>alert('Not Updated!');</script>";
            echo mysqli_error($con);
        }
    }
}
?>

<?php include 'admin_header.php'; ?>

<div class="main-content m-5">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="card text-start">
            <div class="card-header bg-dark text-white">
                Update Product Details
            </div>

            <!-- Product Name -->
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-tag"></i></span>
                    <input type="text" name="pname" value="<?= $row['p_name']; ?>" class="form-control" placeholder="Enter product name">
                </div>
            </div>

            <!-- Image -->
            <div class="card-body">
                <div class="file-upload">
                    <input type="file" name="image" class="form-control" />
                    <?php if (!empty($row['p_pic'])) { ?>
                        <img src="<?= $row['p_pic']; ?>" alt="Product Image" width="120" class="mt-2">
                    <?php } ?>
                </div>
            </div>

            <!-- Description -->
            <div class="card-body">
                <div class="form-floating">
                    <textarea class="form-control" name="pdese" id="floatingTextarea2" style="height: 100px"><?= $row['p_desc']; ?></textarea>
                </div>
            </div>

            <!-- Category -->
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-list"></i></span>
                    <select class="form-select form-control" name="pcat">
                        <option disabled>Choose product category:</option>
                        <?php foreach ($car as $c) { ?>
                            <option value="<?= $c['cat_name'] ?>" <?= ($row['p_category'] == $c['cat_name']) ? "selected" : ""; ?>>
                                <?= $c['cat_name'] ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <!-- Price -->
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-dollar-sign"></i></span>
                    <input type="text" class="form-control" value="<?= $row['p_price']; ?>" name="price" placeholder="Enter product price">
                </div>
            </div>

            <!-- Size -->
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-ruler-combined"></i></span>
                    <input type="text" class="form-control" value="<?= $row['p_size']; ?>" name="psize" placeholder="Enter product size">
                </div>
            </div>

            <!-- Finishing -->
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-brush"></i></span>
                    <input type="text" class="form-control" name="pfinish" value="<?= $row['p_finishing']; ?>" placeholder="Enter product finishing">
                </div>
            </div>

            <!-- Color -->
            <div class="card-body">
                <select class="form-select form-control" name="pcolor">
                    <option disabled>Choose product color:</option>
                    <option value="Silver" <?= ($row['p_color']=="Silver")?"selected":""; ?>>Silver</option>
                    <option value="Gold" <?= ($row['p_color']=="Gold")?"selected":""; ?>>Gold</option>
                    <option value="Bronze" <?= ($row['p_color']=="Bronze")?"selected":""; ?>>Bronze</option>
                    <option value="None" <?= ($row['p_color']=="None")?"selected":""; ?>>None</option>
                </select>
            </div>

            <!-- Year Created -->
            <div class="card-body">
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                    <input type="text" class="form-control" value="<?= $row['p_year_created']; ?>" name="pyc" placeholder="Enter product year created date.">
                </div>
            </div>

            <button name="btnsub" type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>

<?php include 'admin_footer.php'; ?>
