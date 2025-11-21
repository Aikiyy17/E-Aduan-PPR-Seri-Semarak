<?php
session_start();
include('includes/config.php');

$userId = $_SESSION['id']; // Make sure this is set during login

$query = mysqli_query($bd, "SELECT fullName FROM users WHERE id='$userId'");
$row = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>CMS | Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap core CSS -->
  <link href="assets/css/bootstrap.css" rel="stylesheet">
  <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet" />
  <link rel="stylesheet" type="text/css" href="assets/css/zabuto_calendar.css">
  <link rel="stylesheet" type="text/css" href="assets/js/gritter/css/jquery.gritter.css" />
  <link rel="stylesheet" type="text/css" href="assets/lineicons/style.css">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/style-responsive.css" rel="stylesheet">
  <script src="assets/js/chart-master/Chart.js"></script>

  <style>
    .main-chart {
      margin-top: 30px;
      margin-left: 50px;
    }

    .box0 {
      background: #ffffff;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      padding: 20px;
      text-align: center;
      transition: transform 0.3s ease;
    }

    .box0:hover {
      transform: translateY(-5px);
    }

    .box1 span {
      font-size: 40px;
      color: #007bff;
      margin-bottom: 10px;
      display: block;
    }

    .box1 h3 {
      font-size: 32px;
      font-weight: bold;
      margin: 10px 0;
    }

    .box0 p {
      font-size: 16px;
      color: #555;
    }
  </style>
</head>

<body>
<section id="container">
  <?php include("includes/header.php"); ?>
  <?php include("includes/sidebar.php"); ?>

  <section id="main-content">
    <section class="wrapper">
      <div class="row main-chart">

        <!-- Complaints: Not Processed -->
        <div class="col-md-4 col-sm-6 mb-4"  style="margin-bottom:20px;">
          <div class="box0">
            <div class="box1">
              <span class="li_news"></span>
              <?php 
              $rt = mysqli_query($bd, "SELECT * FROM tblcomplaints WHERE userId='$userId' AND status IS NULL");
              $num1 = mysqli_num_rows($rt);
              ?>
              <h3><?php echo htmlentities($num1); ?></h3>
            </div>
            <p><?php echo htmlentities($num1); ?> Complaints not processed yet</p>
          </div>
        </div>

        <!-- Complaints: In Process -->
        <div class="col-md-4 col-sm-6 mb-4" style="margin-bottom:20px;">
          <div class="box0">
            <div class="box1">
              <span class="li_news"></span>
              <?php 
              $status = "in Process";                   
              $rt = mysqli_query($bd, "SELECT * FROM tblcomplaints WHERE userId='$userId' AND status='$status'");
              $num1 = mysqli_num_rows($rt);
              ?>
              <h3><?php echo htmlentities($num1); ?></h3>
            </div>
            <p><?php echo htmlentities($num1); ?> Complaints in process</p>
          </div>
        </div>

        <!-- Complaints: Closed -->
        <div class="col-md-4 col-sm-6 mb-4" style="margin-bottom:20px;">
          <div class="box0">
            <div class="box1">
              <span class="li_news"></span>
              <?php 
              $status = "closed";                   
              $rt = mysqli_query($bd, "SELECT * FROM tblcomplaints WHERE userId='$userId' AND status='$status'");
              $num1 = mysqli_num_rows($rt);
              ?>
              <h3><?php echo htmlentities($num1); ?></h3>
            </div>
            <p><?php echo htmlentities($num1); ?> Complaints closed</p>
          </div>
        </div>

        <!-- Service: Pending -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="box0">
            <div class="box1">
              <span class="li_settings"></span>
              <?php 
              $rt = mysqli_query($bd, "SELECT * FROM tblservicerequests WHERE userId='$userId' AND (status IS NULL OR status='pending')");
              $num1 = mysqli_num_rows($rt);
              ?>
              <h3><?php echo htmlentities($num1); ?></h3>
            </div>
            <p><?php echo htmlentities($num1); ?> Service requests pending</p>
          </div>
        </div>

        <!-- Service: In Process -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="box0">
            <div class="box1">
              <span class="li_settings"></span>
              <?php 
              $status = "in process";                   
              $rt = mysqli_query($bd, "SELECT * FROM tblservicerequests WHERE userId='$userId' AND status='$status'");
              $num1 = mysqli_num_rows($rt);
              ?>
              <h3><?php echo htmlentities($num1); ?></h3>
            </div>
            <p><?php echo htmlentities($num1); ?> Service requests in process</p>
          </div>
        </div>

        <!-- Service: Resolved -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="box0">
            <div class="box1">
              <span class="li_settings"></span>
              <?php 
              $status = "resolved";                   
              $rt = mysqli_query($bd, "SELECT * FROM tblservicerequests WHERE userId='$userId' AND status='$status'");
              $num1 = mysqli_num_rows($rt);
              ?>
              <h3><?php echo htmlentities($num1); ?></h3>
            </div>
            <p><?php echo htmlentities($num1); ?> Service requests resolved</p>
          </div>
        </div>

      </div>
    </section>
  </section>

  <?php include("includes/footer.php"); ?>
</section>

<!-- JS Scripts -->
<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
<script src="assets/js/jquery.scrollTo.min.js"></script>
<script src="assets/js/jquery.nicescroll.js"></script>
<script src="assets/js/common-scripts.js"></script>
<script src="assets/js/gritter/js/jquery.gritter.js"></script>
<script src="assets/js/gritter-conf.js"></script>
<script src="assets/js/sparkline-chart.js"></script>
<script src="assets/js/zabuto_calendar.js"></script>
</body>
</html>
