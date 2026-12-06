<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include '../includes/db.php';

$message = "";


/* FETCH PRODUCTS FROM DATABASE */

$products = [];

$sql = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}


/* ADD TO CART */

if (isset($_POST['add_to_cart'])) {

    $product_id = (int) $_POST['product_id'];

    $sql = "SELECT * FROM products WHERE id = $product_id";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {

        $product = mysqli_fetch_assoc($result);

        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        if (isset($_SESSION['cart'][$product_id])) {

            $_SESSION['cart'][$product_id]['quantity']++;

        } else {

            $_SESSION['cart'][$product_id] = [
                "name" => $product['name'],
                "price" => $product['price'],
                "image" => $product['image'],
                "quantity" => 1
            ];

        }

        $message = $product['name'] . " added to your cart.";

    }
}


/* CART COUNT */

$cart_count = 0;

if (isset($_SESSION['cart'])) {

    foreach ($_SESSION['cart'] as $item) {

        $cart_count += $item['quantity'];

    }

}


include '../includes/header.php';

?>


<!-- PAGE BANNER -->

<section class="page-banner service-banner">

    <div class="container">

        <p class="small-heading">THE SKINCARE EXPERIENCE</p>

        <h1>Care Made Simple</h1>

        <p>
            Discover skincare essentials and organise your
            personal skincare journey.
        </p>

    </div>

</section>


<!-- SERVICE INTRO -->

<section class="section-padding">

    <div class="container">

        <div class="section-heading text-center">

            <p class="small-heading">WHAT WE OFFER</p>

            <h2>Everything in One <span>Personal Space.</span></h2>

            <p>
                From discovering skincare essentials to maintaining
                your daily skincare notes, keep everything together
                in one beautiful space.
            </p>

        </div>


        <div class="row g-4 mt-4">

            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <img src="../upload/routine.jpg"
                    alt="Skincare Routine">

                    <div class="service-card-content">

                        <span>01 / DAILY CARE</span>

                        <h3>Skincare Routine</h3>

                        <p>
                            Maintain your morning and evening
                            skincare routine.
                        </p>

                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <img src="../upload/pro.jpg"
                    alt="Skincare Products">

                    <div class="service-card-content">

                        <span>02 / YOUR COLLECTION</span>

                        <h3>Product Collection</h3>

                        <p>
                            Discover and organise your favourite
                            skincare essentials.
                        </p>

                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-6">

                <div class="service-card">

                    <img src="../upload/diary.jpg"
                    alt="Skincare Diary">

                    <div class="service-card-content">

                        <span>03 / PERSONAL NOTES</span>

                        <h3>Skin Diary</h3>

                        <p>
                            Record your daily skin condition and
                            personal skincare observations.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</section>


<!-- PRODUCT STORE -->

<section class="product-store-section section-padding">

    <div class="container">

        <div class="product-store-heading">

            <div>

                <p class="small-heading">THE SKINCARE COLLECTION</p>

                <h2>Find Your Daily <span>Essentials.</span></h2>

                <p>
                    Thoughtfully selected skincare essentials
                    for your everyday routine.
                </p>

            </div>


            <a href="cart.php" class="cart-button">

                View Cart

                <span>
                    <?php echo $cart_count; ?>
                </span>

            </a>

        </div>


        <!-- SUCCESS MESSAGE -->

        <?php if ($message != "") { ?>

            <div class="alert alert-success mt-4">

                <?php echo htmlspecialchars($message); ?>

            </div>

        <?php } ?>


        <!-- PRODUCT GRID -->

        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-5 g-4 mt-3">

            <?php foreach ($products as $product) { ?>

                <div class="col">

                    <div class="product-card">

                        <div class="product-image-box">

                            <img
                            src="../upload/<?php echo htmlspecialchars($product['image']); ?>"
                            alt="<?php echo htmlspecialchars($product['name']); ?>">

                            <span class="product-category">

                                <?php echo htmlspecialchars($product['category']); ?>

                            </span>

                        </div>


                        <div class="product-card-content">

                            <p class="product-small-text">

                                SKINCARE DIARY COLLECTION

                            </p>


                            <h3>

                                <?php echo htmlspecialchars($product['name']); ?>

                            </h3>


                            <div class="product-price">

                                ₹<?php echo number_format($product['price'], 2); ?>

                            </div>


                            <form method="POST">

                                <input
                                type="hidden"
                                name="product_id"
                                value="<?php echo $product['id']; ?>">

                                <button
                                type="submit"
                                name="add_to_cart"
                                class="add-cart-btn">

                                    Add to Cart

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            <?php } ?>


            <?php if (count($products) == 0) { ?>

                <div class="col-12">

                    <p class="text-center">
                        No products available right now.
                    </p>

                </div>

            <?php } ?>

        </div>

    </div>

</section>


<!-- FINAL CTA -->

<section class="final-section section-padding">

    <div class="container">

        <div class="final-box text-center">

            <p class="small-heading">
                YOUR SKINCARE JOURNEY STARTS HERE
            </p>

            <h2>
                A Little Care Can Make Every Day Better.
            </h2>

            <p>
                Explore our skincare collection and find
                essentials for your daily routine.
            </p>

            <a href="register.php" class="light-btn">

                Get Started

            </a>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>