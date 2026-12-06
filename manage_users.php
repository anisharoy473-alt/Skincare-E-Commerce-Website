<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

include '../includes/header.php';

?>

<section class="dashboard-section section-padding">

    <div class="container">

        <h2>Manage Users</h2>

        <div class="admin-table-box mt-4">

            <div class="table-responsive">

                <table class="table admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Joined On</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php while($user = mysqli_fetch_assoc($result)) { ?>

                        <tr>

                            <td><?php echo $user['id']; ?></td>

                            <td><?php echo htmlspecialchars($user['name']); ?></td>

                            <td><?php echo htmlspecialchars($user['email']); ?></td>

                            <td>
                                <?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Not provided'; ?>
                            </td>

                            <td><?php echo $user['created_at']; ?></td>

                            <td>

                                <a href="edit_user.php?id=<?php echo $user['id']; ?>"
                                class="edit-btn">
                                    Update
                                </a>

                                <a href="delete_user.php?id=<?php echo $user['id']; ?>"
                                class="delete-btn"
                                onclick="return confirm('Are you sure you want to delete this user?')">
                                    Delete
                                </a>

                            </td>

                        </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

        <a href="admin_dashboard.php" class="main-btn mt-4">
            Back to Dashboard
        </a>

    </div>

</section>

<?php include '../includes/footer.php'; ?>