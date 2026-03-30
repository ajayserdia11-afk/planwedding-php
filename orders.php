<?php
include("common/top.php");

if (!isset($_SESSION['user_id'])) {
    header("location: customer.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- Fetch Orders with Items ---
$sql = "SELECT o.order_id, o.created_on, o.grand_total, 
               a.fullname, a.address, a.phone_no, a.email
        FROM order_table o
        JOIN address a ON o.address_id = a.address_id
        WHERE o.user_id = '$user_id'
        ORDER BY o.created_on DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <!-- <h2 class="mb-4 text-center">📦 My Orders</h2> -->

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>📦 My Orders</h2>
        <a href="decoration.php" class="btn btn-primary">⬅ Continue Shopping</a>
    </div>
    <?php if ($result && $result->num_rows > 0) { ?>
        <?php while ($order = $result->fetch_assoc()) { ?>
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-dark text-white">
                    <strong>Order #<?= $order['order_id']; ?></strong> 
                    <span class="float-end"><?= $order['created_on']; ?></span>
                </div>
                <div class="card-body">
                    <h6>Delivery Details:</h6>
                    <p class="mb-1"><strong><?= htmlspecialchars($order['fullname']); ?></strong></p>
                    <p class="mb-1"><?= htmlspecialchars($order['address']); ?></p>
                    <p class="mb-1">📞 <?= htmlspecialchars($order['phone_no']); ?> | ✉️ <?= htmlspecialchars($order['email']); ?></p>
                    <hr>
                    <h6>Ordered Items:</h6>
                    <ul class="list-group mb-3">
                        <?php
                        $order_id = $order['order_id'];
                        $sqlItems = "SELECT oi.qty, p.product_name, p.product_price, p.product_img
                                     FROM order_item oi
                                     JOIN product_table p ON oi.product_id = p.product_id
                                     WHERE oi.order_id = '$order_id'";
                        $itemsResult = $conn->query($sqlItems);

                        if ($itemsResult && $itemsResult->num_rows > 0) {
                            while ($item = $itemsResult->fetch_assoc()) { ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <img src="assets/images/<?= $item['product_img']; ?>" width="50" class="me-2">
                                        <?= htmlspecialchars($item['product_name']); ?> 
                                        <small class="text-muted">(x<?= $item['qty']; ?>)</small>
                                    </div>
                                    <span>₹<?= number_format($item['product_price'] * $item['qty'], 2); ?></span>
                                </li>
                            <?php }
                        } ?>
                    </ul>
                    <div class="fw-bold text-end">
                        Total: ₹<?= number_format($order['grand_total'], 2); ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    <?php } else { ?>
        <div class="alert alert-warning">😢 You haven’t placed any orders yet.</div>
    <?php } ?>
</div>
</body>
</html>
