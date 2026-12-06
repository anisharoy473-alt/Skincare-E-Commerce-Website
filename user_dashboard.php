<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();

}

$user_id = $_SESSION['user_id'];

$message = "";

if (isset($_POST['add_entry'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $skin_type = mysqli_real_escape_string($conn, $_POST['skin_type']);
    $notes = mysqli_real_escape_string($conn, $_POST['notes']);
    $entry_date = $_POST['entry_date'];

    $sql = "INSERT INTO diary_entries
            (user_id, title, skin_type, notes, entry_date)
            VALUES
            ('$user_id', '$title', '$skin_type', '$notes', '$entry_date')";

    if (mysqli_query($conn, $sql)) {

        $message = "Your diary entry has been saved successfully.";

    } else {

        $message = "Something went wrong. Please try again.";

    }

}

$total_sql = "SELECT COUNT(*) AS total FROM diary_entries WHERE user_id='$user_id'";
$total_result = mysqli_query($conn, $total_sql);
$total_data = mysqli_fetch_assoc($total_result);

$total_entries = $total_data['total'];

$entries_sql = "SELECT * FROM diary_entries
                WHERE user_id='$user_id'
                ORDER BY id DESC";

$entries_result = mysqli_query($conn, $entries_sql);

include '../includes/header.php';

?>


<!-- DASHBOARD HEADER -->

<section class="dashboard-banner">

    <div class="container">

        <div class="dashboard-welcome">

            <div>

                <p class="small-heading">YOUR PERSONAL SPACE</p>

                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>.</h1>

                <p>
                    Take a moment for yourself and keep
                    your skincare journey organised.
                </p>

            </div>

            <div class="dashboard-date">

                <span>YOUR DIARY</span>

                <h3><?php echo date("d M Y"); ?></h3>

            </div>

        </div>

    </div>

</section>


<!-- DASHBOARD CONTENT -->

<section class="dashboard-section section-padding">

    <div class="container">


        <!-- MY ORDERS BUTTON -->

        <div class="mb-4">

            <a href="my_orders.php" class="main-btn">
                My Orders
            </a>

        </div>


        <!-- STATISTICS -->

        <div class="row g-4 mb-5">

            <div class="col-md-4">

                <div class="dashboard-card">

                    <p>TOTAL DIARY ENTRIES</p>

                    <h2><?php echo $total_entries; ?></h2>

                    <span>Your recorded skin notes</span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="dashboard-card">

                    <p>YOUR ACCOUNT</p>

                    <h2>Active</h2>

                    <span>Your personal account is ready</span>

                </div>

            </div>


            <div class="col-md-4">

                <div class="dashboard-card">

                    <p>MEMBER NAME</p>

                    <h2><?php echo htmlspecialchars($_SESSION['user_name']); ?></h2>

                    <span>Welcome to your skincare diary</span>

                </div>

            </div>

        </div>


        <!-- ADD DIARY ENTRY -->

        <div class="dashboard-form-box">

            <div class="dashboard-section-title">

                <div>

                    <p class="small-heading">PERSONAL SKIN JOURNAL</p>

                    <h2>Create a New Entry</h2>

                </div>

            </div>


            <?php if($message != "") { ?>

                <div class="alert alert-success">
                    <?php echo $message; ?>
                </div>

            <?php } ?>


            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label>Entry Title</label>

                        <input type="text"
                        name="title"
                        class="form-control"
                        placeholder="Example: My morning skincare"
                        required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label>Skin Type</label>

                        <select name="skin_type"
                        class="form-control"
                        required>

                            <option value="">Select your skin type</option>

                            <option value="Oily">Oily</option>

                            <option value="Dry">Dry</option>

                            <option value="Combination">Combination</option>

                            <option value="Normal">Normal</option>

                            <option value="Sensitive">Sensitive</option>

                        </select>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label>Entry Date</label>

                        <input type="date"
                        name="entry_date"
                        class="form-control"
                        value="<?php echo date('Y-m-d'); ?>"
                        required>

                    </div>


                    <div class="col-12 mb-4">

                        <label>Your Notes</label>

                        <textarea name="notes"
                        class="form-control"
                        rows="5"
                        placeholder="Write about your skin condition, products used and observations..."
                        required></textarea>

                    </div>

                </div>


                <button type="submit"
                name="add_entry"
                class="main-btn">

                    Save Diary Entry

                </button>

            </form>

        </div>


        <!-- PREVIOUS ENTRIES -->

        <div class="entries-section">

            <div class="dashboard-section-title">

                <div>

                    <p class="small-heading">YOUR PREVIOUS NOTES</p>

                    <h2>My Skin Diary</h2>

                </div>

                <span class="entry-count">
                    <?php echo $total_entries; ?> Entries
                </span>

            </div>


            <div class="row g-4">

                <?php if(mysqli_num_rows($entries_result) > 0) { ?>

                    <?php while($entry = mysqli_fetch_assoc($entries_result)) { ?>

                        <div class="col-lg-4 col-md-6">

                            <div class="diary-card">

                                <div class="diary-card-top">

                                    <span><?php echo htmlspecialchars($entry['skin_type']); ?> Skin</span>

                                    <small>
                                        <?php echo date("d M Y", strtotime($entry['entry_date'])); ?>
                                    </small>

                                </div>


                                <h3>
                                    <?php echo htmlspecialchars($entry['title']); ?>
                                </h3>


                                <p>
                                    <?php echo htmlspecialchars(substr($entry['notes'], 0, 120)); ?>...
                                </p>


                                <div class="diary-card-buttons">

                                    <a href="view.php?id=<?php echo $entry['id']; ?>"
                                    class="view-btn">
                                        View
                                    </a>

                                    <a href="edit.php?id=<?php echo $entry['id']; ?>"
                                    class="edit-btn">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?php echo $entry['id']; ?>"
                                    class="delete-btn"
                                    onclick="return confirm('Are you sure you want to delete this entry?')">
                                        Delete
                                    </a>

                                </div>

                            </div>

                        </div>

                    <?php } ?>

                <?php } else { ?>

                    <div class="col-12">

                        <div class="empty-diary">

                            <h3>Your diary is waiting.</h3>

                            <p>
                                You haven't created any entries yet.
                                Add your first skincare note above.
                            </p>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>