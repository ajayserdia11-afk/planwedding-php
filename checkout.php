<?php
include("common/top.php");

if (!isset($_SESSION['user_id'])) {
    header("location: customer.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- User Addresses ---
$user_sql = "SELECT address_id, fullname, phone_no, address, email 
             FROM address WHERE user_id='$user_id'";
$user_result = $conn->query($user_sql);

// --- Cart Details ---
$sql = "SELECT c.*, p.product_name, p.product_price, p.product_img 
        FROM cart c 
        JOIN product_table p ON c.product_id = p.product_id 
        WHERE c.user_id = '$user_id'";
$result = $conn->query($sql);

$cart_items = [];
$grand_total = 0;

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cart_items[] = $row;
        $grand_total += $row['product_price']; // simple rakha (quantity handle nahi kiya)
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <h2 class="mb-4 text-center">🛍 Checkout</h2>
    <div class="row">

        <!-- Left: User Addresses -->
        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">👤 Select Delivery Address</h5>
                    <a href="add_address.php" class="btn btn-sm btn-primary">➕ Add New Address</a>

                </div>

                <?php if ($user_result && $user_result->num_rows > 0) { 
                    while ($user = $user_result->fetch_assoc()) { ?>
                        <div class="border rounded p-3 mb-3">
                            <p><strong>Name:</strong> <?= htmlspecialchars($user['fullname']); ?></p>
                            <p><strong>Phone:</strong> <?= htmlspecialchars($user['phone_no']); ?></p>
                            <p><strong>Address:</strong> <?= htmlspecialchars($user['address']); ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>

                            <form method="post" action="place_order.php">
                                <input type="hidden" name="address_id" value="<?= $user['address_id']; ?>">
                                <button type="submit" class="btn btn-success w-100">✅ Place Order</button>
                            </form>

                            <form action="delete_address.php" method="POST" omsubmit="return confirm (' Are you sureyou want to delete this address');">
                                <input type="hidden" name="address_id" id="" value="<?= $user['address_id']; ?>">
                                <button type="submit" class="btn btn-danger w-100 mt-3">🗑 Delete Address</button>
                            </form>
                        </div>
                <?php } } else { ?>
                    <div class="alert alert-warning">No address found. Please add your details.</div>
                <?php } ?>
            </div>
        </div>

        <!-- Right: Order Details -->
        <div class="col-md-6">
            <div class="card shadow-sm p-3">
                <h5 class="mb-3">🛒 Order Summary</h5>
                <?php if (!empty($cart_items)) { ?>
                    <ul class="list-group mb-3">
                        <?php foreach ($cart_items as $item) { ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <img src="assets/images/<?= $item['product_img']; ?>" width="50">
                                    <?= htmlspecialchars($item['product_name']); ?>
                                </div>
                                <span>₹<?= number_format($item['product_price'], 2); ?></span>
                            </li>
                        <?php } ?>
                        <li class="list-group-item d-flex justify-content-between fw-bold">
                            <span>Total:</span>
                            <span>₹<?= number_format($grand_total, 2); ?></span>
                        </li>
                    </ul>
                <?php } else { ?>
                    <div class="alert alert-warning">Your cart is empty.</div>
                <?php } ?>
            </div>
        </div>

    </div>
</div>
</body>
</html>
