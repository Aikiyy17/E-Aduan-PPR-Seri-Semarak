<?php
session_start();
include("includes/config.php");

if (isset($_POST['verify'])) {
    if (!isset($_SESSION['pending_user'])) {
        $errormsg = "No pending registration found. Please register again.";
    } else {
        $enteredCode = trim($_POST['code']);
        $pending     = $_SESSION['pending_user'];

        // Check expiry
        if (time() > $pending['expires']) {
            $errormsg = "Verification code expired. Please register again.";
            unset($_SESSION['pending_user']);
        } elseif ($enteredCode == $pending['code']) {
            // Insert verified user into database
            $stmt = $bd->prepare("INSERT INTO users(fullName, userEmail, password, contactNo, address, pincode, Block, regDate, status) 
                                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 1)");
            $stmt->bind_param(
                "sssssss",
                $pending['fullname'],
                $pending['email'],
                $pending['password'],
                $pending['contact'],
                $pending['address'],
                $pending['pincode'],
                $pending['block']
            );

            if ($stmt->execute()) {
                unset($_SESSION['pending_user']);
                header("Location: login.php?verified=1");
                exit;
            } else {
                $errormsg = "Database error. Please try again.";
            }
        } else {
            $errormsg = "Invalid code. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CMS | Verify Code</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <style>
body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    background-attachment: fixed;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    position: relative;
}

body::before {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-image: url('assets/img/pattern.png'); /* abstract dots or waves */
    opacity: 0.08;
    pointer-events: none;
}

        .verify-card {
            max-width: 420px;
            margin: 80px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            padding: 30px;
        }
        .verify-card h2 {
            margin-bottom: 20px;
            font-weight: 600;
            text-align: center;
            color: #333;
        }
        .btn-primary {
            background: #6a11cb;
            background: linear-gradient(to right, #2575fc, #6a11cb);
            border: none;
        }
        .btn-primary:hover {
            opacity: 0.9;
        }
        .alert {
            border-radius: 8px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
<div class="verify-card">
    <h2>Email Verification</h2>

    <?php if(isset($errormsg)): ?>
        <div class="alert alert-danger"><?php echo htmlentities($errormsg); ?></div>
    <?php endif; ?>

    <?php if(isset($msg)): ?>
        <div class="alert alert-success"><?php echo htmlentities($msg); ?></div>
    <?php endif; ?>

    <?php if(!isset($_GET['verified'])): ?>
    <form method="post">
        <div class="form-group">
            <label for="code">Enter 6-digit code</label>
            <input type="text" name="code" id="code" class="form-control" placeholder="123456" required>
        </div>
        <button type="submit" name="verify" class="btn btn-primary btn-block">Verify</button>
    </form>
    <?php endif; ?>

    <hr>
</div>
</body>
</html>
