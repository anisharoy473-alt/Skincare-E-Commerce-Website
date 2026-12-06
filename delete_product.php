<?php

session_start();

include '../includes/db.php';

// Check admin login

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Get product ID

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Delete product from database

    $sql = "DELETE FROM products WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        header("Location: admin_dashboard.php?deleted=success");
        exit();

    } else {

        echo "Product could not be deleted.";

    }

} else {

    header("Location: admin_dashboard.php");
    exit();

}

?>