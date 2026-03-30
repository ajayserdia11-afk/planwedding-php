<?php
include("common/top.php");  // DB connection + session_start()

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepared Statement for security
    $stmt = $conn->prepare("SELECT user_id, username, password FROM users WHERE username = ? and password = ? LIMIT 1");
    $stmt->bind_param("ss", $username,$password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Password check (assuming you used password_hash() when saving password)
        if ($password === $row['password']) {
            // ✅ Save session
            $_SESSION['user_id']  = $row['user_id'];         // main user id
            $_SESSION['username'] = $row['username'];   // optional

            header("Location: index.php");
            exit();
        } else {
            $error = "❌ Invalid password!";
        }
    } else {
        $error = "❌ Invalid username!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <?php include("common/head.php"); ?>
</head>
<body>
    <div class="login-box">
        <h2>Login</h2>
        
        <?php if (!empty($error)) { ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php } ?>

        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" placeholder="Enter Username" required>
            </div> 

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter Password" required>
            </div>

            <button type="submit" class="btn btn-custom w-100">Login</button>
        </form>

        <a href="signup.php" class="btn btn-secondary-custom w-100 mt-2">Sign Up</a>
    </div>
</body>
</html>
