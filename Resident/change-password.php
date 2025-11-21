<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include('includes/config.php');

require '../phpmailer/src/PHPMailer.php';
require '../phpmailer/src/SMTP.php';
require '../phpmailer/src/Exception.php';

$successmsg = "";
$errormsg = "";

if(strlen($_SESSION['login'])==0) {
    header('location:index.php');
} else {
    date_default_timezone_set('Asia/Kolkata');

    // Step 1: Handle initial password form
    if (isset($_POST['submit'])) {
        $_SESSION['temp_password'] = $_POST['password'];
        $_SESSION['temp_newpassword'] = $_POST['newpassword'];
        $_SESSION['temp_confirmpassword'] = $_POST['confirmpassword'];

        if ($_POST['newpassword'] != $_POST['confirmpassword']) {
            $errormsg = "New and Confirm Password do not match!";
        } else {
            $code = rand(100000, 999999);
            $_SESSION['verify_code'] = $code;

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'stormie8work@gmail.com'; // Replace with your Gmail
                $mail->Password = 'htpg cllx niyt oyaj';   // Replace with Gmail App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('stormie8work@gmail.com', 'E-Aduan System');
                $mail->addAddress($_SESSION['login']);
                $mail->isHTML(true);
                $mail->Subject = 'Your Verification Code';
                $mail->Body    = "Your verification code is <b>$code</b>";

                $mail->send();
                $_SESSION['awaiting_verification'] = true;
                $successmsg = "Verification code sent. Please enter it below.";
            } catch (Exception $e) {
                $errormsg = "Mailer Error: " . $mail->ErrorInfo;
            }
        }
    }

    // Step 2: Handle code verification
    if (isset($_POST['verify'])) {
        if ($_POST['verifycode'] == $_SESSION['verify_code']) {
            $sql = mysqli_query($bd, "SELECT password FROM users WHERE password='".md5($_SESSION['temp_password'])."' AND userEmail='".$_SESSION['login']."'");
            $num = mysqli_fetch_array($sql);
            if ($num > 0) {
                $newpassword = md5($_SESSION['temp_newpassword']);
                $updateQuery = mysqli_query($bd, "UPDATE users SET password='$newpassword' WHERE userEmail='".$_SESSION['login']."'");
                if ($updateQuery) {
                    $successmsg = "Password Changed Successfully !!";
                    unset($_SESSION['verify_code']);
                    unset($_SESSION['awaiting_verification']);
                    unset($_SESSION['temp_password']);
                    unset($_SESSION['temp_newpassword']);
                    unset($_SESSION['temp_confirmpassword']);
                } else {
                    $errormsg = "Something went wrong. Please try again !!";
                }
            } else {
                $errormsg = "Old Password not match !!";
            }
        } else {
            $errormsg = "Invalid verification code !!";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | User Change Password</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
    <script type="text/javascript">
    function valid() {
        if(document.chngpwd.password.value=="") {
            alert("Current Password Field is Empty !!");
            document.chngpwd.password.focus();
            return false;
        } else if(document.chngpwd.newpassword.value=="") {
            alert("New Password Field is Empty !!");
            document.chngpwd.newpassword.focus();
            return false;
        } else if(document.chngpwd.confirmpassword.value=="") {
            alert("Confirm Password Field is Empty !!");
            document.chngpwd.confirmpassword.focus();
            return false;
        } else if(document.chngpwd.newpassword.value!= document.chngpwd.confirmpassword.value) {
            alert("Password and Confirm Password Field do not match !!");
            document.chngpwd.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
  </head>
  <body>
  <section id="container">
    <?php include("includes/header.php");?>
    <?php include("includes/sidebar.php");?>
    <section id="main-content" style="margin-left:250px;">
      <section class="wrapper">
        <h3><i class="fa fa-angle-right"></i> Change Password</h3>
        <div class="row mt">
          <div class="col-lg-10">
            <div class="form-panel">
              <h4 class="mb"><i class="fa fa-angle-right"></i> User Change Password</h4>

              <?php if($successmsg) { ?>
              <div class="alert alert-success alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <b>Well done!</b> <?php echo htmlentities($successmsg);?>
              </div>
              <?php } ?>

              <?php if($errormsg) { ?>
              <div class="alert alert-danger alert-dismissable">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                <b>Oh snap!</b> <?php echo htmlentities($errormsg);?>
              </div>
              <?php } ?>

              <!-- Initial Password Form -->
              <?php if(!isset($_SESSION['awaiting_verification'])) { ?>
              <form class="form-horizontal style-form" method="post" name="chngpwd" onSubmit="return valid();">
                <div class="form-group">
                  <label class="col-sm-2 control-label">Current Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="password" required class="form-control">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-2 control-label">New Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="newpassword" required class="form-control">
                  </div>
                </div>
                <div class="form-group">
                  <label class="col-sm-2 control-label">Confirm Password</label>
                  <div class="col-sm-10">
                    <input type="password" name="confirmpassword" required class="form-control">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-10" style="padding-left:25%">
                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                  </div>
                </div>
              </form>
              <?php } ?>

              <!-- Verification Code Form -->
              <?php if(isset($_SESSION['awaiting_verification'])) { ?>
              <form method="post">
                <div class="form-group">
                  <label class="col-sm-2 control-label">Enter Verification Code</label>
                  <div class="col-sm-10">
                    <input type="text" name="verifycode" required class="form-control">
                  </div>
                </div>
                <div class="form-group">
                  <div class="col-sm-10" style="padding-left:25%">
                    <button type="submit" name="verify" class="btn btn-success">Verify & Change Password</button>
                  </div>
                </div>
              </form>
              <?php } ?>
            </div>
          </div>
        </div>
      </section>
    </section>
    <?php include("includes/footer.php");?>
  </section>

  <script src="assets/js/jquery.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/common-scripts.js"></script>
  </body>
</html>
<?php } ?>
