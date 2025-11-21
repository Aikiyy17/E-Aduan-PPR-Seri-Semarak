<?php
session_start();
include('includes/config.php');
$successmsg = "";
$errormsg = "";

if(strlen($_SESSION['login'])==0){
    header('location:index.php');
} else {

if(isset($_POST['submit'])) {
    $uid = $_SESSION['id'];
    $category = $_POST['serviceCategory'];
    $subcategory = $_POST['subcategory'];
    $requestType = $_POST['requestType'];
    $description = $_POST['description'];
    $requestFile = $_FILES["requestFile"]["name"];

    move_uploaded_file($_FILES["requestFile"]["tmp_name"], "servicedocs/" . $requestFile);

    $query = mysqli_query($bd, "INSERT INTO tblservicerequests(userId, serviceCategory, subCategory, requestType, description, requestFile) 
        VALUES('$uid', '$category', '$subcategory', '$requestType', '$description', '$requestFile')");

    $sql = mysqli_query($bd, "SELECT requestNumber FROM tblservicerequests ORDER BY requestNumber DESC LIMIT 1");
    $row = mysqli_fetch_array($sql);
    $requestno = $row['requestNumber'];

    echo '<script>alert("Your service request has been submitted. Your request number is: ' . $requestno . '")</script>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>CMS | Service Request</title>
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
            <h3><i class="fa fa-angle-right"></i> Request a Service</h3>
            <div class="row mt">
                <div class="col-lg-10">
                    <div class="form-panel">

                        <?php if($successmsg) { ?>
                        <div class="alert alert-success alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <b>Success!</b> <?php echo htmlentities($successmsg); ?>
                        </div>
                        <?php } ?>

                        <?php if($errormsg) { ?>
                        <div class="alert alert-danger alert-dismissable">
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                            <b>Error!</b> <?php echo htmlentities($errormsg); ?>
                        </div>
                        <?php } ?>

                        <form class="form-horizontal style-form" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Service Category</label>
                                <div class="col-sm-4">
                                    <select name="serviceCategory" class="form-control" required>
                                        <option value="">Select Category</option>
                                        <option value="IT Support">IT Support</option>
                                        <option value="Maintenance">Maintenance</option>
                                        <option value="Cleaning">Cleaning</option>
                                        <option value="Security">Security</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <label class="col-sm-2 control-label">Subcategory</label>
                                <div class="col-sm-4">
                                    <select name="subcategory" class="form-control" required>
                                        <option value="">Select Subcategory</option>
                                        <option value="WIFI Problem">WIFI Problem</option>
                                        <option value="Hardware Issue">Hardware Issue</option>
                                        <option value="Software Installation">Software Installation</option>
                                        <option value="Aircon Repair">Aircon Repair</option>
                                        <option value="Light Bulb Replacement">Light Bulb Replacement</option>
                                        <option value="Trash Overflow">Trash Overflow</option>
                                        <option value="Unauthorized Access">Unauthorized Access</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Request Type</label>
                                <div class="col-sm-4">
                                    <select name="requestType" class="form-control" required>
                                        <option value="">Select Type</option>
                                        <option value="Urgent">Urgent</option>
                                        <option value="Normal">Normal</option>
                                        <option value="General Inquiry">General Inquiry</option>
                                    </select>
                                </div>

                                <label class="col-sm-2 control-label">Description</label>
                                <div class="col-sm-4">
                                    <input type="text" name="description" class="form-control" required maxlength="255">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="col-sm-2 control-label">Related File (if any)</label>
                                <div class="col-sm-6">
                                    <input type="file" name="requestFile" class="form-control">
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="col-sm-10" style="padding-left:25%">
                                    <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                                </div>
                            </div>
                        </form>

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
