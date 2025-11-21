<?php 
session_start();
error_reporting(0);
include('includes/config.php');
if(strlen($_SESSION['login'])==0){ 
    header('location:index.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS | Service Request History</title>

    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
    <link href="assets/css/table-responsive.css" rel="stylesheet">
</head>
<body>
<section id="container">
    <?php include("includes/header.php");?>
    <?php include("includes/sidebar.php");?>

    <section id="main-content" style="margin-left:250px;">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i> Your Service Request History</h3>
            <div class="row mt">
                <div class="col-lg-10">
                    <div class="content-panel">
                        <section id="unseen">
                            <table class="table table-bordered table-striped table-condensed">
                                <thead>
                                    <tr>
                                        <th>Request Number</th>
                                        <th>Reg Date</th>
                                        <th>Service Category</th>
                                        <th>Last Update</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $query = mysqli_query($bd, "SELECT * FROM tblservicerequests WHERE userId='".$_SESSION['id']."'");
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td align="center"><?php echo htmlentities($row['requestNumber']); ?></td>
                                        <td align="center"><?php echo htmlentities($row['regDate']); ?></td>
                                        <td align="center"><?php echo htmlentities($row['serviceCategory']); ?></td>
                                        <td align="center"><?php echo htmlentities($row['lastUpdateDate']); ?></td>
                                        <td align="center">
                                            <?php 
                                            $status = $row['status'];
                                            if ($status == "" || $status == "NULL") {
                                                echo '<button type="button" class="btn btn-theme04">Not Processed</button>';
                                            } elseif ($status == "in process") {
                                                echo '<button type="button" class="btn btn-warning">In Process</button>';
                                            } elseif ($status == "closed") {
                                                echo '<button type="button" class="btn btn-success">Closed</button>';
                                            } else {
                                                echo '<button type="button" class="btn btn-secondary">Unknown</button>';
                                            }
                                            ?>
                                        </td>
                                        <td align="center">
                                            <a href="service-details.php?rid=<?php echo htmlentities($row['requestNumber']); ?>">
                                                <button type="button" class="btn btn-primary">View Details</button>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </section>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <?php include("includes/footer.php");?>
</section>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/jquery.dcjqaccordion.2.7.js"></script>
<script src="assets/js/jquery.scrollTo.min.js"></script>
<script src="assets/js/jquery.nicescroll.js"></script>
<script src="assets/js/common-scripts.js"></script>
</body>
</html>
<?php } ?>
