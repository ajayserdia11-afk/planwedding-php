<?php
include("common/top.php"); 
include("common/head.php"); 
include("common/header.php");

if (isset($_GET['product_id'])) {
    $product_id = $_GET['product_id'];

    $sql = "SELECT p.product_id, p.product_name, p.product_img, p.description, p.product_price, ct.category_name
            FROM product_table p
            INNER JOIN category_table ct ON p.category_id = ct.category_id
            WHERE p.product_id = '$product_id'";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
    } else {
        echo "<h2 class='text-center mt-5'>❌ Product Not Found</h2>";
        exit;
    }
} else {
    echo "<h2 class='text-center mt-5'>❌ Invalid Request</h2>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $row['product_name']; ?> - Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <div class="row">
        <!-- Image -->
        <div class="col-lg-6 col-md-12 text-center p-4">
            <img src="assets/images/<?php echo $row['product_img']; ?>" 
                 alt="<?php echo $row['product_name']; ?>" 
                 class="img-fluid shadow-lg rounded p-4" 
                 style="max-height:400px;" width="100%">
        </div>

        <!-- Details -->
        <div class="col-lg-6 col-md-12 d-flex flex-column justify-content-center text-center">
            <h5 class="text-secondary">Category: <?php echo $row['category_name']; ?></h5>
            <h2 class="text-primary"><?php echo $row['product_name']; ?></h2>
            <h4 class="text-success">Price: ₹<?php echo $row['product_price']; ?></h4>
            <p class="fs-5"><?php echo $row['description']; ?></p>

            <div class="mt-4">
                <form method="post" action="cart.php">
                    <input type="hidden" name="product_id" value="<?php echo $row['product_id']; ?>">

                    <button type="submit" name="add_to_cart" 
                            class="btn btn-lg me-2 btn-primary" 
                            style="border-radius:30px;">
                        🛒 Add to Cart
                    </button>
                </form>

                <a href="decoration.php" class="btn btn-outline-secondary btn-lg mt-2" style="border-radius:30px;">
                    ⬅ Back to Products
                </a>
            </div>
        </div>
    </div>
</div>
<?php include("common/footer.php"); ?>
</body>
</html>
