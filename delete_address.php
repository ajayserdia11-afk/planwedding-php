<?php
include("common/top.php"); // DB connection (yaha aapka $conn hona chahiye)

// check agar address_id aayi hai
if (isset($_POST['address_id'])) {
    $address_id = intval($_POST['address_id']); 

    // delete query
    $query = "DELETE FROM address WHERE address_id = $address_id";

    if ($conn->query($query)) {
        echo "<script>
                alert('✅ Address deleted successfully!');
                window.location.href='checkout.php'; // apna page jaha address list hai
              </script>";
    } else {
        echo "<script>
                alert('❌ Error deleting address: " . $conn->error . "');
                window.location.href='checkout.php';
              </script>";
    }
} else {
    echo "<script>
            alert('⚠️ Invalid request!');
            window.location.href='checkout.php';
          </script>";
}
?>
