<?php
session_start();
include('includes/config.php');
if(strlen($_SESSION['login'])==0){
    header('location:index.php');
} else {
    $cid = $_GET['cid'];
    $query = mysqli_query($bd, "SELECT tblcomplaints.*, users.fullName FROM tblcomplaints JOIN users ON users.id = tblcomplaints.userId WHERE tblcomplaints.complaintNumber='$cid'");
    $row = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CMS | Complaint Details</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="assets/css/style-responsive.css" rel="stylesheet">
</head>
<body>
<section id="container">
    <?php include("includes/header.php"); ?>
    <?php include("includes/sidebar.php"); ?>

    <section id="main-content" style="margin-left:250px;">
        <section class="wrapper">
            <h3><i class="fa fa-angle-right"></i> Complaint Details</h3>
            <div class="row mt">
                <div class="col-lg-10">
                    <div class="content-panel">
                        <table class="table table-bordered">
                            <tr>
                                <th>Complaint Number</th>
                                <td><?php echo isset($row['complaintNumber']) ? htmlentities($row['complaintNumber']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Complainant Name</th>
                                <td><?php echo isset($row['fullName']) ? htmlentities($row['fullName']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Registration Date</th>
                                <td><?php echo isset($row['regDate']) ? htmlentities($row['regDate']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td><?php echo isset($row['category']) ? htmlentities($row['category']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Subcategory</th>
                                <td><?php echo isset($row['subcategory']) ? htmlentities($row['subcategory']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Complaint Type</th>
                                <td><?php echo isset($row['complaintType']) ? htmlentities($row['complaintType']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Block</th>
                                <td><?php echo isset($row['Block']) ? htmlentities($row['Block']) : 'N/A'; ?></td>
                            </tr>

                            <tr>
                                <th>Nature of Complaint</th>
                                <td><?php echo isset($row['noc']) ? htmlentities($row['noc']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Complaint Details</th>
                                <td><?php echo isset($row['complaintDetails']) ? htmlentities($row['complaintDetails']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Last Update</th>
                                <td><?php echo isset($row['lastUpdationDate']) ? htmlentities($row['lastUpdationDate']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <th>Admin Remark</th>
                                <td><?php echo !empty($row['remark']) ? htmlentities($row['remark']) : 'No remarks yet.'; ?></td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <?php
                                    $status = isset($row['status']) ? $row['status'] : '';
                                    if ($status == "" || $status == "NULL") {
                                        echo '<span class="badge bg-danger">Not Processed</span>';
                                    } elseif ($status == "in process") {
                                        echo '<span class="badge bg-warning text-dark">In Process</span>';
                                    } elseif ($status == "closed") {
                                        echo '<span class="badge bg-success">Closed</span>';
                                    } else {
                                        echo '<span class="badge bg-secondary">Unknown</span>';
                                    }
                                    ?>
                                </td>
                            </tr>
                        </table>
                        <div class="mt-3">
                            <a href="complaint-history.php" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Back to History</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </section>
    <?php include("includes/footer.php"); ?>
</section>

<script src="assets/js/jquery.js"></script>
<script src="assets/js/bootstrap.min.js"></script>
<script src="assets/js/common-scripts.js"></script>
</body>
</html>
<?php } ?>
