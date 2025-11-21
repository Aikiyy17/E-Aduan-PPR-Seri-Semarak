<?php
session_start();
include('include/config.php');

if(strlen($_SESSION['alogin']) == 0){
    header('location:index.php');
    exit;
}

date_default_timezone_set('Asia/Kuala_Lumpur');
$currentTime = date('d-m-Y h:i:s A', time());

// Handle "Mark as Pending" action
if(isset($_POST['mark_pending']) && isset($_POST['complaintNumber'])){
    $cid = $_POST['complaintNumber'];
    $update = mysqli_query($bd, "UPDATE tblcomplaints SET status = 'pending', lastUpdationDate = NOW() WHERE complaintNumber = '$cid'");
    if($update){
        $_SESSION['msg'] = "Complaint #$cid marked as pending.";
    } else {
        $_SESSION['msg'] = "Failed to update complaint.";
    }
    header('Location: notprocess-complaint.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Not Processed Complaints</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="images/icons/css/font-awesome.css" rel="stylesheet">
</head>
<body>
<?php include('include/header.php'); ?>
<div class="wrapper">
    <div class="container">
        <div class="row">
            <?php include('include/sidebar.php'); ?>
            <div class="span9">
                <div class="content">
                    <?php if(isset($_SESSION['msg'])): ?>
                        <div class="alert alert-info"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
                    <?php endif; ?>
                    <div class="module">
                        <div class="module-head">
                            <h3>Not Processed Complaints</h3>
                        </div>
                        <div class="module-body table">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Complaint No</th>
                                        <th>Name</th>
                                        <th>Category</th>
                                        <th>State</th>
                                        <th>Reg Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $query = mysqli_query($bd, "SELECT tblcomplaints.*, users.fullName AS name FROM tblcomplaints JOIN users ON users.id = tblcomplaints.userId WHERE tblcomplaints.status IS NULL");
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlentities($row['complaintNumber']); ?></td>
                                        <td><?php echo htmlentities($row['name']); ?></td>
                                        <td><?php echo htmlentities($row['category']); ?></td>
                                        <td><?php echo htmlentities($row['state']); ?></td>
                                        <td><?php echo htmlentities($row['regDate']); ?></td>
                                        <td>
                                            <form method="post" action="complaint-details.php" style="display:inline;">
                                                <?php foreach($row as $key => $value): ?>
                                                    <input type="hidden" name="<?php echo $key; ?>" value="<?php echo htmlentities($value); ?>">
                                                <?php endforeach; ?>
                                                <input type="hidden" name="name" value="<?php echo htmlentities($row['name']); ?>">
                                                <button type="submit" class="btn btn-info btn-sm">View More Info</button>
                                            </form>

                                            <form method="post" style="display:inline; margin-left:5px;">
                                                <input type="hidden" name="complaintNumber" value="<?php echo $row['complaintNumber']; ?>">
                                                <input type="hidden" name="mark_pending" value="1">
                                                <button type="submit" class="btn btn-warning btn-sm">Mark as Pending</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include('include/footer.php'); ?>
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
</body>
</html>
