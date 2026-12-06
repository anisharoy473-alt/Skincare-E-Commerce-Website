<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Prevent deleting an account with existing orders

    $check = mysqli_query($conn, "SELECT id FROM orders WHERE user_id='$id'");

    if (mysqli_num_rows($check) > 0) {

        echo "<script>
            alert('This user has existing orders and cannot be deleted.');
            window.location='manage_users.php';
        </script>";

        exit();

    }

    $sql = "DELETE FROM users WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {

        header("Location: manage_users.php");
        exit();

    } else {

        echo "Unable to delete user.";

    }

} else {

    header("Location: manage_users.php");
    exit();

}

?>