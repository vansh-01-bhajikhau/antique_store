<?php

include 'uheader.php';

?>

<section id="hero">
    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <img src="clint_pics/images/shop1.png" class="d-block w-100 hero-img" alt="Antique Shop 1">
                <div class="carousel-caption d-flex flex-column justify-content-center">
                    <h1 class="fw-bold">Discover Timeless Treasures</h1>
                    <p class="fst-italic">Unique antiques curated from across the world</p>
                    <a href="#shop" class="btn btn-gold mt-3">Shop Now</a>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <img src="clint_pics/images/shop2.png" class="d-block w-100 hero-img" alt="Antique Shop 2">
                <div class="carousel-caption d-flex flex-column justify-content-center">
                    <h1 class="fw-bold">Bring History Home</h1>
                    <p class="fst-italic">Rare finds for collectors and enthusiasts</p>
                    <a href="#shop" class="btn btn-gold mt-3">Explore Collection</a>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <img src="clint_pics/images/shop3.jpg" class="d-block w-100 hero-img" alt="Antique Shop 3">
                <div class="carousel-caption d-flex flex-column justify-content-center">
                    <h1 class="fw-bold">Every Piece Tells a Story</h1>
                    <p class="fst-italic">From the Victorian era to Art Deco elegance</p>
                    <a href="#shop" class="btn btn-gold mt-3">Start Shopping</a>
                </div>
            </div>
        </div>

        <!-- Controls -->
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

        <!-- Indicators -->
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
    </div>
</section>

<div class="scrolling-ad">
    <div class="scrolling-content">
        🕰️ Antique Treasures Await! • Exclusive Vintage Watches • Rare Collectibles • Visit Our Antique Store
        Today! 🕰️
    </div>
</div>



<!-- category-->
<section class="category-section py-5 bg-light" id="categories">
    <div class="container fade-in">
        <h2 class="text-center mb-4">Explore Our Categories</h2>
        <p class="text-center mb-5">
            Discover timeless collections across a wide range of antique categories.
        </p>

        <div class="row g-4">
            <!-- Category 1 -->
            <div class="col-md-4">
                <div class="product-card">
                    <img src="images/category-phones.jpg" alt="Antique Phones" class="img-fluid">
                    <div class="product-overlay">
                        <h5>Antique Phones</h5>
                        <p class="price">Classic rotary & vintage telephones</p>
                        <a href="#shop" class="btn btn-gold">View Items</a>
                    </div>
                </div>
            </div>

            <!-- Category 2 -->
            <div class="col-md-4">
                <div class="product-card">
                    <img src="images/category-brass.jpg" alt="Brass Items" class="img-fluid">
                    <div class="product-overlay">
                        <h5>Brass Items</h5>
                        <p class="price">Handcrafted brass lamps & artifacts</p>
                        <a href="#shop" class="btn btn-gold">View Items</a>
                    </div>
                </div>
            </div>

            <!-- Category 3 -->
            <div class="col-md-4">
                <div class="product-card">
                    <img src="images/category-idols.jpg" alt="Antique Idols" class="img-fluid">
                    <div class="product-overlay">
                        <h5>Antique Idols</h5>
                        <p class="price">Sacred and artistic bronze & stone idols</p>
                        <a href="#shop" class="btn btn-gold">View Items</a>
                    </div>
                </div>
            </div>

            <!-- Category 4 -->
            <div class="col-md-4">
                <div class="product-card">
                    <img src="images/category-decor.jpg" alt="Decorative Items" class="img-fluid">
                    <div class="product-overlay">
                        <h5>Decorative Items</h5>
                        <p class="price">Vintage décor to elevate your space</p>
                        <a href="#shop" class="btn btn-gold">View Items</a>
                    </div>
                </div>
            </div>

            <!-- Category 5 -->
            <div class="col-md-4">
                <div class="product-card">
                    <img src="images/category-paintings.jpg" alt="Antique Paintings" class="img-fluid">
                    <div class="product-overlay">
                        <h5>Antique Paintings</h5>
                        <p class="price">Masterpieces from different eras</p>
                        <a href="#shop" class="btn btn-gold">View Items</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Review Section -->
<section class="review-section py-5 bg-light">
    <div class="container fade-in">
        <h2 class="text-center mb-4">What Our Customers Say</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="review-card p-4 shadow-sm text-center">
                    <img src="images/user1.jpg" alt="Customer" class="review-img rounded-circle mb-3">
                    <h5>Emma Collins</h5>
                    <p class="text-muted">⭐⭐⭐⭐⭐</p>
                    <p>"The Victorian clock I purchased is stunning! It was carefully packed and delivered on time."
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="review-card p-4 shadow-sm text-center">
                    <img src="images/user2.jpg" alt="Customer" class="review-img rounded-circle mb-3">
                    <h5>Michael Lee</h5>
                    <p class="text-muted">⭐⭐⭐⭐</p>
                    <p>"Beautiful porcelain vase, exactly as described. Will definitely shop here again!"</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="review-card p-4 shadow-sm text-center">
                    <img src="images/user3.jpg" alt="Customer" class="review-img rounded-circle mb-3">
                    <h5>Sophia Johnson</h5>
                    <p class="text-muted">⭐⭐⭐⭐⭐</p>
                    <p>"A wonderful store with unique finds. Customer service was also excellent!"</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- shop section  -->
