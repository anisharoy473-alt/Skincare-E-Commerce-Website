<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Check login

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check entry ID

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    // Delete only the logged-in user's entry

    $sql = "DELETE FROM diary_entries
            WHERE id='$id' AND user_id='$user_id'";

    if (mysqli_query($conn, $sql)) {

        header("Location: user_dashboard.php");
        exit();

    } else {

        echo "Unable to delete diary entry.";

    }

} else {

    header("Location: user_dashboard.php");
    exit();

}

?>