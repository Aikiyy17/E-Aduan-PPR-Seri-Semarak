<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
error_reporting(0);
include("includes/config.php");

if (isset($_POST['submit'])) {
    $fullName = mysqli_real_escape_string($bd, $_POST['fullname']);
    $email    = mysqli_real_escape_string($bd, $_POST['email']);
    $contact  = mysqli_real_escape_string($bd, $_POST['contact']);
    $address  = mysqli_real_escape_string($bd, $_POST['address']);
    $pincode  = mysqli_real_escape_string($bd, $_POST['pincode']);
    $block    = mysqli_real_escape_string($bd, $_POST['block']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // secure hashing

    // Generate 6-digit code
    $code = random_int(100000, 999999);

    // Store user data in session until verified
    $_SESSION['pending_user'] = [
        'fullname' => $fullName,
        'email'    => $email,
        'contact'  => $contact,
        'address'  => $address,
        'pincode'  => $pincode,
        'block'    => $block,
        'password' => $password,
        'code'     => $code,
        'expires'  => time() + 600 // code valid for 10 minutes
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

        $mail->setFrom('stormie8work@gmail.com', 'E-Aduan');
        $mail->addAddress($email, $fullName);

        $mail->isHTML(true);
        $mail->Subject = 'Your Verification Code - E-Aduan';
        $mail->Body    = "
            <h3>Hi $fullName,</h3>
            <p>Thank you for registering. Use the code below to verify your account:</p>
            <h2>$code</h2>
            <p>This code will expire in 10 minutes.</p>
            <br>
            <p>Regards,<br>E-Aduan Team</p>
        ";

        $mail->send();
        header("Location: verify_code.php");
        exit;
    } catch (Exception $e) {
        $errormsg = "Registration successful, but email could not be sent.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | User Registration</title>

    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">

    <script type="text/javascript">
    function valid()
    {
        if(document.register.password.value != document.register.confirmpassword.value)
        {
            alert("Password and Confirm Password do not match!");
            document.register.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
  </head>

  <body>
    <div id="login-page">
        <div class="container">
            <form class="form-login" name="register" method="post" onsubmit="return valid();">
                <h2 class="form-login-heading">Create your account</h2>
                <p style="padding-left:4%; padding-top:2%; color:red">
                    <?php if(isset($errormsg)){ echo htmlentities($errormsg); } ?>
                </p>
                <p style="padding-left:4%; padding-top:2%; color:green">
                    <?php if(isset($msg)){ echo htmlentities($msg); } ?>
                </p>

                <div class="login-wrap">
                    <input type="text" class="form-control" name="fullname" placeholder="Full Name" required><br>
                    <input type="email" class="form-control" name="email" placeholder="Email" required><br>
                    <input type="text" class="form-control" name="contact" placeholder="Contact No" required><br>
                    <input type="text" class="form-control" name="address" placeholder="Address"><br>
                    <input type="text" class="form-control" name="pincode" placeholder="Pincode"><br>
                    <input type="password" class="form-control" name="password" placeholder="Password" required><br>
                    <input type="text" class="form-control" name="block" placeholder="Block Number"><br>
                    <input type="password" class="form-control" name="confirmpassword" placeholder="Confirm Password" required><br>
                    <button class="btn btn-theme btn-block" name="submit" type="submit"><i class="fa fa-user"></i> REGISTER</button>
                    <hr>
                    <div class="registration">
                        Already have an account?<br/>
                        <a class="" href="login.php">Sign in</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.min.js"></script>
    <script type="text/javascript" src="assets/js/jquery.backstretch.min.js"></script>
    <script>
        $.backstretch("assets/img/login-bg.jpg", {speed: 500});
    </script>
  </body>
</html>
