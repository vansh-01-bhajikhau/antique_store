<?php
include 'uheader.php';
include 'connect.php';

$query = "SELECT * FROM category";
$result = mysqli_query($con, $query);
$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>


<div class="scrolling-ad">
    <div class="scrolling-content">
        🕰️ Antique Treasures Await! • Exclusive Vintage Watches • Rare Collectibles • Visit Our Antique Store
        Today! 🕰️
    </div>
</div>


<div class="container mt-4">
    <div class="row g-4">
        <?php
        $p = "../admin_project/";
        foreach ($arr as $a) { 
            $category = $a['cat_name'];
            ?>
            <div class="col-md-4">
                <div class="product-card">
                    <img src="<?= $p . $a['cat_image'] ?>" alt="<?= $a['cat_name'] ?>" class="img-fluid">
                    <div class="product-overlay">
                        <h5><?= $a['cat_name'] ?></h5>
                         
                        <a href="diff_cat.php?category=<?=$category ?>" class="btn btn-gold">View Items</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

<?php
include 'ufooter.php';
?>