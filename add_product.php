<?php

include '../includes/db.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// CHECK ADMIN

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

$message = "";

if (isset($_POST['add_product'])) {

    $name = trim($_POST['name']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $price = $_POST['price'];
    $stock = $_POST['stock'];

    // IMAGE UPLOAD

    $image = $_FILES['image']['name'];
    $temp_image = $_FILES['image']['tmp_name'];

    $image_path = "../upload/" . basename($image);

    if (move_uploaded_file($temp_image, $image_path)) {

        $sql = "INSERT INTO products
                (name, category, description, price, image, stock)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sssdsi",
            $name,
            $category,
            $description,
            $price,
            $image,
            $stock
        );

        if (mysqli_stmt_execute($stmt)) {

            $message = "Product added successfully!";

        } else {

            $message = "Unable to add product.";

        }

    } else {

        $message = "Image upload failed.";

    }

}

include '../includes/header.php';

?>


<section class="dashboard-section section-padding">

    <div class="container">

        <h1>Add New Product</h1>

        <p>Add skincare products to your website.</p>

        <?php if ($message != "") { ?>

            <div class="alert alert-info">
                <?php echo htmlspecialchars($message); ?>
            </div>

        <?php } ?>


        <div class="admin-table-box p-4">

            <form method="POST" enctype="multipart/form-data">

                <div class="mb-3">

                    <label>Product Name</label>

                    <input type="text"
                    name="name"
                    class="form-control"
                    required>

                </div>


                <div class="mb-3">

                    <label>Category</label>

                    <input type="text"
                    name="category"
                    class="form-control"
                    placeholder="Example: Cleanser, Serum, Moisturizer"
                    required>

                </div>


                <div class="mb-3">

                    <label>Description</label>

                    <textarea name="description"
                    class="form-control"
                    rows="4"
                    required></textarea>

                </div>


                <div class="mb-3">

                    <label>Price (₹)</label>

                    <input type="number"
                    name="price"
                    class="form-control"
                    step="0.01"
                    min="0.01"
                    required>

                </div>


                <div class="mb-3">

                    <label>Available Stock</label>

                    <input type="number"
                    name="stock"
                    class="form-control"
                    min="0"
                    required>

                </div>


                <div class="mb-4">

                    <label>Product Image</label>

                    <input type="file"
                    name="image"
                    class="form-control"
                    accept="image/jpeg,image/png,image/webp"
                    required>

                </div>


                <button type="submit"
                name="add_product"
                class="main-btn">

                    Add Product

                </button>


                <a href="admin_dashboard.php" class="btn btn-secondary">
                    Back to Dashboard
                </a>

            </form>

        </div>

    </div>

</section>


<?php include '../includes/footer.php'; ?>
