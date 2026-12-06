<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// CHECK ADMIN LOGIN

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {

    header("Location: login.php");
    exit();

}


// TOTAL USERS

$user_sql = "SELECT COUNT(*) AS total FROM users";
$user_result = mysqli_query($conn, $user_sql);
$user_data = mysqli_fetch_assoc($user_result);


// TOTAL PRODUCTS

$product_sql = "SELECT COUNT(*) AS total FROM products";
$product_result = mysqli_query($conn, $product_sql);
$product_data = mysqli_fetch_assoc($product_result);


// TOTAL ORDERS

$order_sql = "SELECT COUNT(*) AS total FROM orders";
$order_result = mysqli_query($conn, $order_sql);
$order_data = mysqli_fetch_assoc($order_result);


// TOTAL MESSAGES

$message_sql = "SELECT COUNT(*) AS total FROM contacts";
$message_result = mysqli_query($conn, $message_sql);
$message_data = mysqli_fetch_assoc($message_result);


// FETCH USERS

$users_sql = "SELECT * FROM users ORDER BY id DESC";
$users_result = mysqli_query($conn, $users_sql);


// FETCH PRODUCTS

$products_sql = "SELECT * FROM products ORDER BY id DESC";
$products_result = mysqli_query($conn, $products_sql);


// FETCH ORDERS

$orders_sql = "SELECT orders.*, users.name
               FROM orders
               INNER JOIN users ON orders.user_id = users.id
               ORDER BY orders.id DESC";

$orders_result = mysqli_query($conn, $orders_sql);


// FETCH CONTACT MESSAGES

$contacts_sql = "SELECT * FROM contacts ORDER BY id DESC";
$contacts_result = mysqli_query($conn, $contacts_sql);


include '../includes/header.php';

?>


<!-- ADMIN BANNER -->

<section class="dashboard-banner">

    <div class="container">

        <div class="dashboard-welcome">

            <div>

                <p class="small-heading">ADMINISTRATION PANEL</p>

                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?>.</h1>

                <p>Manage your SkinCare Diary website from one place.</p>

            </div>

            <div class="dashboard-date">

                <span>ADMIN DASHBOARD</span>

                <h3><?php echo date("d M Y"); ?></h3>

            </div>

        </div>

    </div>

</section>


<!-- ADMIN STATISTICS -->

<section class="dashboard-section section-padding">

    <div class="container">

        <div class="row g-4 mb-5">

            <div class="col-lg-3 col-md-6">

                <div class="dashboard-card">

                    <p>REGISTERED USERS</p>

                    <h2><?php echo $user_data['total']; ?></h2>

                    <span>Total website users</span>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="dashboard-card">

                    <p>TOTAL PRODUCTS</p>

                    <h2><?php echo $product_data['total']; ?></h2>

                    <span>Available products</span>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="dashboard-card">

                    <p>TOTAL ORDERS</p>

                    <h2><?php echo $order_data['total']; ?></h2>

                    <span>Customer orders</span>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="dashboard-card">

                    <p>MESSAGES</p>

                    <h2><?php echo $message_data['total']; ?></h2>

                    <span>Contact enquiries</span>

                </div>

            </div>

        </div>


        <!-- PRODUCT MANAGEMENT -->

        <div class="admin-table-box mb-5">

            <div class="dashboard-section-title">

                <div>

                    <p class="small-heading">PRODUCT MANAGEMENT</p>

                    <h2>Products</h2>

                </div>

                <a href="add_product.php" class="main-btn">
                    Add Product
                </a>

            </div>


            <div class="table-responsive">

                <table class="table admin-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while($product = mysqli_fetch_assoc($products_result)) { ?>

                            <tr>

                                <td><?php echo $product['id']; ?></td>

                                <td><?php echo htmlspecialchars($product['name']); ?></td>

                                <td>₹<?php echo $product['price']; ?></td>

                                <td><?php echo $product['stock']; ?></td>

                                <td>

                                    <a href="delete_product.php?id=<?php echo $product['id']; ?>"
                                    onclick="return confirm('Delete this product?')">
                                        Delete
                                    </a>

                                </td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- REGISTERED USERS -->

        <div class="admin-table-box mb-5">

            <div class="dashboard-section-title">

                <div>

                    <p class="small-heading">USER MANAGEMENT</p>

                    <h2>Registered Users</h2>

                </div>

                <a href="manage_users.php" class="main-btn">
                    Manage Users
                </a>

            </div>


            <div class="table-responsive">

                <table class="table admin-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Joined</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while($user = mysqli_fetch_assoc($users_result)) { ?>

                            <tr>

                                <td><?php echo $user['id']; ?></td>

                                <td><?php echo htmlspecialchars($user['name']); ?></td>

                                <td><?php echo htmlspecialchars($user['email']); ?></td>

                                <td><?php echo date("d M Y", strtotime($user['created_at'])); ?></td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- ORDERS -->

        <div class="admin-table-box mb-5">

            <div class="dashboard-section-title">

                <div>

                    <p class="small-heading">ORDER MANAGEMENT</p>

                    <h2>Customer Orders</h2>
                    <a href="manage_orders.php" class="main-btn">
    Manage Orders
</a>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table admin-table">

                    <thead>

                        <tr>

                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Payment</th>
                            <th>Order Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while($order = mysqli_fetch_assoc($orders_result)) { ?>

                            <tr>

                                <td><?php echo $order['id']; ?></td>

                                <td><?php echo htmlspecialchars($order['name']); ?></td>

                                <td>₹<?php echo $order['total_amount']; ?></td>

                                <td><?php echo htmlspecialchars($order['payment_status']); ?></td>

                                <td><?php echo htmlspecialchars($order['order_status']); ?></td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>


        <!-- CONTACT MESSAGES -->

        <div class="admin-table-box">

            <div class="dashboard-section-title">

                <div>

                    <p class="small-heading">WEBSITE ENQUIRIES</p>

                    <h2>Contact Messages</h2>

                </div>

            </div>


            <div class="table-responsive">

                <table class="table admin-table">

                    <thead>

                        <tr>

                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Message</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php while($contact = mysqli_fetch_assoc($contacts_result)) { ?>

                            <tr>

                                <td><?php echo $contact['id']; ?></td>

                                <td><?php echo htmlspecialchars($contact['name']); ?></td>

                                <td><?php echo htmlspecialchars($contact['email']); ?></td>

                                <td><?php echo htmlspecialchars($contact['subject']); ?></td>

                                <td><?php echo htmlspecialchars(substr($contact['message'], 0, 70)); ?></td>

                            </tr>

                        <?php } ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>
