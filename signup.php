<?php include("common/top.php")?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Signup</title>
    <?php include ("common/head.php")?>
</head>
<body class="bg-light">

<?php
$message = "";

if(isset($_POST['username']))   // form submit hua ya nahi check
{
    extract($_POST);   // form ke saare inputs variables me aa jayenge

  

    $sql = "INSERT INTO users (full_name, username, password, email, address, phone_no) 
            VALUES ('$full_name', '$username', '$password', '$email', '$address', '$phone_no')";

    if($conn->query($sql)){
       // session me message dal ke redirect
       session_start();
       $_SESSION['signup_message'] = "✅ User Saved Successfully!";
       header("Location: signup.php");
       exit();
    } else {
        session_start();
        $_SESSION['signup_message']=  "❌ Error: " .$conn->error;
        header("Location:signup.php");
        exit();
    }
    
}
if(isset($_SESSION['signup_message'])){
    $message = $_SESSION['signup_message'];
    unset($_SESSION['signup_message']); // ek hi baar show hoga
}
?>


<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg p-4 rounded-4">
                <h2 class="text-center mb-4">User Sign Up</h2>
                <?php if(!empty($message)) { ?>
                    <div class="alert alert-info text-center">
                        <?= $message ?>
                    </div>
                <?php } ?>
                <form action="signup.php" method="POST">
                    
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Addres</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_no" class="form-control">
                    </div>
                    
                    <button type="submit" name="signup" class="btn btn-primary w-100">Sign Up</button>
                    <a href="customer.php" class="btn btn-success w-100 mt-3">Login</a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>
