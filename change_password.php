    <?php
include("common/top.php"); // yaha pe session + db connection hoga

// Agar user login nahi hai to redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: customer.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$message = "";

// Form submit hua?
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $old = $_POST['old'];
    $new = $_POST['new'];
    $confirm = $_POST['confirm'];

    // 1. Old password check karo
    $q = "SELECT password FROM users WHERE user_id = $user_id";
    $res = $conn->query($q);
    $row = $res->fetch_assoc();

    if (!$row) {
        $message = "<div class='alert alert-danger'>❌ User not found.</div>";
    } elseif ($row['password'] !== $old) {   // ⚠️ Agar plain password use kar rahe ho
        $message = "<div class='alert alert-danger'>❌ Old password is incorrect.</div>";
    } elseif ($new !== $confirm) {
        $message = "<div class='alert alert-warning'>⚠️ New Password & Confirm Password do not match.</div>";
    } else {
        // 2. Update new password
        $uq = "UPDATE users SET password = '$new' WHERE user_id = $user_id";
        if ($conn->query($uq)) {
            $message = "<div class='alert alert-success'>✅ Password updated successfully.</div>";
        } else {
            $message = "<div class='alert alert-danger'>❌ Error: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Change Password</title>
    <?php include("common/head.php"); ?>
</head>
<body>
<?php include("common/header.php"); ?>

<div class="container mt-5">
    <div class="col-md-6 mx-auto">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">🔑 Change Password</h5>
            </div>
            <div class="card-body">
                <?= $message ?>
                <form method="post">
                    <input type="password" name="old" class="form-control mb-3" placeholder="Current Password" required>
                    <input type="password" name="new" class="form-control mb-3" placeholder="New Password" required>
                    <input type="password" name="confirm" class="form-control mb-3" placeholder="Confirm Password" required>
                    <button class="btn btn-success">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
