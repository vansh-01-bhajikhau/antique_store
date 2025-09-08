 <div class="row">
     <div class="col-md-12">
         <div class="copyright">
             <p>Copyright © 2018 Colorlib. All rights reserved. Template by <a href="https://colorlib.com">Colorlib</a>.</p>
         </div>
     </div>
 </div>
 </div>
 </div>
 </div>
 <!-- END MAIN CONTENT-->
 <!-- END PAGE CONTAINER-->
 </div>

 </div>

 <!-- Jquery JS-->
 <script src="vendor/jquery-3.2.1.min.js"></script>
 <!-- Bootstrap JS-->
 <script src="vendor/bootstrap-4.1/popper.min.js"></script>
 <script src="vendor/bootstrap-4.1/bootstrap.min.js"></script>
 <!-- Vendor JS       -->
 <script src="vendor/slick/slick.min.js">
 </script>
 <script src="vendor/wow/wow.min.js"></script>
 <script src="vendor/animsition/animsition.min.js"></script>
 <script src="vendor/bootstrap-progressbar/bootstrap-progressbar.min.js">
 </script>
 <script src="vendor/counter-up/jquery.waypoints.min.js"></script>
 <script src="vendor/counter-up/jquery.counterup.min.js">
 </script>
 <script src="vendor/circle-progress/circle-progress.min.js"></script>
 <script src="vendor/perfect-scrollbar/perfect-scrollbar.js"></script>
 <script src="vendor/chartjs/Chart.bundle.min.js"></script>
 <script src="vendor/select2/select2.min.js">
 </script>

 <!-- Font awasom -->
 <script src="https://kit.fontawesome.com/b17608f97f.js" crossorigin="anonymous"></script>

 <!-- Main JS-->
 <script src="js/main.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>



 <?php
    include 'connect.php';
    $c_query = "SELECT * FROM category";
    $p_query = "SELECT * FROM tbl_product";
    $u_query = "SELECT * FROM tbl_user";
    $o_query = "SELECT * FROM tbl_order WHERE status=1";

    $result_c = mysqli_query($con, $c_query);
    $result_p = mysqli_query($con, $p_query);
    $result_u = mysqli_query($con, $u_query);
    $result_o = mysqli_query($con, $o_query);

    $count_cat = mysqli_num_rows($result_c);
    $count_prod = mysqli_num_rows($result_p);
    $count_users = mysqli_num_rows($result_u);
    $count_order = mysqli_num_rows($result_o);
    ?>

 <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
 <script>
     const ctx = document.getElementById('myChart').getContext('2d');

     const myChart = new Chart(ctx, {
         type: 'bar', // other options: 'line', 'pie', 'doughnut', etc.
         data: {
             labels: ['Category', 'Product', 'Order', 'User'],
             datasets: [{
                 label: 'Number of Items',
                 data: [<?= $count_cat ?>, <?= $count_prod ?>, <?= $count_order ?>, <?= $count_users ?>], // Replace with your PHP data
                 backgroundColor: [
                     'rgba(75, 192, 192, 0.6)',
                     'rgba(153, 102, 255, 0.6)',
                     'rgba(255, 159, 64, 0.6)'
                 ],
                 borderColor: [
                     'rgba(75, 192, 192, 1)',
                     'rgba(153, 102, 255, 1)',
                     'rgba(255, 159, 64, 1)'
                 ],
                 borderWidth: 1
             }]
         },
         options: {
             scales: {
                 y: {
                     beginAtZero: true
                 }
             }
         }
     });
 </script>

 <script>
     const ctxx = document.getElementById('mypie').getContext('2d');

     const mypie = new Chart(ctxx, {
         type: 'pie', // other options: 'line', 'pie', 'doughnut', etc.
         data: {
             labels: ['Category', 'Product', 'Order', 'User'],
             datasets: [{
                 label: 'Number of Items',
                 data: [<?= $count_cat ?>, <?= $count_prod ?>, <?= $count_order ?>, <?= $count_users ?>], // Replace with your PHP data
                 backgroundColor: [
                     'rgba(237, 49, 39, 0.6)',
                     'rgba(153, 102, 255, 0.6)',
                     'rgba(255, 159, 64, 0.6)',
                     'rgba(75, 192, 192, 0.6)'
                 ],
                 borderColor: [
                     'rgba(75, 192, 192, 1)',
                     'rgba(153, 102, 255, 1)',
                     'rgba(255, 159, 64, 1)'
                 ],
                 borderWidth: 1
             }]
         },
         options: {
             scales: {
                 y: {
                     beginAtZero: true
                 }
             }
         }
     });
 </script>
 </body>

 </html>
 <!-- end document-->