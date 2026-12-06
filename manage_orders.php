<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}


// UPDATE ORDER STATUS

if (isset($_POST['update_status'])) {

    $order_id = (int) $_POST['order_id'];
    $status = mysqli_real_escape_string($conn, $_POST['order_status']);

    $allowed_status = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

    if (in_array($status, $allowed_status)) {

        $update_sql = "UPDATE orders
                       SET order_status='$status'
                       WHERE id='$order_id'";

        mysqli_query($conn, $update_sql);

    }

    header("Location: manage_orders.php");
    exit();

}


// FETCH ORDERS

$sql = "SELECT orders.*, users.name
        FROM orders
        INNER JOIN users ON orders.user_id = users.id
        ORDER BY orders.id DESC";

$result = mysqli_query($conn, $sql);

include '../includes/header.php';

?>

<section class="dashboard-section section-padding">

    <div class="container">

        <h2>Manage Customer Orders</h2>

        <p>View and update customer order details.</p>

        <div class="table-responsive mt-4">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th>Update Status</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if(mysqli_num_rows($result) > 0) { ?>

                        <?php while($order = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>#<?php echo $order['id']; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($order['name']); ?>
                                </td>

                                <td>
                                    ₹<?php echo $order['total_amount']; ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($order['payment_status']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($order['order_status']); ?>
                                </td>

                                <td>

                                    <form method="POST">

                                        <input type="hidden"
                                        name="order_id"
                                        value="<?php echo $order['id']; ?>">

                                        <select name="order_status"
                                        class="form-control mb-2">

                                            <option value="Pending"
                                            <?php if($order['order_status'] == 'Pending') echo 'selected'; ?>>
                                                Pending
                                            </option>

                                            <option value="Processing"
                                            <?php if($order['order_status'] == 'Processing') echo 'selected'; ?>>
                                                Processing
                                            </option>

                                            <option value="Shipped"
                                            <?php if($order['order_status'] == 'Shipped') echo 'selected'; ?>>
                                                Shipped
                                            </option>

                                            <option value="Delivered"
                                            <?php if($order['order_status'] == 'Delivered') echo 'selected'; ?>>
                                                Delivered
                                            </option>

                                            <option value="Cancelled"
                                            <?php if($order['order_status'] == 'Cancelled') echo 'selected'; ?>>
                                                Cancelled
                                            </option>

                                        </select>

                                        <button type="submit"
                                        name="update_status"
                                        class="main-btn">
                                            Update
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                No orders found.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <a href="admin_dashboard.php" class="main-btn mt-3">
            Back to Dashboard
        </a>

    </div>

</section>

<?php include '../includes/footer.php'; ?>