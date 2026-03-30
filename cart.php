<?php
include("common/top.php");

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("location: customer.php");
    exit();
}

$user_id = $_SESSION['user_id'];



// --- Add to cart ---
if (isset($_POST['add_to_cart'])) {
    $product_id = intval($_POST['product_id']);
    $prod_result = $conn->query("SELECT product_name, product_img, description FROM product_table WHERE product_id='$product_id'");
    if(!$prod_result){
        die("Error fetching product: " . $conn->error);
    }
    if($prod_result->num_rows > 0){
        $prod = $prod_result->fetch_assoc();
        $product_name = $conn->real_escape_string($prod['product_name']);
        $product_img = $conn->real_escape_string($prod['product_img']);
        $description = $conn->real_escape_string($prod['description']);

    // Check if already in cart
    $check = $conn->query("SELECT * FROM cart WHERE user_id='$user_id' AND product_id='$product_id'");
    if(!$check){
        die("Error checking cart: " . $conn->error);
    }
    if ($check->num_rows == 0) { 
       $insert = $conn->query("INSERT INTO cart (user_id, product_id, product_name, product_img, description) VALUES ('$user_id', '$product_id', '$product_name', '$product_img', '$description')");
       if(!$insert){
        die("error inserting into cart: " .$conn->error);
       }
    }
}else{
    die("product not found");
}

    header("Location: cart.php");
    exit();
}

// --- Fetch cart items ---
$sql = "SELECT c.cart_id, p.product_id, p.product_name, p.product_img, p.description, 
        p.product_price, ct.category_name
        FROM cart c
        INNER JOIN product_table p ON c.product_id = p.product_id
        INNER JOIN category_table ct ON p.category_id = ct.category_id
        WHERE c.user_id = '$user_id'";

$cart_items = [];
$total = 0.0;
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $total += floatval($row['product_price']); // ensures numeric sum
    }
}

// --- Remove item ---
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM cart WHERE cart_id='$id'");
    header("Location: cart.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>🛒 My Cart</h2>
        <a href="decoration.php" class="btn btn-primary">⬅ Continue Shopping</a>
    </div>

    <?php if (!empty($cart_items)) { ?>
        <table class="table table-bordered shadow-sm">
            <thead class="table-dark">
                <tr>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Product</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart_items as $item) { ?>
                    <tr>
                        <td><img src="assets/images/<?= htmlspecialchars($item['product_img']); ?>" width="80"></td>
                        <td><?= htmlspecialchars($item['category_name']); ?></td>
                        <td><?= htmlspecialchars($item['product_name']); ?></td>
                        <td><?= htmlspecialchars($item['description']); ?></td>
                        <td>₹<?= number_format(floatval($item['product_price']), 2); ?></td>
                        <td>
                            <a href="cart.php?delete=<?= $item['cart_id']; ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure to remove this item?');">
                               ❌ Remove
                            </a>
                        </td>
                    </tr>
                <?php } ?>
                <tr class="table-secondary fw-bold">
                    <td colspan="4" class="text-end">Total</td>
                    <td colspan="2">₹<?= number_format($total, 2); ?></td>
                </tr>
            </tbody>
        </table>

        <div class="mt-3 text-end">
            <a href="checkout.php" class="btn btn-success btn-lg">✅ Proceed to Checkout</a>
        </div>
        
    <?php } else { ?>
        <div class="alert alert-warning">Your cart is empty!</div>
    <?php } ?>

</div>
</body>
</html>
