<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db.php';
include '../includes/razorpay_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (
    !isset($_SESSION['razorpay_order_id']) ||
    !isset($_SESSION['checkout_details']) ||
    !isset($_POST['razorpay_payment_id']) ||
    !isset($_POST['razorpay_order_id']) ||
    !isset($_POST['razorpay_signature'])
) {
    die("Invalid payment request.");
}


$user_id = $_SESSION['user_id'];

$server_order_id = $_SESSION['razorpay_order_id'];

$payment_id = $_POST['razorpay_payment_id'];

$posted_order_id = $_POST['razorpay_order_id'];

$signature = $_POST['razorpay_signature'];

$details = $_SESSION['checkout_details'];


// VERIFY ORDER ID

if ($server_order_id != $posted_order_id) {
    die("Invalid order ID.");
}


// VERIFY PAYMENT SIGNATURE

$generated_signature = hash_hmac(
    'sha256',
    $server_order_id . "|" . $payment_id,
    $key_secret
);

if (!hash_equals($generated_signature, $signature)) {
    die("Payment verification failed.");
}


// CHECK PAYMENT STATUS WITH RAZORPAY

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/payments/" . urlencode($payment_id));
curl_setopt($ch, CURLOPT_USERPWD, $key_id . ":" . $key_secret);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

curl_close($ch);

if ($response === false || $http_code != 200) {
    die("Unable to verify payment status. Please contact the administrator.");
}

$payment = json_decode($response, true);


// CHECK PAYMENT DETAILS

if (
    !isset($payment['order_id']) ||
    $payment['order_id'] != $server_order_id ||
    $payment['amount'] != $_SESSION['razorpay_amount'] ||
    $payment['currency'] != 'INR' ||
    $payment['status'] != 'captured'
) {
    die("Payment is not captured. Please contact the administrator if money was deducted.");
}


// SAVE ORDER IN DATABASE

$total = $_SESSION['razorpay_total'];

mysqli_begin_transaction($conn);

try {

    $sql = "INSERT INTO orders
    (user_id, customer_name, email, phone, address, city, pincode,
    total_amount, razorpay_order_id, razorpay_payment_id,
    payment_status, order_status)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Paid', 'Pending')";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "issssssdss",
        $user_id,
        $details['customer_name'],
        $details['email'],
        $details['phone'],
        $details['address'],
        $details['city'],
        $details['pincode'],
        $total,
        $server_order_id,
        $payment_id
    );

    mysqli_stmt_execute($stmt);

    $order_id = mysqli_insert_id($conn);


    // SAVE ORDER ITEMS

    foreach ($_SESSION['cart'] as $product_id => $item) {

        $product_id = (int)$product_id;
        $quantity = (int)$item['quantity'];
        $price = (float)$item['price'];

        $item_sql = "INSERT INTO order_items
        (order_id, product_id, quantity, price)
        VALUES (?, ?, ?, ?)";

        $item_stmt = mysqli_prepare($conn, $item_sql);

        mysqli_stmt_bind_param(
            $item_stmt,
            "iiid",
            $order_id,
            $product_id,
            $quantity,
            $price
        );

        mysqli_stmt_execute($item_stmt);

    }


    mysqli_commit($conn);


    // EMPTY CART AFTER SUCCESSFUL PAYMENT

    unset($_SESSION['cart']);
    unset($_SESSION['checkout_details']);
    unset($_SESSION['razorpay_order_id']);
    unset($_SESSION['razorpay_amount']);
    unset($_SESSION['razorpay_total']);


    header("Location: my_orders.php");
    exit();


} catch (Exception $e) {

    mysqli_rollback($conn);

    die("Unable to save your order. Please contact the administrator.");

}

?>