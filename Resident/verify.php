<?php
include("includes/config.php");
session_start();

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    $query = mysqli_query($bd, "SELECT * FROM users WHERE verifyToken='$token' AND isVerified=0");
    if (mysqli_num_rows($query) > 0) {
        // ✅ Mark user as verified
        mysqli_query($bd, "UPDATE users SET isVerified=1, status=1 WHERE verifyToken='$token'");

        // ✅ Option 1: Redirect immediately
        header("Location: login.php?verified=1");
        exit();

        // ✅ Option 2 (alternative): Show success then redirect after 3s
        /*
        echo "<script>
            alert('Your email has been verified. You can now log in.');
            window.location.href='login.php';
        </script>";
        */
    } else {
        echo "Invalid or expired verification link.";
    }
}
?>
