<?php
include "connect.php";
$id = $_GET['id'];

// Fetch category by ID
$squery = "SELECT * FROM `category` WHERE cat_id = $id";
$row = mysqli_fetch_assoc(mysqli_query($con, $squery));

if (isset($_POST['btnsub'])) {
    $cat_name = $_POST['catname'];

    $file_name = $_FILES['image']['name'];
    $tmp_name  = $_FILES['image']['tmp_name'];

    // ✅ Keep old image if no new one uploaded
    if (!empty($file_name)) {
        $name = "pics/" . $file_name;
        move_uploaded_file($tmp_name, $name);
    } else {
        // $name = $row['cat_image'];
    }

    // ✅ Validation
    if (empty($cat_name)) {
        echo "<script>alert('Please enter category name.');</script>";
    } else {
        $query = "UPDATE `category` 
                  SET `cat_name` = '$cat_name', 
                      `cat_image` = '$name' 
                  WHERE `cat_id` = $id";

        $result = mysqli_query($con, $query);

        if ($result > 0) {
            header("Location: category.php");
            exit();
        } else {
            echo "<script>alert('Not updated.');</script>";
            echo mysqli_error($con);
        }
    }
}
?>

<?php include("admin_header.php"); ?>

<div class="main-content m-5">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="card text-start">
            <div class="card-header bg-dark text-white">
                Update Category
            </div>

            <!-- Category Name -->
            <div class="card-body">
                <input type="text" 
                       name="catname" 
                       value="<?= $row['cat_name']; ?>" 
                       class="form-control mb-3" 
                       placeholder="Enter your category name" />
            </div>

            <!-- Category Image Upload -->
            <div class="card-body">
                <label class="form-label">Category Image</label>
                <input type="file" name="image" class="form-control mb-3" />

                <!-- ✅ Show existing image -->
                <?php if (!empty($row['cat_image'])) { ?>
                    <img src="<?= $row['cat_image']; ?>" alt="Category Image" width="120" class="mt-2">
                <?php } ?>
            </div>

            <div class="card-body">
                <button name="btnsub" type="submit" class="btn btn-primary">Update</button>
            </div>
        </div>
    </form>
</div>

<?php include("admin_footer.php"); ?>
