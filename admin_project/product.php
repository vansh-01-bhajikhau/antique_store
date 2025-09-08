<?php
    include("admin_header.php");
?>


<div class="main-content m-5">

    <div class="btnb text-start mb-0">
    <a href="add_product.php" class="btn btn-primary mt-5">Add Product</a>
    <a href="" class="btn btn-danger mt-5">Back</a>
    </div>
    <hr>
    <div class="table_responsive">
        <table class="table table-striped">
            <thead>
            <tr>
                <th>Serial Number</th>
                <th>Product name</th> 
                <th>Image</th> 
                <th>Description</th> 
                <th>Category</th> 
                <th>Price</th> 
                <th>Size</th> 
                <th>Finishing</th> 
                <th>Color</th> 
                <th>Year Created</th>
                <th>Actions</th>
            </tr>
            </thead>

            <tbody>
                
                <?php
                    include('connect.php');
                    $query = "SELECT * FROM `tbl_product`";
                    $result = mysqli_query($con,$query);
                    $i = 0;
                    while($row = mysqli_fetch_assoc($result)){ ?>
                    <tr>
                    <td><?=++$i;?></td>
                    <td><?= $row['p_name']?></td>
                    <td> <img src="<?=$row['p_pic']?>"  style='height:100px; width:100px;'></td>
                    <td><?= $row['p_desc']?></td>
                    <td><?= $row['p_category']?></td>
                    <td><?= $row['p_price']?></td>
                    <td><?= $row['p_size']?></td>
                    <td><?= $row['p_finishing']?></td>
                    <td><?= $row['p_color']?></td>
                    <td><?= $row['p_year_created']?></td>
                    <td>
                        <a href="update_product.php?id=<?= $row['product_id']?>" class="btn btn-dark">Edit</a>
                        <a href="del_product.php?id=<?= $row['product_id']?>" class="btn btn-danger">Delete</a>
                    </td>
                    </tr>
                <?php 
                    }
                ?>
                
            </tbody>
        </table>
    </div>
</div> 


<?php
    include("admin_footer.php");
?>