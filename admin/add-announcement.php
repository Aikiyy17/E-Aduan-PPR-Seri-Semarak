<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
} else {
    date_default_timezone_set('Asia/Kuala_Lumpur');
    $currentTime = date('Y-m-d H:i:s');

    if(isset($_POST['submit'])){
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date_posted = date('Y-m-d');
        
        // Handle image upload
        $image_name = $_FILES['picture']['name'];
        $image_tmp = $_FILES['picture']['tmp_name'];
        $image_path = "announcement_images/" . $image_name;

        move_uploaded_file($image_tmp, $image_path);

        $query = mysqli_query($bd, "INSERT INTO announcements(title, description, image, date_posted) VALUES('$title', '$description', '$image_name', '$date_posted')");

        $_SESSION['msg'] = $query ? "Announcement added successfully." : "Error adding announcement.";
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | Add Announcement</title>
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
                            <h3>Add Announcement</h3>
                        </div>
                        <div class="module-body">
                            <?php if(isset($_SESSION['msg'])) { ?>
                                <div class="alert alert-info">
                                    <?php echo htmlentities($_SESSION['msg']); ?>
                                    <?php echo htmlentities($_SESSION['msg']=""); ?>
                                </div>
                            <?php } ?>

                            <form class="form-horizontal row-fluid" method="post" enctype="multipart/form-data">
                                <div class="control-group">
                                    <label class="control-label">Title</label>
                                    <div class="controls">
                                        <input type="text" name="title" class="span8" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Description</label>
                                    <div class="controls">
                                        <textarea name="description" class="span8" rows="5" required></textarea>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Picture</label>
                                    <div class="controls">
                                        <input type="file" name="picture" accept="image/*" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Date Posted</label>
                                    <div class="controls">
                                        <input type="text" name="date_posted" value="<?php echo date('Y-m-d'); ?>" class="span8" readonly>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <div class="controls">
                                        <button type="submit" name="submit" class="btn btn-primary">Add Announcement</button>
                                    </div>
                                </div>
                            </form>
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
<?php } ?>
