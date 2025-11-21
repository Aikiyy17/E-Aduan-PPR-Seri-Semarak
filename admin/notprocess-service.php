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
if(isset($_POST['mark_pending']) && isset($_POST['requestNumber'])){
    $rid = $_POST['requestNumber'];
    $update = mysqli_query($bd, "UPDATE tblservicerequests SET status = 'pending', lastUpdationDate = NOW() WHERE requestNumber = '$rid'");
    if($update){
        $_SESSION['msg'] = "Service request #$rid marked as pending.";
    } else {
        $_SESSION['msg'] = "Failed to update service request.";
    }
    header('Location: notprocess-service.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Not Processed Services</title>
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link href="css/theme.css" rel="stylesheet">
    <link href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600" rel="stylesheet">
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
                            <h3>Not Processed Services</h3>
                        </div>
                        <div class="module-body table">
                            <table class="table table-bordered table-striped datatable-1">
                                <thead>
                                    <tr>
                                        <th>Service No</th>
                                        <th>Requester Name</th>
                                        <th>Reg Date</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $query = mysqli_query($bd, "SELECT tblservicerequests.*, users.fullName AS name FROM tblservicerequests JOIN users ON users.id = tblservicerequests.userId WHERE tblservicerequests.status IS NULL");
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlentities($row['requestNumber']); ?></td>
                                        <td><?php echo htmlentities($row['name']); ?></td>
                                        <td><?php echo htmlentities($row['regDate']); ?></td>
                                        <td><span class="label label-danger">Not Processed</span></td>
                                        <td>
                                            <form method="post" action="service-details.php" style="display:inline;">
                                                <?php foreach($row as $key => $value): ?>
                                                    <input type="hidden" name="<?php echo $key; ?>" value="<?php echo htmlentities($value); ?>">
                                                <?php endforeach; ?>
                                                <input type="hidden" name="name" value="<?php echo htmlentities($row['name']); ?>">
                                                <button type="submit" class="btn btn-info btn-sm">View More Info</button>
                                            </form>

                                            <form method="post" style="display:inline; margin-left:5px;">
                                                <input type="hidden" name="requestNumber" value="<?php echo $row['requestNumber']; ?>">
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
                </div><!--/.content-->
            </div><!--/.span9-->
        </div>
    </div><!--/.container-->
</div><!--/.wrapper-->

<?php include('include/footer.php'); ?>
<script src="scripts/jquery-1.9.1.min.js"></script>
<script src="bootstrap/js/bootstrap.min.js"></script>
<script src="scripts/datatables/jquery.dataTables.js"></script>
<script>
    $(document).ready(function() {
        $('.datatable-1').dataTable();
        $('.dataTables_paginate').addClass("btn-group datatable-pagination");
        $('.dataTables_paginate > a').wrapInner('<span />');
        $('.dataTables_paginate > a:first-child').append('<i class="icon-chevron-left shaded"></i>');
        $('.dataTables_paginate > a:last-child').append('<i class="icon-chevron-right shaded"></i>');
    });
</script>
</body>
</html>
