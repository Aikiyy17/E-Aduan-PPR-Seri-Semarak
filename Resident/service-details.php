<?php 
session_start();
include('includes/config.php');
if(strlen($_SESSION['login'])==0) { 
    header('location:index.php');
    exit();
}

$rid = $_GET['rid'];
$uid = $_SESSION['id'];

$query = mysqli_query($bd, "SELECT * FROM tblservicerequests WHERE userId='$uid' AND requestNumber='$rid'");
$row = mysqli_fetch_assoc($query);

if (!$row) {
    echo "<p style='color:red;'>Service request not found or access denied.</p>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Service Request Details</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <style>
.detail-label {
  font-weight: 600;
  color: #333;
}
.detail-value {
  padding-left: 10px;
}
.status-badge {
  display: inline-block;
  padding: 6px 14px;
  font-size: 13px;
  font-weight: 600;
  border-radius: 20px;
  text-transform: uppercase;
  letter-spacing: 0.6px;
  min-width: 100px;
  text-align: center;
  color: #fff;
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}
.status-pending { background-color: #6c757d; }
.status-inprocess { background-color: #ffc107; color: #212529; }
.status-resolved { background-color: #28a745; }
.status-rejected { background-color: #dc3545; }
</style>
</head>
<body>
<section id="container">
    <?php include('includes/header.php'); ?>
    <?php include('includes/sidebar.php'); ?>

    <section id="main-content" style="margin-left:250px;">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i> Service Request Details</h3>
            <hr />

            <div class="row mt">
                <label class="col-sm-2 detail-label">Request Number:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['requestNumber']); ?></div>

                <label class="col-sm-2 detail-label">Submitted On:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['regDate']); ?></div>
            </div>

            <div class="row mt">
                <label class="col-sm-2 detail-label">Category:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['serviceCategory']); ?></div>

                <label class="col-sm-2 detail-label">Subcategory:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['subcategory']); ?></div>
            </div>

            <div class="row mt">
                <label class="col-sm-2 detail-label">Request Type:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['requestType']); ?></div>

                <label class="col-sm-2 detail-label">State:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['state']); ?></div>
            </div>

            <div class="row mt">
                <label class="col-sm-2 detail-label">Description:</label>
                <div class="col-sm-10 detail-value"><?php echo htmlentities($row['description']); ?></div>
            </div>

            <div class="row mt">
                <label class="col-sm-2 detail-label">Attached File:</label>
                <div class="col-sm-10 detail-value">
                    <?php 
                    if ($row['requestFile']) {
                        echo '<a href="servicedocs/' . htmlentities($row['requestFile']) . '" target="_blank">View File</a>';
                    } else {
                        echo 'No file attached';
                    }
                    ?>
                </div>
            </div>

            <div class="row mt">
                <label class="col-sm-2 detail-label">Last Updated:</label>
                <div class="col-sm-4 detail-value"><?php echo htmlentities($row['lastUpdationDate'] ?? 'Not updated yet'); ?></div>

                <label class="col-sm-2 detail-label">Status:</label>
                <div class="col-sm-4 detail-value">
                    <?php
                    $status = strtolower(trim($row['status']));
                    switch ($status) {
                        case 'in process':
                            echo '<span class="status-badge status-inprocess">In Process</span>';
                            break;
                        case 'resolved':
                            echo '<span class="status-badge status-resolved">Resolved</span>';
                            break;
                        case 'rejected':
                            echo '<span class="status-badge status-rejected">Rejected</span>';
                            break;
                        default:
                            echo '<span class="status-badge status-pending">Pending</span>';
                    }
                    ?>
                </div>
            </div>
        </section>
    </section>
    <?php include('includes/footer.php'); ?>
</section>
</body>
</html>
