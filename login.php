<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if (isset($_POST['login'])) {

    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $login_type = $_POST['login_type'];

    if ($login_type == "user") {

        $sql = "SELECT * FROM users WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $user = mysqli_fetch_assoc($result);

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = 'user';

                header("Location: user_dashboard.php");
                exit();

            } else {

                $message = "Incorrect password.";

            }

        } else {

            $message = "User account not found.";

        }

    } 
    elseif ($login_type == "admin") {

        $sql = "SELECT * FROM admins WHERE email = ?";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) == 1) {

            $admin = mysqli_fetch_assoc($result);

            if (password_verify($password, $admin['password'])) {

                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['name'];
                $_SESSION['admin_email'] = $admin['email'];
                $_SESSION['role'] = 'admin';

                header("Location: admin_dashboard.php");
                exit();

            } else {

                $message = "Incorrect admin password.";

            }

        } else {

            $message = "Admin account not found.";

        }

    }

}

include '../includes/header.php';

?>


<!-- LOGIN SECTION -->

<section class="auth-section">

    <div class="container">

        <div class="auth-container">

            <div class="auth-image">

                <img src="../upload/LOGIN.jpg"
                alt="Skincare Collection">

                <div class="auth-image-text">

                    <p>WELCOME BACK</p>

                    <h2>Your skincare journey continues here.</h2>

                </div>

            </div>


            <div class="auth-form">

                <p class="small-heading">YOUR PERSONAL SPACE</p>

                <h1>Welcome Back.</h1>

                <p class="auth-description">
                    Login to access your personal skincare diary.
                </p>


                <?php if($message != "") { ?>

                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>

                <?php } ?>


                <form method="POST">

                    <div class="mb-4">

                        <label class="form-label">Select Login Type</label>

                        <div class="login-type-box">

                            <label class="login-option">

                                <input type="radio"
                                name="login_type"
                                value="user"
                                checked>

                                <span>User Login</span>

                            </label>


                            <label class="login-option">

                                <input type="radio"
                                name="login_type"
                                value="admin">

                                <span>Admin Login</span>

                            </label>

                        </div>

                    </div>


                    <div class="mb-3">

                        <label>Email Address</label>

                        <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required>

                    </div>


                    <div class="mb-4">

                        <label>Password</label>

                        <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter your password"
                        required>

                    </div>


                    <button type="submit"
                    name="login"
                    class="main-btn auth-submit">

                        Login to Your Account

                    </button>

                </form>


                <p class="auth-switch">

                    Don't have an account?

                    <a href="register.php">Create Account</a>

                </p>

            </div>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>
```