<section class="shop-section py-5" id="shop">
    <div class="container fade-in">
        <h2 class="text-center mb-4">Shop Our Rare Collection</h2>
        <p class="text-center mb-5">Each antique is handpicked and tells a story of its own.</p>

        <div class="row g-4">

            <!-- Product 1 -->
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="images/product-clock.jpg" class="card-img-top" alt="Victorian Clock">
                    <div class="card-body text-center">
                        <h5 class="card-title">Victorian Mantel Clock</h5>
                        <p class="text-muted">₹120</p>
                        <button class="btn btn-gold add-to-cart" data-name="Victorian Mantel Clock"
                            data-price="120">Add to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 2 -->
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="images/product-idol.jpg" class="card-img-top" alt="Brass Idol">
                    <div class="card-body text-center">
                        <h5 class="card-title">Brass Ganesha Idol</h5>
                        <p class="text-muted">₹200</p>
                        <button class="btn btn-gold add-to-cart" data-name="Brass Ganesha Idol" data-price="200">Add
                            to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 3 -->
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="images/product-jewelry.jpg" class="card-img-top" alt="Vintage Necklace">
                    <div class="card-body text-center">
                        <h5 class="card-title">Vintage Necklace</h5>
                        <p class="text-muted">₹350</p>
                        <button class="btn btn-gold add-to-cart" data-name="Vintage Necklace" data-price="350">Add
                            to Cart</button>
                    </div>
                </div>
            </div>

            <!-- Product 4 -->
            <div class="col-md-3">
                <div class="card h-100 shadow-sm">
                    <img src="images/product-painting.jpg" class="card-img-top" alt="Antique Painting">
                    <div class="card-body text-center">
                        <h5 class="card-title">Antique Painting</h5>
                        <p class="text-muted">₹500</p>
                        <button class="btn btn-gold add-to-cart" data-name="Antique Painting" data-price="500">Add
                            to Cart</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- Side Cart -->
<div class="cart-overlay" id="cartOverlay">
    <div class="cart-sidebar">
        <div class="cart-header">
            <h5>Your Cart</h5>
            <button class="btn-close" id="closeCart"></button>
        </div>
        <ul id="cartItems" class="list-group mb-3"></ul>
        <div class="d-flex justify-content-between fw-bold">
            <span>Total:</span>
            <span id="cartTotal">$0</span>
        </div>
        <button class="btn btn-gold w-100 mt-3">Checkout</button>
    </div>
</div>

<!-- Intro / Story Section -->
<section class="intro-section py-5 bg-light" id="story">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6" data-aos="fade-right">
                <h2 class="mb-3">Preserving the Past,<br> One Treasure at a Time</h2>
                <p>
                    At <strong>VBA Antiques</strong>, we believe every item carries a story. From
                    centuries-old idols to rare handcrafted clocks, our collection reflects cultures,
                    traditions, and timeless artistry.
                </p>
                <p>
                    We travel across continents to discover these hidden gems — each piece is
                    carefully restored and authenticated before becoming a part of your home or
                    collection. Our goal is not just to sell antiques, but to keep history alive.
                </p>
                <a href="#shop" class="btn btn-dark mt-3">Explore Collection</a>
            </div>
            <div class="col-md-6 text-center" data-aos="fade-left">
                <img src="images/story.jpg" class="img-fluid rounded shadow" alt="Our Story">
            </div>
        </div>

        <!-- Extra Highlight Row -->
        <div class="row text-center mt-5">
            <div class="col-md-4" data-aos="fade-up">
                <h4 class="mb-2">🌍 Global Sourcing</h4>
                <p>We search worldwide for rare and authentic antiques with cultural significance.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <h4 class="mb-2">🛠️ Expert Restoration</h4>
                <p>Our artisans restore each item with care, preserving originality and charm.</p>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                <h4 class="mb-2">✅ Authenticity Guaranteed</h4>
                <p>Every treasure is verified and documented for authenticity and value.</p>
            </div>
        </div>
    </div>
</section>



<!-- Contact Us Section -->
<section class="contact-section py-5" id="contact">
    <div class="container">
        <h2 class="text-center mb-4">Contact Us</h2>
        <p class="text-center mb-5">We’d love to hear from you! Please reach out with any questions about our rare
            and unique items.</p>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <form>
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" id="name" placeholder="Your full name">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" class="form-control" id="email" placeholder="name@example.com">
                    </div>
                    <div class="mb-3">
                        <label for="message" class="form-label">Your Message</label>
                        <textarea class="form-control" id="message" rows="5"
                            placeholder="Type your message here..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Send Message</button>
                </form>
            </div>
            <div class="col-lg-6">
                <h5>Visit Us</h5>
                <p><i class="bi bi-geo-alt-fill me-2"></i>123 Heritage Street, Old Town, India</p>
                <h5>Email</h5>
                <p><i class="bi bi-envelope-fill me-2"></i>contact@vbaantiques.com</p>
                <h5>Phone</h5>
                <p><i class="bi bi-telephone-fill me-2"></i>+91 98765 43210</p>
                <h5>Follow Us</h5>
                <a href="#" class="me-3 text-dark"><i class="bi bi-facebook fs-4"></i></a>
                <a href="#" class="me-3 text-dark"><i class="bi bi-instagram fs-4"></i></a>
                <a href="#" class="text-dark"><i class="bi bi-twitter fs-4"></i></a>
            </div>
        </div>
    </div>
</section>


<?php
include 'ufooter.php';
?>