<?php
include('admin_header.php')
?>

<div class="main-content">

    <div class="container">
        <div id="carouselExampleIndicators" class="carousel slide">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="ad1.jpg" class="d-block w-100" style="height:550px;" alt="..." />
                </div>
                <div class="carousel-item">
                    <img src="ad2.jpg" class="d-block w-100" style="height:550px;" alt="..." />
                </div>
                <div class="carousel-item">
                    <img src="ad3.jpg" class="d-block w-100" alt="..." style="height:550px;" />
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>

    <div class="section__content section__content--p30">
        <div class="container-fluid mt-5">
            <div class="row">
                <div class="col-3">
                    <div class="card bg-primary">
                        <div class="card-body">
                            <h4 class="card-title text-white">Category</h4>
                            <div class='row justify-content-space-between'>
                                <div class="col-6">
                                    <span class="card-text text-white">49</span>
                                </div>
                                <div class="col-6 text-end">
                                    <i class="bi bi-stack text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card bg-secondary">
                        <div class="card-body">
                            <h4 class="card-title text-white">Product</h4>
                            <div class='row justify-content-space-between'>
                                <div class="col-6">
                                    <span class="card-text text-white">540</span>
                                </div>
                                <div class="col-6 text-end">
                                    <i class="bi bi-cart-fill text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card bg-success">
                        <div class="card-body">
                            <h4 class="card-title text-white">Users</h4>
                            <div class='row justify-content-space-between'>
                                <div class="col-6">
                                    <span class="card-text text-white">54</span>
                                </div>
                                <div class="col-6 text-end">
                                    <i class="bi bi-person-fill text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-3">
                    <div class="card bg-warning">
                        <div class="card-body">
                            <h4 class="card-title text-white">Orders</h4>
                            <div class='row justify-content-space-between'>
                                <div class="col-6">
                                    <span class="card-text text-white">556</span>
                                </div>
                                <div class="col-6 text-end">
                                    <i class="bi bi-bag-check-fill text-white"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5 justify-content-sm-around">
                <div class="col-5">
                    <div class="card">
                        <div class="card-header">Details About Each Fields</div>
                        <div class="card-body">
                            <canvas id="mypie" width="500" height="320"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-5">
                    <div class="card">
                        <div class="card-header">Chart for items</div>
                        <div class="card-body">
                            <canvas id="myChart" width="500px" height="490px"></canvas>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<?php
include('admin_footer.php')
?>