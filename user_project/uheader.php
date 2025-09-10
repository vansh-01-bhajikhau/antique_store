<?php
session_start();
$uname = "Guest";
$loggedin = false;

if (isset($_SESSION['username'])) {
    $uname = $_SESSION['username'];
    $loggedin = $_SESSION['login'];
}

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Antique Treasures</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Roboto:wght@400;500&display=swap"
        rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="card.css">
    <link rel="stylesheet" href="about.css">
    <link rel="stylesheet" href="anti_cart.css">
</head>

<body>

    <!-- Top Promo Bar -->


    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container-fluid rr">
            <a class="navbar-brand" href="#">
                <img src="client_pics/logo/logo_bhai.png" alt="Antique Logo" height="50">
                <span style="color:gold;">VBA</span> <span> <?php
                            if($loggedin){
                                echo "$uname";
                            }else{
                                echo "Collections";
                            }
                        ?></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="uhome.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="ucategory.php">Category</a></li>
                    <li class="nav-item"><a class="nav-link" href="uproduct.php">Shop</a></li>
                    <li class="nav-item"><a class="nav-link" href="About_us.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact_us.php">Contact us</a></li>
                    <li class="nav-item">
                        <?php
                            if($loggedin){
                            
                                echo "<a class='nav-link' href='../admin_project/log_in.php'> Logout </a>";
                            }else{
                                echo "<a class='nav-link' href='../admin_project/logout.php'> Login </a>";
                            }
                        ?>
                    </li>
                </ul>
                <ul class="navbar-nav ms-2">
                    <li class="nav-item text-white"><a href="cart.php"><i class="bi bi-cart"></a></i></li>
                    <span></span>
                </ul>
            </div>
        </div>
    </nav>