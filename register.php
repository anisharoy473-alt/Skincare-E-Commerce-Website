<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$message = "";

if (isset($_POST['register'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {

        $message = "Passwords do not match.";

    } 
    elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";

    }
    else {

        // Check whether email already exists

        $check = "SELECT id FROM users WHERE email = ?";

        $stmt = mysqli_prepare($conn, $check);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {

            $message = "This email is already registered.";

        } 
        else {

            // Encrypt password

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert user details

            $sql = "INSERT INTO users (name, email, password)
                    VALUES (?, ?, ?)";

            $stmt = mysqli_prepare($conn, $sql);

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if (mysqli_stmt_execute($stmt)) {

                header("Location: login.php");
                exit();

            } 
            else {

                $message = "Registration failed. Please try again.";

            }

        }

    }

}

include '../includes/header.php';

?>


<!-- REGISTER SECTION -->

<section class="auth-section">

    <div class="container">

        <div class="auth-container">

            <div class="auth-image">

                <img src="../upload/SI.jpg"
                alt="Skincare Products">

                <div class="auth-image-text">

                    <p>YOUR PERSONAL JOURNEY</p>

                    <h2>A little time for yourself makes a difference.</h2>

                </div>

            </div>


            <div class="auth-form">

                <p class="small-heading">WELCOME TO SKINCARE DIARY</p>

                <h1>Create Your Account</h1>

                <p class="auth-description">
                    Join us and start organising your skincare journey.
                </p>


                <?php if($message != "") { ?>

                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($message); ?>
                    </div>

                <?php } ?>


                <form method="POST">

                    <div class="mb-3">

                        <label>Full Name</label>

                        <input type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter your name"
                        required>

                    </div>


                    <div class="mb-3">

                        <label>Email Address</label>

                        <input type="email"
                        name="email"
                        class="form-control"
                        placeholder="Enter your email"
                        required>

                    </div>


                    <div class="mb-3">

                        <label>Password</label>

                        <input type="password"
                        name="password"
                        class="form-control"
                        placeholder="Create a password"
                        minlength="6"
                        required>

                    </div>


                    <div class="mb-4">

                        <label>Confirm Password</label>

                        <input type="password"
                        name="confirm_password"
                        class="form-control"
                        placeholder="Enter password again"
                        required>

                    </div>


                    <button type="submit"
                    name="register"
                    class="main-btn auth-submit">

                        Create Account

                    </button>

                </form>


                <p class="auth-switch">
                    Already have an account?
                    <a href="login.php">Login here</a>
                </p>

            </div>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>