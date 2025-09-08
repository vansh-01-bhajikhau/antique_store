<!doctype html>
<html lang="en">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="main_form.css">

    <!-- Bootstrap CSS v5.2.1 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
        crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.13.1/font/bootstrap-icons.min.css"
        integrity="sha512-t7Few9xlddEmgd3oKZQahkNI4dS6l80+eGEzFQiqtyVYdvcSG2D3Iub77R20BdotfRPA9caaRkg1tyaJiPmO0g==" crossorigin="anonymous"
        referrerpolicy="no-referrer" />
</head>

<body>
    <header>
        <!-- place navbar here -->
    </header>
    <main>
        <div class="row justify-content-center mt-5">
            <div class="form-col col-5 p-5">
                <h2 class="text-center text-white text-decoration-underline mb-4">Registration here!</h2>
                <form class="box" action="" method="post">
                    <div class="input-group flex-nowrap mt-3">
                        <span class="input-group-text" id="addon-wrapping"><i class="bi bi-person-circle"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Enter your username" aria-label="Username" aria-describedby="addon-wrapping">
                    </div>

                    <div class="input-group flex-nowrap mt-3">
                        <span class="input-group-text" id="addon-wrapping"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" name="pass" class="form-control" placeholder="Enter your password" aria-label="password" aria-describedby="addon-wrapping">
                    </div>

                    <div class="input-group flex-nowrap mt-3">
                        <span class="input-group-text" id="addon-wrapping"><i class="bi bi-key-fill"></i></span>
                        <input type="password" name="cpass" class="form-control" placeholder="Enter your confirm password" aria-label="cpassword" aria-describedby="addon-wrapping">
                    </div>

                    <div class="input-group flex-nowrap mt-3">
                        <span class="input-group-text" id="addon-wrapping"><i class="bi bi-envelope-at-fill"></i></span>
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" aria-label="email" aria-describedby="addon-wrapping">
                    </div>

                    <div class="input-group flex-nowrap mt-3">
                        <span class="input-group-text" id="addon-wrapping"><i class="bi bi-phone-fill"></i></span>
                        <input type="text" name="mobile" class="form-control" placeholder="Enter your mobile number" aria-label="mobile" aria-describedby="addon-wrapping">
                    </div>

                    <div class="input-group flex-nowrap mt-3">
                        <input type="file" name="image" class="form-control mb-3">
                    </div>

                    <!-- Address Field -->
                    <div class="mb-3">
                        <label for="address" class="form-label text-white">Address:</label>
                        <textarea class="form-control" id="address" name="address" rows="3" placeholder="Enter your full address"></textarea>
                    </div>

                    <!-- Preferred Delivery Method Field -->
                    <div class="mb-3">
                        <label for="delivery" class="form-label text-white">Preferred Delivery Method:</label>
                        <select class="form-select" id="delivery" name="delivery">
                            <option selected disabled>Select delivery method</option>
                            <option value="courier">Courier Delivery</option>
                            <option value="store_pickup">In-store Pickup</option>
                            <option value="home_delivery">Home Delivery</option>
                        </select>
                    </div>


                    <div class="form-submit mt-2">
                        <button type="submit" name="btnsubmit" class="form-control btn btn-warning">Submit</button>
                    </div>

                    <div class="social-media text-center text-white mt-3">
                        <i class="bi bi-facebook"></i>
                        <i class="bi bi-github"></i>
                        <i class="bi bi-instagram"></i>
                    </div>

                </form>
            </div>
        </div>
    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script
        src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
        integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
        crossorigin="anonymous"></script>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
        integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
        crossorigin="anonymous"></script>
    <?php
    if (isset($_POST['btnsubmit'])) {
        $uname = $_POST['username'];
        $pass =  $_POST['pass'];
        $cpass = $_POST['cpass'];
        $email = $_POST['email'];
        $mob = $_POST['mobile'];
        $error = [];

        if (empty($uname)) {
            $error[] = "Please enter your username.";
        }

        if (empty($pass)) {
            $error[] = "Please enter your password.";
        } elseif ($pass < 6) {
            $error[] = "Password must have more than 6 characters.";
        }

        if (strcmp($pass, $cpass) != 0) {
            $error[] = "Password dose not match.";
        }

        if (empty($email)) {
            $error[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error[] = "Invalid email formate.";
        }


        if (empty($mob)) {
            $error[] = "Enter your mobile number.";
        } elseif (!preg_match('/^[0-9]{10}$/', $mob)) {
            $error[] = "Mobile number must be 10 digits.";
        }

        if (empty($_FILES['image']['tmp_name'])) {
            $error[] = "no file is selected";
        } else {
            $name = "pics/" . $_FILES['image']['name'];
            $tmp = $_FILES['image']['tmp_name'];

            if (move_uploaded_file($tmp, $name)) {
                echo "Done <br>";
                echo "<img class='ms-3' src='$name' style='height:150px; width:150px;'>";
            } else {
                echo "Error";
            }
        }

        if (empty($error)) {
            echo "<p style='color:green';> Registration successful. </p>";
        } else {
            foreach ($error as $errors) {
                echo "<p style='color:red'>$errors</p>";
            }
        }
    }
    ?>
</body>

</html>