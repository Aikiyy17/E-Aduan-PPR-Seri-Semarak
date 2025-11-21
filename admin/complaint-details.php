<?php
session_start();
if(strlen($_SESSION['alogin']) == 0){
    header('location:index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Complaint Details</title>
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
                    <div class="module">
                        <div class="module-head">
                            <h3>Complaint Details</h3>
                        </div>
                        <div class="module-body">
                            <table class="table table-bordered">
                                <tr><th>Complaint Number</th><td><?php echo htmlentities($_POST['complaintNumber']); ?></td></tr>
                                <tr><th>User ID</th><td><?php echo htmlentities($_POST['userId']); ?></td></tr>
                                <tr><th>Name</th><td><?php echo htmlentities($_POST['name']); ?></td></tr>
                                <tr><th>Category</th><td><?php echo htmlentities($_POST['category']); ?></td></tr>
                                <tr><th>Subcategory</th><td><?php echo htmlentities($_POST['subcategory']); ?></td></tr>
                                <tr><th>Complaint Type</th><td><?php echo htmlentities($_POST['complaintType']); ?></td></tr>
                                <tr><th>Topic</th><td><?php echo htmlentities($_POST['noc']); ?></td></tr>
                                <tr><th>Complaint Details</th><td><?php echo htmlentities($_POST['complaintDetails']); ?></td></tr>
                                <tr><th>Complaint File</th>
                                    <td>
                                        <?php 
                                        if(!empty($_POST['complaintFile'])){
                                            echo "<a href='../Resident/complaintdocs/" . htmlentities($_POST['complaintFile']) . "' target='_blank'>View File</a>";
                                        } else {
                                            echo "<em>No file</em>";
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr><th>Reg Date</th><td><?php echo htmlentities($_POST['regDate']); ?></td></tr>
                                <tr><th>Status</th><td><?php echo htmlentities($_POST['status']); ?></td></tr>
                                <tr><th>Last Updated</th><td><?php echo htmlentities($_POST['lastUpdationDate']); ?></td></tr>
                            </table>
                            <a href="notprocess-complaint.php" class="btn btn-primary">Back</a>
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
