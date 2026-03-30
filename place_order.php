<?php
include("common/top.php");

if (!isset($_SESSION['user_id'])) {
    header("location: customer.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Agar address_id nahi mila to redirect
if (!isset($_POST['address_id'])) {
    header("location: checkout.php");
    exit();
}

$address_id = $_POST['address_id'];

// ---- Cart Items ----
$sql = "SELECT c.*, p.product_name, p.product_price 
        FROM cart c 
        JOIN product_table p ON c.product_id = p.product_id 
        WHERE c.user_id = '$user_id'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "<script>alert('Cart is empty!'); window.location='checkout.php';</script>";
    exit();
}

$grand_total = 0;
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
    $grand_total += $row['product_price']; // simple rakha (qty handle nahi kiya)
}

// ---- Save Order ----
$order_sql = "INSERT INTO order_table (user_id, address_id, grand_total, created_on) 
              VALUES ('$user_id', '$address_id', '$grand_total', NOW())";

if ($conn->query($order_sql)) {
    $order_id = $conn->insert_id;

    // ---- Save Order Items ----
    foreach ($items as $item) {
        $pid = $item['product_id'];
        $qty = 1; // simple (agar qty chahiye to cart me qty column use karo)
        $oi_sql = "INSERT INTO order_item (order_id, product_id, qty) 
                   VALUES ('$order_id', '$pid', '$qty')";
        $conn->query($oi_sql);
    }

    // ---- Clear Cart ----
    $conn->query("DELETE FROM cart WHERE user_id='$user_id'");

    echo "<script>alert('✅ Order placed successfully!'); window.location='my_orders.php';</script>";
    exit();
} else {
    echo "<script>alert('❌ Something went wrong!'); window.location='checkout.php';</script>";
    exit();
}
?>
