<?php
include 'uheader.php';
// include 'connect.php';

// $query = "SELECT * FROM tbl_product";
// $result = mysqli_query($con, $query);
// $rowrr = [];
// while ($row = mysqli_fetch_assoc($result)) {
//     $rowrr[] = $row;
// }
?>


<div class="scrolling-ad">
    <div class="scrolling-content">
        🕰️ Antique Treasures Await! • Exclusive Vintage Watches • Rare Collectibles • Visit Our Antique Store
        Today! 🕰️
    </div>
</div>

<div class="container">
    <div class="row g-4 my-5">
        <?php
        include("connect.php");
        $p = "../admin_project/";
        $query = "SELECT * FROM `tbl_product`";
        $result = mysqli_query($con, $query);
        while ($row = mysqli_fetch_assoc($result)) { ?>

            <div class="col-md-3">
                <div class="vintage-card shadow-sm">
                    <img src="<?= $p . $row['p_pic']; ?>" alt="<?= $row['p_name']; ?>" class="vintage-img" alt="<?= $row['p_name']; ?>">
                    <div class="vintage-body text-center">
                        <h5 class="vintage-title"><?= $row['p_name']; ?></h5>
                        <p class="vintage-price">₹<?= $row['p_price']; ?></p>
                        <button class="btn-vintage add-to-cart" data-name="<?= $row['p_name']; ?>" data-price="<?= $row['p_price']; ?>">
                            <a href="add_to_cart.php?id=<?= $row['product_id']; ?>" class="text-white text-decoration-none">🛒 Add to Cart</a>
                        </button>
                        <button class="btn-more">
                            <a href="details.php?id=<?= $row['product_id']; ?>">
                            More Details.
                        </a>
                        </button>
                    </div>
                </div>
            </div>

        <?php
        }
        ?>
    </div>
</div>


<?php
include 'ufooter.php';
?>