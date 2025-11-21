<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
} else {
    date_default_timezone_set('Asia/Kuala_Lumpur');

    if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    mysqli_query($bd, "DELETE FROM announcements WHERE id='$id'");
    $_SESSION['msg'] = "Announcement deleted.";
    header("Location: view-announcement.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin | View Announcements</title>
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
                            <h3>Manage Announcements</h3>
                        </div>
                        <div class="module-body table">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Description</th>
                                        <th>Image</th>
                                        <th>Date Posted</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $query = mysqli_query($bd, "SELECT * FROM announcements ORDER BY date_posted DESC");
                                    $cnt = 1;
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>
                                    <tr>
                                        <td><?php echo htmlentities($cnt); ?></td>
                                        <td><?php echo htmlentities($row['title']); ?></td>
                                        <td><?php echo htmlentities($row['description']); ?></td>
                                        <td>
                                            <?php if(!empty($row['image'])) { ?>
                                                <img src="announcement_images/<?php echo htmlentities($row['image']); ?>" width="100">
                                            <?php } ?>
                                        </td>
                                        <td><?php echo htmlentities($row['date_posted']); ?></td>
                                        <td>
                                            <a href="edit-announcement.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm">Edit</a>
                                            <a href="view-announcement.php?del=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this announcement?');">Delete</a>
                                        </td>
                                    </tr>
                                    <?php $cnt++; } ?>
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
<?php } ?>
