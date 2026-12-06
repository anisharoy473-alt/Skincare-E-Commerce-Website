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

$sql = "SELECT * FROM orders
        WHERE user_id='$user_id'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);

include '../includes/header.php';

?>

<section class="section-padding">

    <div class="container">

        <h2>My Orders</h2>
        <p>Check your previous orders and their status.</p>

        <div class="table-responsive mt-4">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Payment Status</th>
                        <th>Order Status</th>
                        <th>Details</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if(mysqli_num_rows($result) > 0) { ?>

                        <?php while($order = mysqli_fetch_assoc($result)) { ?>

                            <tr>

                                <td>#<?php echo $order['id']; ?></td>

                                <td>
                                    <?php echo $order['created_at']; ?>
                                </td>

                                <td>
                                    ₹<?php echo $order['total_amount']; ?>
                                </td>

                                <td>
                                    <?php echo $order['payment_status']; ?>
                                </td>

                                <td>
                                    <?php echo $order['order_status']; ?>
                                </td>

                                <td>
                                    <a href="order_details.php?id=<?php echo $order['id']; ?>"
                                       class="edit-btn">
                                        View
                                    </a>
                                </td>

                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="6" class="text-center">
                                You haven't placed any orders yet.
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <a href="service.php" class="main-btn">
            Continue Shopping
        </a>

    </div>

</section>

<?php include '../includes/footer.php'; ?>