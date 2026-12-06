<?php

$current_folder = basename(dirname($_SERVER['SCRIPT_NAME']));

if ($current_folder == "Pages") {
    $path = "../";
} else {
    $path = "";
}

?>

<footer class="footer">

    <div class="container">

        <div class="row gy-4">

            <div class="col-lg-4">

                <h3 class="footer-logo">
                    SkinCare <span>Diary.</span>
                </h3>

                <p>
                    Your personal space for skincare, self-care and
                    everyday beauty routines. Keep track of your skin
                    journey and make every day a little better.
                </p>

            </div>

            <div class="col-lg-2 col-md-4">

                <h5>Explore</h5>

                <ul>
                    <li><a href="<?php echo $path; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $path; ?>Pages/about.php">About</a></li>
                    <li><a href="<?php echo $path; ?>Pages/service.php">Services</a></li>
                    <li><a href="<?php echo $path; ?>Pages/contact.php">Contact</a></li>
                </ul>

            </div>

            <div class="col-lg-3 col-md-4">

                <h5>Your Account</h5>

                <ul>
                    <li><a href="<?php echo $path; ?>Pages/login.php">Login</a></li>
                    <li><a href="<?php echo $path; ?>Pages/register.php">Create Account</a></li>
                    <li><a href="<?php echo $path; ?>Pages/user_dashboard.php">My Diary</a></li>
                </ul>

            </div>

            <div class="col-lg-3 col-md-4">

                <h5>A Little Reminder</h5>

                <p>
                    Beautiful skin begins with consistency,
                    patience and a little care every day.
                </p>

            </div>

        </div>

        <div class="footer-bottom">

            <p>© 2026 SkinCare Diary. All Rights Reserved.</p>

            <p>Made with care for your everyday skincare journey.</p>

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="<?php echo $path; ?>static/index.js"></script>

</body>
</html>