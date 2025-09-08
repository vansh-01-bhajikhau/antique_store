<?php
include "connect.php";
if (isset($_POST['btnsub'])) {
    $cat_name = $_POST['catname'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $name = "pics/" . $_FILES['image']['name'];


    if (empty($cat_name)) {
        echo "<script>alert('please enter category name.');</script>";
    } else if (empty($tmp_name)) {
        echo "<script>alert('please enter image.');</script>";
    } else {
        $query = "INSERT INTO `category` (`cat_id`, `cat_name`, `cat_image`) VALUES (NULL, '$cat_name', '$name')";
        $result = mysqli_query($con, $query);


        if ($result > 0) {
            move_uploaded_file($tmp_name, $name);
            header("location:category.php");
        } else {
            echo "not Inserted";
        }
    }
}


?>

<?php
include("admin_header.php");
?>


<div class="main-content m-5">
    <form action="" method="post" enctype="multipart/form-data">
        <div class="card text-start">
            <div class="card-header bg-dark text-white">
                Add Category
            </div>
            <div class="card-body">
                <input type="text" name="catname" class="form-control mb-3" placeholder="Enter your category name" />
            </div>

            <div class="wrapper mb-2">
                <div class="container">
                    <h1>Upload a file</h1>
                    <div class="upload-container">
                        <div class="border-container">
                            <div class="icons fa-4x">
                                <i class="fas fa-file-image" data-fa-transform="shrink-3 down-2 left-6 rotate--45"></i>

                            </div>
                            <!--<input type="file" id="file-upload">-->
                            <p>Drag and drop files here, or
                                <input type="file" name="image" class="form-control mb-3" placeholder="Enter your category pic" />
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <button name="btnsub" type="submit" class="btn btn-primary">Submit</button>
        </div>


    </form>

</div>

<?php
include("admin_footer.php");
?>

