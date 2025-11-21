<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
include("include/config.php");

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $bd->prepare("SELECT * FROM admin WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $ret = $stmt->get_result();
    $num = $ret->fetch_assoc();

    if ($num && password_verify($password, $num['password'])) {
        if ($num['status'] !== 'active') {
            $_SESSION['errmsg'] = "Your account is not active. Please contact the administrator.";
            header("Location: index.php");
            exit();
        }

        // Generate 6-digit code
        $code = random_int(100000, 999999);

        $_SESSION['pending_login'] = [
            'id'       => $num['id'],
            'username' => $num['username'],
            'role'     => $num['role'],
            'code'     => $code,
            'expires'  => time() + 600
        ];

        
        require '../phpmailer/src/PHPMailer.php';
        require '../phpmailer/src/SMTP.php';
        require '../phpmailer/src/Exception.php';

        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'stormie8work@gmail.com';
            $mail->Password   = 'htpg cllx niyt oyaj';
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            $mail->setFrom('stormie8work@gmail.com', 'E-Aduan - Admin');
            $mail->addAddress($num['email']);

            $mail->isHTML(true);
            $mail->Subject = 'Your E-Aduan Admin Login Code';
            $mail->Body    = "
                <h3>Hi $username,</h3>
                <p>Use the code below to complete your login:</p>
                <h2>$code</h2>
                <p>This code will expire in 10 minutes.</p>
            ";

            $mail->send();
            header("Location: admin_2fa.php");
            exit;
        } catch (Exception $e) {
            $_SESSION['errmsg'] = "Login succeeded, but email could not be sent.";
        }
    } else {
        $_SESSION['errmsg'] = "Invalid username or password";
        header("Location: index.php");
        exit();
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>CMS | Admin login</title>
	<link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
	<link type="text/css" href="css/theme.css" rel="stylesheet">
	<link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
	<link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>
</head>
<body>

	<div class="navbar navbar-fixed-top">
		<div class="navbar-inner">
			<div class="container">
				<a class="btn btn-navbar" data-toggle="collapse" data-target=".navbar-inverse-collapse">
					<i class="icon-reorder shaded"></i>
				</a>

			  	<a class="brand" href="../index.html">
			  		CMS | LOGIN
			  	</a>

				<div class="nav-collapse collapse navbar-inverse-collapse">
				
					<ul class="nav pull-right">

						<li><a href="../index.html">
						Back to Portal
						
						</a></li>

						

						
					</ul>
				</div><!-- /.nav-collapse -->
			</div>
		</div><!-- /navbar-inner -->
	</div><!-- /navbar -->



	<div class="wrapper">
		<div class="container">
			<div class="row">
				<div class="module module-login span4 offset4">
					<form class="form-vertical" method="post">
						<div class="module-head">
							<h3>Login</h3>
						</div>
						<?php
						if (isset($_SESSION['errmsg'])) {
    					echo htmlentities($_SESSION['errmsg']);
    					unset($_SESSION['errmsg']);
						}
						?>

						<div class="module-body">
							<div class="control-group">
								<div class="controls row-fluid">
									<input class="span12" type="text" id="inputEmail" name="username" placeholder="Username">
								</div>
							</div>
							<div class="control-group">
								<div class="controls row-fluid">
						<input class="span12" type="password" id="inputPassword" name="password" placeholder="Password">
								</div>
							</div>
						</div>
						<div class="module-foot">
							<div class="control-group">
								<div class="controls clearfix">
									<button type="submit" class="btn btn-primary pull-right" name="submit">Login</button>
									
								</div>
							</div>
						</div>
						<div class="text-center" style="margin-top: 10px;">
    						<a href="register.php">Don't have an account? Register here</a>
						</div>

					</form>
				</div>
			</div>
		</div>
	</div><!--/.wrapper-->

	<div class="footer">
		<div class="container">
			 

			<b class="copyright">&copy; 2020 CMS </b> All rights reserved.
		</div>
	</div>
	<script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
	<script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
	<script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
</body>