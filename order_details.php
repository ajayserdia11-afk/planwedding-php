<?php
include("common/top.php");
include("common/head.php");
include("common/header.php");

// agar order_id pass nahi hua
if(!isset($_GET['order_id'])){
    die("<div class='alert alert-danger'>❌ Invalid Request</div>");
}

$order_id = intval($_GET['order_id']);

// ---- Order basic info ----
$query = "
    SELECT 
        o.order_id,
        o.created_on,
        u.username,
        u.email,
        u.phone_no,
        a.address
    FROM order_table o
    INNER JOIN users u ON o.user_id = u.user_id
    INNER JOIN address a ON o.address_id = a.address_id
    WHERE o.order_id = $order_id
";
$order = $conn->query($query)->fetch_assoc();

// ---- Order items ----
$item_query = "
    SELECT 
        p.product_name,
        p.product_img,
        p.product_price,
        oi.qty,
        (oi.qty * p.product_price) AS subtotal
    FROM order_item oi
    INNER JOIN product_table p ON oi.product_id = p.product_id
    WHERE oi.order_id = $order_id
";
$items = $conn->query($item_query);

// grand total nikalna
$grand_total = 0;
while($row = $items->fetch_assoc()){
    $grand_total += $row['subtotal'];
    $order_items[] = $row;
}
?>

<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header bg-primary text-white rounded-top-4">
            <h3 class="mb-0">🧾 Order Details (#<?= $order['order_id'] ?>)</h3>
        </div>
        <div class="card-body">

            <!-- Order Basic Info -->
            <h5 class="mb-3">📌 Order Information</h5>
            <ul class="list-group mb-4">
                <li class="list-group-item"><strong>Order ID:</strong> <?= $order['order_id'] ?></li>
                <li class="list-group-item"><strong>Date:</strong> <?= date("d M Y h:i A", strtotime($order['created_on'])) ?></li>
                <li class="list-group-item"><strong>Customer:</strong> <?= $order['username'] ?> (<?= $order['email'] ?>, <?= $order['phone_no'] ?>)</li>
                <li class="list-group-item"><strong>Address:</strong> <?= $order['address'] ?></li>
            </ul>

            <!-- Order Items -->
            <h5 class="mb-3">📦 Products</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Image</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Qty</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($order_items as $item) { ?>
                        <tr>
                            <td>
                                <img src="assets/images/<?= $item['product_img'] ?>" alt="" width="60" class="rounded">
                            </td>
                            <td><?= $item['product_name'] ?></td>
                            <td>₹<?= number_format($item['product_price'], 2) ?></td>
                            <td><?= $item['qty'] ?></td>
                            <td><strong>₹<?= number_format($item['subtotal'], 2) ?></strong></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <!-- Totals -->
            <div class="text-end mt-3">
                <h4><strong>Total: ₹<?= number_format($grand_total, 2) ?></strong></h4>
            </div>

            <!-- Back button -->
            <div class="mt-3">
                <a href="profile.php?page=orders" class="btn btn-secondary">⬅ Back to Orders</a>
            </div>
        </div>
    </div>
</div>
