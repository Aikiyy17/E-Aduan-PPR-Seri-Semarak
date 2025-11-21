<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin']) == 0){
    header('location:index.php');
    exit;
}

date_default_timezone_set('Asia/Kuala_Lumpur');
$currentTime = date('d-m-Y h:i:s A', time());

// Complaint counts
$notProcessedComplaints = mysqli_num_rows(mysqli_query($bd, "SELECT complaintNumber FROM tblcomplaints WHERE status IS NULL"));
$pendingComplaints = mysqli_num_rows(mysqli_query($bd, "SELECT complaintNumber FROM tblcomplaints WHERE status = 'pending'"));
$closedComplaints = mysqli_num_rows(mysqli_query($bd, "SELECT complaintNumber FROM tblcomplaints WHERE status = 'closed'"));

// Service counts
$notProcessedServices = mysqli_num_rows(mysqli_query($bd, "SELECT requestNumber FROM tblservicerequests WHERE status IS NULL"));
$pendingServices = mysqli_num_rows(mysqli_query($bd, "SELECT requestNumber FROM tblservicerequests WHERE status = 'pending'"));
$closedServices = mysqli_num_rows(mysqli_query($bd, "SELECT requestNumber FROM tblservicerequests WHERE status = 'closed'"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Dashboard</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="images/icons/css/font-awesome.css" rel="stylesheet">
    <style>
        .stat-box {
            background: #ffffff;
            border: 1px solid #ddd;
            padding: 20px;
            border-radius: 6px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            transition: 0.3s ease;
            margin-bottom: 20px;
        }
        .stat-box:hover {
            background: #f9f9f9;
        }
        .stat-box h4 {
            margin-bottom: 10px;
            font-weight: 600;
            color: #333;
        }
        .stat-box .count {
            font-size: 26px;
            font-weight: bold;
            color: #007bff;
        }
        .section-title {
            margin: 30px 0 15px;
            font-size: 18px;
            font-weight: bold;
            color: #444;
        }
        hr {
            margin: 30px 0;
        }
    </style>
</head>
<body>
<?php include('include/header.php'); ?>
<div class="wrapper">
    <div class="container">
        <div class="row">
            <?php include('include/sidebar.php'); ?>
            <div class="span9">
                <div class="content">
                    <div class="module">
                        <div class="module-head"><h3>Dashboard Overview</h3></div>
                        <div class="module-body">

                            <div class="section-title">Complaints Overview</div>
                            <div class="row">
                                <div class="span3 stat-box">
                                    <h4>Not Processed</h4>
                                    <div class="count"><?php echo $notProcessedComplaints; ?></div>
                                </div>
                                <div class="span3 stat-box">
                                    <h4>Pending</h4>
                                    <div class="count"><?php echo $pendingComplaints; ?></div>
                                </div>
                                <div class="span3 stat-box">
                                    <h4>Closed</h4>
                                    <div class="count"><?php echo $closedComplaints; ?></div>
                                </div>
                            </div>

                            <hr>

                            <div class="section-title">Services Overview</div>
                            <div class="row">
                                <div class="span3 stat-box">
                                    <h4>Not Processed</h4>
                                    <div class="count"><?php echo $notProcessedServices; ?></div>
                                </div>
                                <div class="span3 stat-box">
                                    <h4>Pending</h4>
                                    <div class="count"><?php echo $pendingServices; ?></div>
                                </div>
                                <div class="span3 stat-box">
                                    <h4>Closed</h4>
                                    <div class="count"><?php echo $closedServices; ?></div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div><!--/.content-->
            </div><!--/.span9-->
        </div>
    </div><!--/.container-->
</div><!--/.wrapper-->
<?php include('include/footer.php'); ?>
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
