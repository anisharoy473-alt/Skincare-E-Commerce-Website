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

if (!isset($_GET['id'])) {
    header("Location: my_orders.php");
    exit();
}

$order_id = (int) $_GET['id'];

$order_sql = "SELECT * FROM orders
              WHERE id='$order_id'
              AND user_id='$user_id'";

$order_result = mysqli_query($conn, $order_sql);

if (mysqli_num_rows($order_result) == 0) {
    header("Location: my_orders.php");
    exit();
}

$order = mysqli_fetch_assoc($order_result);

$items_sql = "SELECT order_items.*, products.name, products.image
              FROM order_items
              INNER JOIN products
              ON order_items.product_id = products.id
              WHERE order_items.order_id='$order_id'";

$items_result = mysqli_query($conn, $items_sql);

include '../includes/header.php';

?>

<section class="section-padding">

    <div class="container">

        <h2>Order Details</h2>

        <p>Order ID: #<?php echo $order['id']; ?></p>

        <p>Order Status: <?php echo $order['order_status']; ?></p>

        <p>Payment Status: <?php echo $order['payment_status']; ?></p>

        <div class="table-responsive mt-4">

            <table class="table table-bordered">

                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php while($item = mysqli_fetch_assoc($items_result)) { ?>

                        <tr>

                            <td>
                                <?php echo htmlspecialchars($item['name']); ?>
                            </td>

                            <td>
                                ₹<?php echo $item['price']; ?>
                            </td>

                            <td>
                                <?php echo $item['quantity']; ?>
                            </td>

                            <td>
                                ₹<?php echo $item['price'] * $item['quantity']; ?>
                            </td>

                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

        <h4>Total: ₹<?php echo $order['total_amount']; ?></h4>

        <a href="my_orders.php" class="main-btn">
            Back to My Orders
        </a>

    </div>

</section>

<?php include '../includes/footer.php'; ?>