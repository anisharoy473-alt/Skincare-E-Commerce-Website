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

if (!isset($_GET['id'])) {
    header("Location: user_dashboard.php");
    exit();
}

$id = (int) $_GET['id'];

// Fetch entry

$sql = "SELECT * FROM diary_entries
        WHERE id='$id' AND user_id='$user_id'";

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: user_dashboard.php");
    exit();
}

$entry = mysqli_fetch_assoc($result);

$message = "";

// Update entry

if (isset($_POST['update_entry'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $skin_type = mysqli_real_escape_string($conn, $_POST['skin_type']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    $entry_date = $_POST['entry_date'];

    $update_sql = "UPDATE diary_entries SET
                   title='$title',
                   skin_type='$skin_type',
                   notes='$notes',
                   entry_date='$entry_date'
                   WHERE id='$id' AND user_id='$user_id'";

    if (mysqli_query($conn, $update_sql)) {

        header("Location: user_dashboard.php");
        exit();

    } else {

        $message = "Unable to update your diary entry.";

    }

}

include '../includes/header.php';

?>

<section class="section-padding">

    <div class="container">

        <div class="dashboard-form-box">

            <p class="small-heading">PERSONAL SKIN JOURNAL</p>

            <h2>Edit Diary Entry</h2>

            <p>Update your skincare notes whenever you need.</p>

            <?php if ($message != "") { ?>

                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-3">

                    <label>Entry Title</label>

                    <input type="text"
                    name="title"
                    class="form-control"
                    value="<?php echo htmlspecialchars($entry['title']); ?>"
                    required>

                </div>

                <div class="mb-3">

                    <label>Skin Type</label>

                    <select name="skin_type" class="form-control" required>

                        <option value="Oily" <?php if($entry['skin_type']=="Oily") echo "selected"; ?>>Oily</option>

                        <option value="Dry" <?php if($entry['skin_type']=="Dry") echo "selected"; ?>>Dry</option>

                        <option value="Combination" <?php if($entry['skin_type']=="Combination") echo "selected"; ?>>Combination</option>

                        <option value="Normal" <?php if($entry['skin_type']=="Normal") echo "selected"; ?>>Normal</option>

                        <option value="Sensitive" <?php if($entry['skin_type']=="Sensitive") echo "selected"; ?>>Sensitive</option>

                    </select>

                </div>

                <div class="mb-3">

                    <label>Entry Date</label>

                    <input type="date"
                    name="entry_date"
                    class="form-control"
                    value="<?php echo htmlspecialchars($entry['entry_date']); ?>"
                    required>

                </div>

                <div class="mb-4">

                    <label>Your Notes</label>

                    <textarea name="notes"
                    class="form-control"
                    rows="5"
                    required><?php echo htmlspecialchars($entry['notes']); ?></textarea>

                </div>

                <button type="submit"
                name="update_entry"
                class="main-btn">

                    Update Entry

                </button>

                <a href="user_dashboard.php" class="edit-btn">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</section>

<?php include '../includes/footer.php'; ?>