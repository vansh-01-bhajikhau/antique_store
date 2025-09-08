<?php
include 'uheader.php';
include 'connect.php';


if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $query = "SELECT * FROM tbl_product WHERE product_id = $id";
    $result = mysqli_query($con, $query);
    $product = mysqli_fetch_assoc($result);
} else {
    echo "<div class='container my-5'><h3>Product not found.</h3></div>";
    include 'ufooter.php';
    exit;
}
?>

<div class="container my-5">
    <div class="row g-4 align-items-center vintage-detail">
        <!-- Product Image -->
        <div class="col-md-6">
            <div class="vintage-detail-img">
                <img src="../admin_project/<?= $product['p_pic']; ?>" 
                     alt="<?= $product['p_name']; ?>" 
                     class="img-fluid rounded shadow">
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-md-6">
            <h2 class="vintage-title"><?= $product['p_name']; ?></h2>
            <p class="vintage-price">₹<?= $product['p_price']; ?></p>

            <ul class="list-unstyled vintage-specs">
                <li><strong>Description:</strong> <?= $product['p_desc']; ?></li>
                <li><strong>Category:</strong> <?= $product['p_category']; ?></li>
                <li><strong>Finishing:</strong> <?= $product['p_finishing']; ?></li>
                <li><strong>Color:</strong> <?= $product['p_color']; ?></li>
                <li><strong>Size:</strong> <?= $product['p_size']; ?></li>
                <li><strong>Year Created:</strong> <?= $product['p_year_created']; ?></li>
            </ul>

            <button class="btn-vintage add-to-cart" 
                    data-name="<?= $product['p_name']; ?>" 
                    data-price="<?= $product['p_price']; ?>">
                🛒 Add to Cart
            </button>
        </div>
    </div>
</div>

<?php include 'ufooter.php'; ?>
