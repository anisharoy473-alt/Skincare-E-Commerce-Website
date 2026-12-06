<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: manage_users.php");
    exit();
}

$id = (int) $_GET['id'];

$sql = "SELECT * FROM users WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_users.php");
    exit();
}

$user = mysqli_fetch_assoc($result);

$message = "";

if (isset($_POST['update_user'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);

    $update = "UPDATE users SET
               name='$name',
               email='$email',
               phone='$phone'
               WHERE id='$id'";

    if (mysqli_query($conn, $update)) {

        header("Location: manage_users.php");
        exit();

    } else {

        $message = "Unable to update user details.";

    }

}

include '../includes/header.php';

?>

<section class="dashboard-section section-padding">

    <div class="container">

        <div class="dashboard-form-box">

            <h2>Update User</h2>

            <?php if($message != "") { ?>

                <div class="alert alert-danger">
                    <?php echo $message; ?>
                </div>

            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label>Name</label>
                    <input type="text" name="name"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['name']); ?>"
                    required>
                </div>

                <div class="mb-3">
                    <label>Email</label>
                    <input type="email" name="email"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['email']); ?>"
                    required>
                </div>

                <div class="mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone"
                    class="form-control"
                    value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>">
                </div>

                <button type="submit" name="update_user" class="main-btn">
                    Update User
                </button>

                <a href="manage_users.php" class="edit-btn">
                    Cancel
                </a>

            </form>

        </div>

    </div>

</section>

<?php include '../includes/footer.php'; ?>