<?php
include 'uheader.php';
include 'connect.php';
$query = "SELECT * FROM tbl_product";
$result = mysqli_query($con, $query);
$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
?>

<div class="container">
    <div class="row">
        <div class="col-3">

            <?php
            foreach ($arr as $a) { ?>
                <div class="card">
                    <img class="card-img-top" src="<?= $a['p_pic'] ?>" height="100px" alt="Title" />
                    <div class="card-body">
                        <h4 class="card-title"><?= $a['p_name'] ?></h4>
                        <h4 class="card-title"><?= $a['p_category'] ?></h4>
                        <p class="card-text"><?= $a['p_price'] ?></p>
                        <a href="details.php">More..</a>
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