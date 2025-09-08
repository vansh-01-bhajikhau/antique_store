<?php
include 'uheader.php';
?>

<div class="container">
    <div class="row g-4 my-5">
        <?php
        include("connect.php");
        $p = "../admin_project/";
        $category = $_GET['category'];


        // if ($category != '') {
        //     // Show products only from that category
        //     $query = "SELECT * FROM `tbl_product` WHERE `p_category` = '" . $_GET['category'] . "'";
        // } else {
        //     // Show all products if category not selected
        //     $query = "SELECT * FROM `tbl_product`";
        // }

         $query = "SELECT * FROM `tbl_product` WHERE `p_category` = '" . $_GET['category'] . "'";
        $result = mysqli_query($con, $query);
        $i = 0;
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <div class="col-md-3">
                    <div class="vintage-card shadow-sm">
                        <img src="<?= $p . $row['p_pic']; ?>" alt="<?= $row['p_name']; ?>" class="vintage-img">
                        <div class="vintage-body text-center">
                            <h5 class="vintage-title"><?= $row['p_name']; ?></h5>
                            <p class="vintage-price">₹<?= $row['p_price']; ?></p>
                            <button class="btn-vintage add-to-cart"
                                data-name="<?= $row['p_name']; ?>"
                                data-price="<?= $row['p_price']; ?>">
                                <a href="add_to_cart.php?id=<?= $row['product_id']; ?>" class="text-white text-decoration-none">🛒 Add to Cart</a>
                                
                            </button>
                            <button class="btn-more">
                                <a href="details.php?id=<?= $row['product_id'] ?>">
                                    More Details
                                </a>
                            </button>
                        </div>
                    </div>
                </div>
        <?php }
        } else {
            echo "<p class='text-center'>No products found in this category.</p>";
        }
        ?>
    </div>
</div>


<?php
include 'ufooter.php';
?>