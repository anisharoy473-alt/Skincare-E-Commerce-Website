<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$current_folder = basename(dirname($_SERVER['SCRIPT_NAME']));

if ($current_folder == "Pages") {
    $path = "../";
} else {
    $path = "";
}

$current_page = basename($_SERVER['SCRIPT_NAME']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkinCare Diary | Your Personal Beauty Journal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo $path; ?>static/style.css">

</head>

<body>

<nav class="navbar navbar-expand-lg">

    <div class="container">

        <a class="navbar-brand" href="<?php echo $path; ?>index.php">
            SkinCare <span>Diary.</span>
        </a>

        <button class="navbar-toggler" type="button"
        data-bs-toggle="collapse" data-bs-target="#navbarMenu">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item">
                    <a class="nav-link <?php if($current_page == 'index.php') echo 'active'; ?>"
                    href="<?php echo $path; ?>index.php">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php if($current_page == 'about.php') echo 'active'; ?>"
                    href="<?php echo $path; ?>Pages/about.php">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php if($current_page == 'service.php') echo 'active'; ?>"
                    href="<?php echo $path; ?>Pages/service.php">Services</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?php if($current_page == 'contact.php') echo 'active'; ?>"
                    href="<?php echo $path; ?>Pages/contact.php">Contact</a>
                </li>

                <?php if(isset($_SESSION['user_id'])) { ?>

                    <li class="nav-item">
                        <a class="nav-link"
                        href="<?php echo $path; ?>Pages/user_dashboard.php">
                        My Diary</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link"
                        href="<?php echo $path; ?>Pages/logout.php">
                        Logout</a>
                    </li>

                <?php } else { ?>

                    <li class="nav-item">
                        <a class="nav-link"
                        href="<?php echo $path; ?>Pages/login.php">
                        Login</a>
                    </li>

                    <li class="nav-item ms-lg-2">
                        <a class="nav-btn"
                        href="<?php echo $path; ?>Pages/register.php">
                        Get Started</a>
                    </li>

                <?php } ?>

            </ul>

        </div>

    </div>

</nav>