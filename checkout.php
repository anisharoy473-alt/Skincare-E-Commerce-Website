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

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$total = 0;

foreach ($_SESSION['cart'] as $item) {
    $total += (float)$item['price'] * (int)$item['quantity'];
}

$total_paise = (int) round($total * 100);

$message = "";
$open_payment = false;


// CREATE RAZORPAY ORDER

if (isset($_POST['place_order'])) {

    $customer_name = trim($_POST['customer_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $pincode = trim($_POST['pincode']);

    if (
        empty($customer_name) ||
        empty($email) ||
        empty($phone) ||
        empty($address) ||
        empty($city) ||
        empty($pincode)
    ) {

        $message = "Please fill all delivery details.";

    } else {

        $_SESSION['checkout_details'] = [
            'customer_name' => $customer_name,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'city' => $city,
            'pincode' => $pincode
        ];

        $data = [
            'amount' => $total_paise,
            'currency' => 'INR',
            'receipt' => 'order_' . $user_id . '_' . time()
        ];

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, "https://api.razorpay.com/v1/orders");
        curl_setopt($ch, CURLOPT_USERPWD, $key_id . ":" . $key_secret);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json'
        ]);

        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curl_error = curl_error($ch);

        curl_close($ch);

        if ($response === false || $http_code != 200 && $http_code != 201) {

            $message = "Unable to create payment order. Please try again.";

        } else {

            $result = json_decode($response, true);

            if (!empty($result['id'])) {

                $_SESSION['razorpay_order_id'] = $result['id'];
                $_SESSION['razorpay_amount'] = $total_paise;
                $_SESSION['razorpay_total'] = $total;

                header("Location: checkout.php?pay=1");
                exit();

            } else {

                $message = "Payment order could not be created.";

            }

        }

    }

}


// CHECK IF PAYMENT WINDOW SHOULD OPEN

if (
    isset($_GET['pay']) &&
    isset($_SESSION['razorpay_order_id']) &&
    isset($_SESSION['checkout_details'])
) {

    $open_payment = true;

}


// USE SAVED DELIVERY DETAILS

$details = $_SESSION['checkout_details'] ?? [];

include '../includes/header.php';

?>


<section class="section-padding">

    <div class="container">

        <div class="section-heading text-center">

            <p class="small-heading">ALMOST THERE</p>

            <h2>Complete Your <span>Order.</span></h2>

            <p>
                Enter your delivery details and review your skincare collection.
            </p>

        </div>


        <?php if ($message != "") { ?>

            <div class="alert alert-danger mt-4">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <?php if ($open_payment) { ?>

            <!-- PAYMENT SECTION -->

            <div class="text-center mt-5">

                <h3>Your Order Summary</h3>

                <h2 class="mt-3">
                    ₹<?php echo number_format($total, 2); ?>
                </h2>

                <p>Complete your payment using Razorpay.</p>

                <button type="button" id="payButton" class="main-btn">
                    Pay Now
                </button>

            </div>


        <?php } else { ?>


            <div class="row mt-5 g-5">


                <!-- CUSTOMER DETAILS -->

                <div class="col-lg-7">

                    <h3>Delivery Information</h3>

                    <form method="POST" action="checkout.php">

                        <div class="mb-3">

                            <label class="form-label">Full Name</label>

                            <input
                            type="text"
                            name="customer_name"
                            class="form-control"
                            value="<?php echo htmlspecialchars($details['customer_name'] ?? $_SESSION['user_name'] ?? ''); ?>"
                            required>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">Email Address</label>

                            <input
                            type="email"
                            name="email"
                            class="form-control"
                            value="<?php echo htmlspecialchars($details['email'] ?? $_SESSION['user_email'] ?? ''); ?>"
                            required>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">Phone Number</label>

                            <input
                            type="tel"
                            name="phone"
                            class="form-control"
                            value="<?php echo htmlspecialchars($details['phone'] ?? ''); ?>"
                            maxlength="15"
                            required>

                        </div>


                        <div class="mb-3">

                            <label class="form-label">Delivery Address</label>

                            <textarea
                            name="address"
                            class="form-control"
                            rows="3"
                            required><?php echo htmlspecialchars($details['address'] ?? ''); ?></textarea>

                        </div>


                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">City</label>

                                <input
                                type="text"
                                name="city"
                                class="form-control"
                                value="<?php echo htmlspecialchars($details['city'] ?? ''); ?>"
                                required>

                            </div>


                            <div class="col-md-6 mb-3">

                                <label class="form-label">PIN Code</label>

                                <input
                                type="text"
                                name="pincode"
                                class="form-control"
                                value="<?php echo htmlspecialchars($details['pincode'] ?? ''); ?>"
                                maxlength="10"
                                required>

                            </div>

                        </div>


                        <button
                        type="submit"
                        name="place_order"
                        class="main-btn mt-3">

                            Continue to Payment

                        </button>

                    </form>

                </div>


                <!-- ORDER SUMMARY -->

                <div class="col-lg-5">

                    <div class="p-4 border rounded">

                        <h3 class="mb-4">Your Order Summary</h3>


                        <?php foreach ($_SESSION['cart'] as $item) { ?>

                            <div class="d-flex justify-content-between mb-3">

                                <div>

                                    <strong>
                                        <?php echo htmlspecialchars($item['name']); ?>
                                    </strong>

                                    <p class="mb-0">
                                        Quantity: <?php echo (int)$item['quantity']; ?>
                                    </p>

                                </div>

                                <div>

                                    ₹<?php echo number_format(
                                        (float)$item['price'] * (int)$item['quantity'],
                                        2
                                    ); ?>

                                </div>

                            </div>

                            <hr>

                        <?php } ?>


                        <div class="d-flex justify-content-between">

                            <h4>Total Amount</h4>

                            <h4>
                                ₹<?php echo number_format($total, 2); ?>
                            </h4>

                        </div>

                    </div>

                </div>


            </div>


        <?php } ?>

    </div>

</section>


<?php if ($open_payment) { ?>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>

        var options = {

            "key": <?php echo json_encode($key_id); ?>,

            "amount": <?php echo (int)$_SESSION['razorpay_amount']; ?>,

            "currency": "INR",

            "name": "SkinCare Diary",

            "description": "Skincare Products",

            "order_id": <?php echo json_encode($_SESSION['razorpay_order_id']); ?>,

            "prefill": {

                "name": <?php echo json_encode($details['customer_name']); ?>,

                "email": <?php echo json_encode($details['email']); ?>,

                "contact": <?php echo json_encode($details['phone']); ?>

            },

            "handler": function (response) {

                var form = document.createElement("form");

                form.method = "POST";
                form.action = "verify_payment.php";

                var fields = {

                    razorpay_payment_id: response.razorpay_payment_id,

                    razorpay_order_id: response.razorpay_order_id,

                    razorpay_signature: response.razorpay_signature

                };

                for (var key in fields) {

                    var input = document.createElement("input");

                    input.type = "hidden";
                    input.name = key;
                    input.value = fields[key];

                    form.appendChild(input);

                }

                document.body.appendChild(form);

                form.submit();

            },

            "theme": {
                "color": "#8b6f55"
            }

        };


        var rzp = new Razorpay(options);


        rzp.on('payment.failed', function (response) {

            alert("Payment failed. Please try again.");

        });


        document.getElementById("payButton").onclick = function (e) {

            rzp.open();

            e.preventDefault();

        };


        // OPEN PAYMENT WINDOW AUTOMATICALLY

        window.onload = function () {

            rzp.open();

        };

    </script>

<?php } ?>


<?php include '../includes/footer.php'; ?>