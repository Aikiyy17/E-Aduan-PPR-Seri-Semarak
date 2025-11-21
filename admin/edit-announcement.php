<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
} else {
    $id = intval($_GET['id']);
    date_default_timezone_set('Asia/Kuala_Lumpur');

    if(isset($_POST['update'])){
        $title = $_POST['title'];
        $description = $_POST['description'];
        $date_posted = $_POST['date_posted'];

        // Handle image update
        $image_name = $_FILES['picture']['name'];
        if(!empty($image_name)){
            $image_tmp = $_FILES['picture']['tmp_name'];
            $image_path = "announcement_images/" . $image_name;
            move_uploaded_file($image_tmp, $image_path);
            $update = mysqli_query($bd, "UPDATE announcements SET title='$title', description='$description', image='$image_name', date_posted='$date_posted' WHERE id='$id'");
        } else {
            $update = mysqli_query($bd, "UPDATE announcements SET title='$title', description='$description', date_posted='$date_posted' WHERE id='$id'");
        }

        $_SESSION['msg'] = $update ? "Announcement updated." : "Update failed.";
        header("Location: view-announcement.php");
        exit;
    }

    $query = mysqli_query($bd, "SELECT * FROM announcements WHERE id='$id'");
    $row = mysqli_fetch_array($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Announcement</title>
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
                            <h3>Edit Announcement</h3>
                        </div>
                        <div class="module-body">
                            <form class="form-horizontal row-fluid" method="post" enctype="multipart/form-data">
                                <div class="control-group">
                                    <label class="control-label">Title</label>
                                    <div class="controls">
                                        <input type="text" name="title" value="<?php echo htmlentities($row['title']); ?>" class="span8" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Description</label>
                                    <div class="controls">
                                        <textarea name="description" class="span8" rows="5" required><?php echo htmlentities($row['description']); ?></textarea>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Current Image</label>
                                    <div class="controls">
                                        <?php if(!empty($row['image'])) { ?>
                                            <img src="announcement_images/<?php echo htmlentities($row['image']); ?>" width="150">
                                        <?php } ?>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Change Image</label>
                                    <div class="controls">
                                        <input type="file" name="picture" accept="image/*">
                                    </div>
                                </div>

                                <div class="control-group">
                                    <label class="control-label">Date Posted</label>
                                    <div class="controls">
                                        <input type="text" name="date_posted" value="<?php echo htmlentities($row['date_posted']); ?>" class="span8" required>
                                    </div>
                                </div>

                                <div class="control-group">
                                    <div class="controls">
                                        <button type="submit" name="update" class="btn btn-primary">Update</button>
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
