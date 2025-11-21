<?php
session_start();
include("include/config.php");

if (isset($_POST['verify'])) {
    if (!isset($_SESSION['pending_admin'])) {
        $errormsg = "No pending admin registration found. Please register again.";
    } else {
        $enteredCode = trim($_POST['code']);
        $pending     = $_SESSION['pending_admin'];

        if (!ctype_digit($enteredCode) || strlen($enteredCode) !== 6) {
            $errormsg = "Invalid code format. Please enter a 6-digit number.";
        } elseif (time() > $pending['expires']) {
            $errormsg = "Verification code expired. Please register again.";
            unset($_SESSION['pending_admin']);
        } elseif ($enteredCode == $pending['code']) {
            // ✅ Add current timestamp for updationDate
            date_default_timezone_set('Asia/Kuala_Lumpur'); // adjust to your timezone
            $updationDate = date("Y-m-d H:i:s");

            // Insert admin with inactive status + updationDate
            $stmt = $bd->prepare("INSERT INTO admin (username, email, password, role, status, updationDate) VALUES (?, ?, ?, ?, ?, ?)");
            $inactive = 'inactive';
            $stmt->bind_param("ssssss", $pending['username'], $pending['email'], $pending['password'], $pending['role'], $inactive, $updationDate);

            if ($stmt->execute()) {
                unset($_SESSION['pending_admin']);
                // Redirect to login after successful verification
                header("Location: index.php?verified=1");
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
    <title>CMS | Admin Verification</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="images/icons/css/font-awesome.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298, #6a11cb, #2575fc);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        @keyframes gradientBG {
            0% {background-position: 0% 50%;}
            50% {background-position: 100% 50%;}
            100% {background-position: 0% 50%;}
        }
        .verify-card {
            width: 100%;
            max-width: 420px;
            background: rgba(255,255,255,0.9);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0,0,0,0.25);
            padding: 40px 30px;
            text-align: center;
        }
        .verify-card h2 {
            font-weight: 700;
            margin-bottom: 25px;
            color: #2a2a2a;
        }
        .icon-lock {
            font-size: 40px;
            color: #2575fc;
            margin-bottom: 15px;
        }
        .btn-primary {
            background: linear-gradient(to right, #2575fc, #6a11cb);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 16px;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            opacity: 0.95;
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: left;
        }
        .form-control {
            border-radius: 10px;
            padding: 14px;
            font-size: 16px;
            border: 1px solid #ccc;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            font-size: 14px;
            color: #2575fc;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="verify-card">
    <i class="icon-lock"></i>
    <h2>Email Verification</h2>

    <?php if(isset($errormsg)): ?>
        <div class="alert alert-danger"><i class="icon-warning-sign"></i> <?php echo htmlentities($errormsg); ?></div>
    <?php endif; ?>

    <?php if(isset($msg)): ?>
        <div class="alert alert-success"><i class="icon-ok"></i> <?php echo htmlentities($msg); ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="form-group">
            <label for="code"><strong>Enter 6-digit code</strong></label>
            <input type="text" name="code" id="code" class="form-control" placeholder="123456" required>
        </div>
        <button type="submit" name="verify" class="btn btn-primary btn-block">Verify</button>
    </form>

    <a href="index.php" class="back-link">← Back to Admin Login</a>
</div>
</body>
</html>
