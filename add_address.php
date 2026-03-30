<?php include ("common/top.php");?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Address</title>
    <?php include ("common/head.php");?>
</head>
<body class="bg-light">
    <?php include ("common/header.php");?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm p-4">
                    <h4 class="mb-3">➕ Add New Address</h4>

                    <?php
                        $message="";

                        

                        if(isset($_POST['save_address'])){
                            $fullname = $_POST['fullname'];
                            $phone_no = $_POST['phone_no'];
                            $address = $_POST['address'];
                            $email = $_POST['email'];

                            if(isset($_SESSION['user_id'])){
                                $user_id = $_SESSION['user_id'];
                            } else {
                                $user_id = 0; // agar login hi nahi hai
                            }   

                            // insert query
                            $query = "INSERT INTO address (user_id, fullname, phone_no, address, email) 
                                      VALUES('$user_id', '$fullname','$phone_no', '$address', '$email')";
                            
                            if($conn->query($query)){
                                $message = "<div class='alert alert-success'>✅ Address added successfully!</div>";
                                        echo "<script>
                                        setTimeout(function(){ window.location.href='checkout.php'; }, 1000);
                                        </script>";
                            }else{
                                $message="<div class='alert alert-danger'>❌ Error: " . $conn->error ."</div>"; 
                            }

                        }
                    ?>
                    <?= $message; ?>
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label for="" class="form-label">Full Name</label>
                                <input type="text" name="fullname" id="" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Phone Number</label>
                                <input type="text" name="phone_no" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="" class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <button type="submit" name="save_address" class="btn btn-primary w-100">💾 Save Address</button>
                            
                            <a href="checkout.php">
                                <button type="submit" name="" class="btn btn-secondary mt-2 w-100">Back</button>
                            </a>
                        </form>

                </div>
            </div>
        </div>
    </div>
</body>
</html>