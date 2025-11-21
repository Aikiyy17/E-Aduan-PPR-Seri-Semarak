<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include("include/config.php");

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($bd, $_POST['username']);
    $email    = mysqli_real_escape_string($bd, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = 'admin';

    // Check if username or email already exists
    $check = $bd->prepare("SELECT id FROM admin WHERE username=? OR email=?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Duplicate found
        $_SESSION['errmsg'] = "Username or Email already exists. Please choose another.";
        header("Location: register.php");
        exit();
    }

    // Generate 6-digit code
    $code = random_int(100000, 999999);

    // Store admin data in session until verified
    $_SESSION['pending_admin'] = [
        'username' => $username,
        'email'    => $email,
        'password' => $password,
        'role'     => $role,
        'code'     => $code,
        'expires'  => time() + 600
    ];

    // Load PHPMailer
    require '../phpmailer/src/PHPMailer.php';
    require '../phpmailer/src/SMTP.php';
    require '../phpmailer/src/Exception.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'stormie8work@gmail.com'; // your email
        $mail->Password   = 'htpg cllx niyt oyaj';    // Gmail app password
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('stormie8work@gmail.com', 'E-Aduan - Admin');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Your Admin Verification Code - E-Aduan';
        $mail->Body    = "
            <h3>Hi $username,</h3>
            <p>You are registering as an admin. Use the code below to verify your account:</p>
            <h2>$code</h2>
            <p>This code will expire in 10 minutes.</p>
            <br>
            <p>Regards,<br>E-Aduan Team</p>
        ";

        $mail->send();
        header("Location: verify_admin.php");
        exit;
    } catch (Exception $e) {
        $_SESSION['errmsg'] = "Registration step succeeded, but email could not be sent.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>CMS | Admin Register</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link type="text/css" href="css/theme.css" rel="stylesheet">
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
</head>

<body>
    <div class="navbar navbar-fixed-top">
        <div class="navbar-inner">
            <div class="container">
                <a class="brand" href="index.php">CMS | REGISTER</a>
                <div class="nav-collapse collapse navbar-inverse-collapse">
                    <ul class="nav pull-right">
                        <li><a href="index.php">Back to Login</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="wrapper">
        <div class="container">
            <div class="row">
                <div class="module module-login span4 offset4">
                    <form class="form-vertical" method="post">
                        <div class="module-head">
                            <h3>Register</h3>
                        </div>
                        <span
                            style="color:red;"><?php if(isset($_SESSION['errmsg'])) echo htmlentities($_SESSION['errmsg']); ?></span>
                        <div class="module-body">
                            <div class="control-group">
                                <div class="controls row-fluid">
                                    <input class="span12" type="text" name="username" placeholder="Username" required>
                                </div>
                            </div>
                            <div class="control-group">
                                <div class="controls row-fluid">
                                    <input class="span12" type="email" name="email" placeholder="Email" required>
                                </div>
                            </div>

                            <div class="control-group">
                                <div class="controls row-fluid">
                                    <input class="span12" type="password" name="password" placeholder="Password"
                                        required>
                                </div>
                            </div>
                        </div>
                        <div class="module-foot">
                            <div class="control-group">
                                <div class="controls clearfix">
                                    <button type="submit" class="btn btn-primary pull-right"
                                        name="submit">Register</button>
                                </div>
                            </div>
                            <div class="text-center" style="margin-top: 10px;">
                                <a href="index.php">Already have an account? Login here</a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <div class="container">
            <b class="copyright">&copy; 2025 CMS </b> All rights reserved.
        </div>
    </div>
    <script src="scripts/jquery-1.9.1.min.js"></script>
    <script src="bootstrap/js/bootstrap.min.js"></script>
</body>

</html>