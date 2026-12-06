<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db.php';


// REMOVE PRODUCT

if (isset($_GET['remove'])) {

    $id = (int) $_GET['remove'];

    if (isset($_SESSION['cart'][$id])) {
        unset($_SESSION['cart'][$id]);
    }

    header("Location: cart.php");
    exit();

}


// UPDATE CART QUANTITY

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_cart'])) {

    if (isset($_POST['quantity']) && is_array($_POST['quantity'])) {

        foreach ($_POST['quantity'] as $id => $quantity) {

            $id = (int) $id;
            $quantity = (int) $quantity;

            if (isset($_SESSION['cart'][$id])) {

                if ($quantity > 0) {

                    $_SESSION['cart'][$id]['quantity'] = $quantity;

                } else {

                    unset($_SESSION['cart'][$id]);

                }

            }

        }

    }

    header("Location: cart.php");
    exit();

}


// CALCULATE SUBTOTAL AND TOTAL

$total = 0;

if (!empty($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $id => $item) {

        $price = (float) $item['price'];
        $quantity = (int) $item['quantity'];

        $_SESSION['cart'][$id]['quantity'] = $quantity;

        $subtotal = $price * $quantity;

        $total = $total + $subtotal;

    }

}


include '../includes/header.php';

?>


<section class="section-padding">

    <div class="container">

        <div class="section-heading text-center">

            <p class="small-heading">YOUR COLLECTION</p>

            <h2>Your Shopping <span>Cart</span></h2>

            <p>Review your skincare essentials before checkout.</p>

        </div>


        <?php if (!empty($_SESSION['cart'])) { ?>


            <form method="POST" action="cart.php">

                <div class="table-responsive mt-5">

                    <table class="table table-bordered text-center align-middle">

                        <thead>

                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th>Remove</th>
                            </tr>

                        </thead>


                        <tbody>

                            <?php foreach ($_SESSION['cart'] as $id => $item) { ?>

                                <?php

                                $price = (float) $item['price'];
                                $quantity = (int) $item['quantity'];

                                $subtotal = $price * $quantity;

                                ?>

                                <tr>

                                    <!-- PRODUCT -->

                                    <td>

                                        <img
                                        src="../upload/<?php echo htmlspecialchars($item['image']); ?>"
                                        width="70"
                                        height="70"
                                        style="object-fit: cover;"
                                        alt="Product">

                                        <br>

                                        <?php echo htmlspecialchars($item['name']); ?>

                                    </td>


                                    <!-- PRICE -->

                                    <td>

                                        ₹<?php echo number_format($price, 2); ?>

                                    </td>


                                    <!-- QUANTITY -->

                                    <td>

                                        <input
                                        type="number"
                                        name="quantity[<?php echo $id; ?>]"
                                        value="<?php echo $quantity; ?>"
                                        min="1"
                                        class="form-control"
                                        style="width: 80px; margin: auto;">

                                    </td>


                                    <!-- SUBTOTAL -->

                                    <td>

                                        ₹<?php echo number_format($subtotal, 2); ?>

                                    </td>


                                    <!-- REMOVE -->

                                    <td>

                                        <a
                                        href="cart.php?remove=<?php echo $id; ?>"
                                        class="btn btn-danger"
                                        onclick="return confirm('Remove this product?');">

                                            Remove

                                        </a>

                                    </td>

                                </tr>

                            <?php } ?>

                        </tbody>

                    </table>

                </div>


                <!-- UPDATE BUTTON -->

                <button
                type="submit"
                name="update_cart"
                value="1"
                class="main-btn">

                    Update Cart

                </button>

            </form>


            <!-- TOTAL -->

            <div class="text-end mt-5">

                <h3>

                    Total: ₹<?php echo number_format($total, 2); ?>

                </h3>

                <br>

                <a href="service.php" class="btn btn-secondary">

                    Continue Shopping

                </a>

                <a href="checkout.php" class="main-btn">

                    Proceed to Checkout

                </a>

            </div>


        <?php } else { ?>


            <div class="text-center mt-5">

                <h3>Your cart is empty.</h3>

                <p>Explore our skincare collection and find your essentials.</p>

                <a href="service.php" class="main-btn">

                    Explore Products

                </a>

            </div>


        <?php } ?>

    </div>

</section>


<?php include '../includes/footer.php'; ?>