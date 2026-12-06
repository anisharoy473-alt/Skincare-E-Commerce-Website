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

// Get diary entry ID

if (!isset($_GET['id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

// Fetch diary entry belonging to this user

$sql = "SELECT * FROM diary_entries
        WHERE id='$id' AND user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: user_dashboard.php");
    exit();
}

$entry = mysqli_fetch_assoc($result);

include '../includes/header.php';

?>

<section class="section-padding">

    <div class="container">

        <div class="dashboard-form-box">

            <p class="small-heading">PERSONAL SKIN JOURNAL</p>

            <h2><?php echo htmlspecialchars($entry['title']); ?></h2>

            <hr>

            <div class="mb-3">
                <strong>Entry Date:</strong>

                <?php echo date("d M Y", strtotime($entry['entry_date'])); ?>
            </div>

            <div class="mb-3">
                <strong>Skin Type:</strong>

                <?php echo htmlspecialchars($entry['skin_type']); ?>
            </div>

            <div class="mb-4">
                <strong>Your Notes:</strong>

                <p class="mt-2">
                    <?php echo nl2br(htmlspecialchars($entry['notes'])); ?>
                </p>
            </div>

            <a href="user_dashboard.php" class="main-btn">
                Back to Dashboard
            </a>

            <a href="edit.php?id=<?php echo $entry['id']; ?>" class="edit-btn">
                Edit Entry
            </a>

        </div>

    </div>

</section>

<?php include '../includes/footer.php'; ?>