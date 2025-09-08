<?php
include 'uheader.php';
include 'connect.php';

$query = "SELECT * FROM tbl_order WHERE status=0";
$result = mysqli_query($con, $query);

$arr = [];
while ($row = mysqli_fetch_assoc($result)) {
    $arr[] = $row;
}
$p = "../admin_project/";
?>
<style>
    /* ===== Antique Cart Styles ===== */
    body {
        background: #f8f3eb;
        /* light parchment background */
        font-family: 'Georgia', serif;
    }

    h2,
    h4,
    h5 {
        color: #4b2e2e;
        /* dark brown for headings */
    }

    .cart-item {
        background: #fff8f0;
        /* warm cream background */
        border: 1px solid #d6bfa8;
        /* antique border */
        border-radius: 15px;
        box-shadow: 2px 2px 8px rgba(75, 46, 46, 0.15);
        transition: transform 0.2s ease-in-out;
    }

    .cart-item:hover {
        transform: translateY(-4px);
    }

    .cart-price-box {
        background: #f4e6d4;
        /* parchment beige */
        border: 1px solid #c9a23f;
        /* gold border */
        border-radius: 15px;
        box-shadow: inset 0 0 10px rgba(201, 162, 63, 0.2);
    }

    .btn-outline-danger {
        border-color: #8b3a3a;
        color: #8b3a3a;
    }

    .btn-outline-danger:hover {
        background: #8b3a3a;
        color: #fff;
    }

    .btn-success {
        background: #4b6b3c;
        border: none;
    }

    .btn-success:hover {
        background: #3c5a30;
    }

    .btn-primary {
        background: #c9a23f;
        border: none;
        color: #fff;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .btn-primary:hover {
        background: #a8832f;
    }

    .empty-cart {
        opacity: 0.8;
        font-style: italic;
        color: #6e4d3c;
    }
</style>

<div class="container my-5">
    <div class="scrolling-ad mt-5">

    </div>
    <h2 class="mb-4 fw-bold mt-5">🛍 My Shopping Cart</h2>

    <?php if (count($arr) > 0) { ?>
        <div class="row">
            <div class="col-lg-8">
                <?php foreach ($arr as $a) { ?>
                    <div class="d-flex align-items-center mb-4 p-3 bg-white shadow-sm rounded-4">
                        <!-- Product Image -->
                        <img src="<?= $p . $a['pic'] ?>" class="rounded-3" style="width: 120px; height: 120px; object-fit: cover;" alt="">

                        <!-- Product Info -->
                        <div class="ms-4 flex-grow-1">
                            <h5 class="fw-bold mb-1"><?= $a['pname'] ?></h5>
                            <p class="mb-1">Price: <span class="fw-bold text-dark">₹<?= $a['price'] ?></span></p>
                            <p class="mb-1">Quantity: <span class="fw-bold"><?= $a['qty'] ?></span></p>

                            <!-- Buttons -->
                            <div class="mt-2">
                                <a href="del_cart.php?id=<?= $a['oid'] ?>" class="btn btn-sm btn-outline-danger rounded-pill me-2">
                                    <i class="bi bi-trash"></i> Remove
                                </a>
                                <a href="done.php?id=<?= $a['oid'] ?>" class="btn btn-sm btn-success rounded-pill">
                                    <i class="bi bi-check-circle"></i> Confirm
                                </a>
                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>

            <!-- Price Summary -->
            <div class="col-lg-4">
                <div class="p-4 bg-light shadow-sm rounded-4">
                    <h5 class="fw-bold mb-3">Price Details</h5>
                    <?php
                    $total = 0;
                    foreach ($arr as $a) {
                        $total += $a['price'] * $a['qty'];
                    }
                    ?>
                    <p class="d-flex justify-content-between">
                        <span>Subtotal</span>
                        <span>₹<?= $total ?></span>
                    </p>
                    <p class="d-flex justify-content-between">
                        <span>Delivery</span>
                        <span class="text-success">FREE</span>
                    </p>
                    <hr>
                    <h5 class="d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span>₹<?= $total ?></span>
                    </h5>
                    <a href="done.php" class="btn btn-lg btn-primary w-100 mt-3 rounded-pill">
                        Confirm All Orders
                    </a>
                </div>
            </div>
        </div>
    <?php } else { ?>
        <div class="text-center my-5">
            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Empty Cart" width="120">
            <h4 class="text-muted mt-3">Your cart is empty:( </h4>
            <a href="uhome.php" class="btn btn-outline-primary mt-3 rounded-pill">Continue Shopping</a>
        </div>
    <?php } ?>
</div>

<?php include 'ufooter.php'; ?>