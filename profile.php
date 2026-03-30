<?php 
include("common/top.php");
include("common/head.php");
include("common/header.php");

if(!isset($_SESSION['user_id'])){
    header("Location: customer.php");
    exit();
}
$user_id = $_SESSION['user_id'];

//logout handel
if(isset($_GET['page']) && $_GET['page']=='logout'){
    session_unset();
    session_destroy();
    header("Location: customer.php");
    exit();
}

// user details

$q = "SELECT full_name, username, email, phone_no, address FROM users WHERE user_id=$user_id";
$r=$conn->query($q);
$user= $r->fetch_assoc();

// konsa page khula h
$page = $_GET['page'] ?? 'profile';

//====password change code ====
$msg = "";
if(isset($_POST['change_pass'])){
    $old   = $_POST['old'];
    $new   = $_POST['new'];
    $confirm = $_POST['confirm'];

    // current password nikaal lo 

    $check = $conn->query("SELECT password FROM users WHERE user_id=$user_id");
    $row   = $check->fetch_assoc();

    if($row['password'] != $old){
        $msg= "<div class='alert alert-danger'>❌ Current password galat hai.</div>";
    } elseif($new !=$confirm){
        $msg = "<div class='alert alert-warning'>⚠️ New aur Confirm password same hone chahiye.</div>";
    } else{
        // password update karo
        $conn->query("UPDATE users SET password='$new' WHERE user_id=$user_id");
        $msg = "<div class='alert alert-success'>✅ Password successfully updated.</div>";
    }
}

?>
<div class="container mt-5">
    <div class="row">

        <!-- sidebar-->
        <div class="col-md-4 mb-3">
            <div class="list-group">
                <a href="profile.php?page=profile" class="list-group-item <?= ($page=='profile') ? 'active' : '' ?>">Profile</a>
                <a href="profile.php?page=orders" class="list-group-item <?= ($page=='orders') ? 'active' : '' ?>">Orders</a>
                <a href="profile.php?page=change" class="list-group-item <?= ($page=='change') ? 'active' : '' ?>">Change Password</a>
                <a href="profile.php?page=logout" class="list-group-item text-danger">Logout</a>
            </div>
        </div>
        <!-- Content -->
         <div class="col-md-8">
            <?php if($page=='profile'){?>
                    <h4 class="pb-2">My Profile</h4>
                    <p><b>Full Name: </b><?= $user['full_name']?></p>
                    <p><b>User Name: </b><?= $user['username']?></p>
                    <p><b>Email : </b><?= $user['email']?></p>
                    <p><b>Phone: </b><?= $user['phone_no']?></p>
                    <p><b>Address: </b><?= $user['address']?></p>

                <?php   } elseif($page=='orders'){?>
                    <h4 class="pb-3">My Orders</h4>
                    <?php
                    $oq ="SELECT order_id, created_on, grand_total 
                    FROM order_table 
                    WHERE user_id=$user_id
                    ORDER BY created_on ASC";

                    $or = $conn->query($oq);     
                    if($or && $or->num_rows > 0){?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Oreder Id</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while($row = $or->fetch_assoc()){?>
                                    <tr>
                                        <td>#<?= $row['order_id'] ?></td>
                                        <td><?= date("d M Y h:i A", strtotime($row['created_on']))?></td>
                                        <td>₹<?= number_format($row['grand_total'],2) ?></td>
                                        <td><a href="order_details.php?order_id=<?= $row['order_id']?>" class="btn btn-sm btn-primary">view</a></td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } else { ?>
                        <div class="alert alert-info">❌ No orders found.</div>
                    <?php } ?>
                <?php } elseif($page=='change'){ ?>
                    <h4 class="pb-3">Change Password</h4>
                    <?= $msg ?>
                    <form method="post">
                        <input type="password" name="old" placeholder="Current Password" class="form-control mb-2" required>
                        <input type="password" name="new" id="" placeholder="New Password" class="form-control mb-2" required>
                        <input type="password" name="confirm" placeholder="Confirm Password" class="form-control mb-2" required>
                        <button class="btn btn-primary" name="change_pass">Update</button>
                    </form>
                <?php }  ?> 
                
         </div>

    </div>
</div>