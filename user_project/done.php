<?php
include 'connect.php';

$query = "UPDATE tbl_order SET status=1";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmation</title>
    <!-- Load SweetAlert2 once in head -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
<?php
if($result){
    echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Order Confirmed!',
                text: 'Your order has been successfully confirmed.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                window.location.href = 'uhome.php';
            });
        });
    </script>
    ";
} else {
    echo "
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Something went wrong!',
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = 'uhome.php';
            });
        });
    </script>
    ";
}
?>
</body>
</html>