<?php
include("admin_header.php");
?>


<div class="main-content m-5">

    <div class="btnb text-start mb-0">
        <a href="add_category.php" class="btn btn-primary mt-5">Add category</a>
        <a href="" class="btn btn-danger mt-5">Back</a>
    </div>
    <hr>
    <div class="table_responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Serial Number</th>
                    <th>Category name</th>
                    <th>Category Pics</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include("connect.php");
                    $query = "SELECT * FROM `category`";
                    $result = mysqli_query($con,$query);
                    $i = 0;
                    while($row = mysqli_fetch_assoc($result)){ ?>
                        <tr class=''>
                            <td><?= ++$i; ?></td>
                            <td><?=$row['cat_name']; ?></td>
                            <td><img src="<?= $row['cat_image']?>" style='height: 100px; width:100px;' ></td>
                            <td>
                                <a href="update_category.php?id=<?=$row['cat_id']; ?>" class="btn btn-dark">Edit</a>
                                <a href="del_category.php?id=<?=$row['cat_id']; ?>" class="btn btn-danger">Delete</a>
                            </td>
                        </tr>
                    <?php
                    } ?>
                <tr></tr>
            </tbody>
        </table>
    </div>
</div>




<?php
include("admin_footer.php");
?>