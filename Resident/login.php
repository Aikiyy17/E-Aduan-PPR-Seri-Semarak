<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include("includes/config.php");

if (isset($_POST['submit'])) {
    $email    = $_POST['username'];
    $password = $_POST['password'];

    // Prepared statement
    $stmt = $bd->prepare("SELECT id, fullName, userEmail, password FROM users WHERE userEmail=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // Generate 6-digit code
        $code = random_int(100000, 999999);

        // Store in session
        $_SESSION['2fa_user'] = [
            'id'    => $user['id'],
            'email' => $user['userEmail'],
            'name'  => $user['fullName'],
            'code'  => $code,
            'expires' => time() + 600 // 10 minutes
        ];

        // Send email
        require '../phpmailer/src/PHPMailer.php';
        require '../phpmailer/src/SMTP.php';
        require '../phpmailer/src/Exception.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'stormie8work@gmail.com';
            $mail->Password   = 'htpg cllx niyt oyaj'; // Gmail app password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('stormie8work@gmail.com', 'E-Aduan');
            $mail->addAddress($user['userEmail'], $user['fullName']);

            $mail->isHTML(true);
            $mail->Subject = 'Your Login Verification Code - E-Aduan';
            $mail->Body    = "
                <h3>Hi {$user['fullName']},</h3>
                <p>Use the code below to complete your login:</p>
                <h2>$code</h2>
                <p>This code will expire in 10 minutes.</p>
            ";

            $mail->send();
            header("Location: login_2fa.php");
            exit;
        } catch (Exception $e) {
            $errormsg = "Login step 1 succeeded, but email could not be sent.";
        }
    } else {
        $errormsg = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CMS | User Login</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
</head>
<body>
<div id="login-page">
    <div class="container">
        <form class="form-login" name="login" method="post">
            <h2 class="form-login-heading">Sign in now</h2>
            <p style="color:red">
                <?php if(isset($errormsg)){ echo htmlentities($errormsg); } ?>
            </p>
            <p style="color:green">
                <?php if(isset($_GET['verified'])){ echo "Your account has been verified. Please log in."; } ?>
            </p>
            <div class="login-wrap">
                <input type="text" class="form-control" name="username" placeholder="Email" required autofocus><br>
                <input type="password" class="form-control" name="password" placeholder="Password" required><br>
                <button class="btn btn-theme btn-block" name="submit" type="submit">
                    <i class="fa fa-lock"></i> SIGN IN
                </button>
                <hr>
                <div class="registration">
                    Don't have an account yet?<br/>
                    <a href="registration.php">Create an account</a>
                </div>
            </div>
        </form>
    </div>
</div>
<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.backstretch.min.js"></script>
<script>
    $.backstretch("assets/img/login-bg.jpg", {speed: 500});
</script>
</body>
</html>
