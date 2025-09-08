<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.3/font/bootstrap-icons.min.css"
        integrity="sha512-dPXYcDub/aeb08c63jRq/k6GaKccl256JQy/AnOq7CAnEZ9FzSL9wSbcZkMp4R26vBsMLFYH4kQ67/bbV8XaCQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="bootstrap.min.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>

    <div class="box">
        <div class="container mt-5 px-5">
        <h2 class="text-center text-white m-3"> Login Now!!</h2>
        <form action="" method="post">
            
                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="bi bi-person-fill"></i></span>
                    <input type="text" name="user" class="form-control" placeholder="Username" aria-label="Username"
                        aria-describedby="basic-addon1">
                </div>

                <div class="input-group mb-3">
                    <span class="input-group-text" id="basic-addon1"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control" placeholder="Password" aria-label="password"
                        aria-describedby="basic-addon1">
                </div>

                <div class="mt-3 d-grid gap-2">
                    <button type="submit" name="login"  class="btn btn-outline-warning">Login</button>
                    <button type="submit" name="register"  class="btn btn-outline-warning"><a href="form.php">Signup</a></button>
                </div>

                <div class="mt-2 text-center">
                <a href="" class=" text-white">forget password</a>
                </div>

                <div class="social-media text-center text-white mt-3">
                    <i class="bi bi-facebook"></i>
                    <i class="bi bi-github"></i>
                    <i class="bi bi-instagram"></i>
                </div>

                
            </form>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
        crossorigin="anonymous"></script>
</body>

</html>

<?php
    session_start();
    if(isset($_POST['login'])){
        $username = $_POST['user'];
        $pass = $_POST['password'];
        if(strcmp($username,"admin")==0 && strcmp($pass,"admin")==0){
            header('location:admin_home.php');
        }
        else{
            include "connect.php";
            $query = "SELECT * FROM tbl_user where username = '$username' AND password = '$pass' ";
            $result = mysqli_query($con,$query);
            if(mysqli_num_rows($result)>0){
                $_SESSION['login'] = true;
                $_SESSION['username'] = $username;
                $_SESSION['password'] = $pass;
                
                echo "<script>window.location.href='../user_project/uhome.php'</script>";
            }else{
                echo "<script>alert('Invalid')</>";
            }
        }
    }

?>