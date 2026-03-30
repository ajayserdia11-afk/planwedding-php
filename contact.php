<?php include("common/top.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Us</title>
    <?php include("common/head.php"); ?>
</head>
<body>
<?php include("common/header.php"); ?>

<div class="container mt-5">
    <h2 class="mb-4">📞 Contact Us</h2>
    <form method="post" action="">
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Address</label>
            <textarea name="address" class="form-control" rows="2" required></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="5" required></textarea>
        </div>
        <button type="submit" name="send" class="btn btn-primary">Send Message</button>
    </form>

    <?php
    if(isset($_POST['send'])){
        $name    = $_POST['name'];
        $email   = $_POST['email'];
        $phone   = $_POST['phone'];
        $address = $_POST['address'];
        $message = $_POST['message'];

        // insert query
        $query = "INSERT INTO contact_table (name, email, phone, address, message) 
                  VALUES ('$name', '$email', '$phone', '$address', '$message')";
        if($conn->query($query)){
            echo "<div class='alert alert-success mt-3'>✅ Message Sent Successfully!</div>";
        } else {
            echo "<div class='alert alert-danger mt-3'>❌ Error: ".$conn->error."</div>";
        }
    }
    ?>
</div>

</body>
</html>
