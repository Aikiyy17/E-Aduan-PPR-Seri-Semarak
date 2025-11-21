<?php
session_start();
include('include/config.php');
if(strlen($_SESSION['alogin'])==0 || $_SESSION['role'] !== 'Super Admin')
{   
    header('location:index.php');
}
else{
    date_default_timezone_set('Asia/Kolkata');// change according timezone
    $currentTime = date( 'd-m-Y h:i:s A', time () );

    // Handle Activate/Deactivate requests
    if (isset($_POST['activate'])) {
        $id = intval($_POST['id']);
        mysqli_query($bd, "UPDATE admin SET status='active' WHERE id=$id");
    }

    if (isset($_POST['deactivate'])) {
        $id = intval($_POST['id']);
        $check = mysqli_query($bd, "SELECT role FROM admin WHERE id=$id");
        $row   = mysqli_fetch_assoc($check);
        if ($row['role'] !== 'Super Admin') {
            mysqli_query($bd, "UPDATE admin SET status='inactive' WHERE id=$id");
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin | Manage Admins</title>
    <link type="text/css" href="bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link type="text/css" href="bootstrap/css/bootstrap-responsive.min.css" rel="stylesheet">
    <link type="text/css" href="css/theme.css" rel="stylesheet">
    <link type="text/css" href="images/icons/css/font-awesome.css" rel="stylesheet">
    <link type="text/css" href='http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600' rel='stylesheet'>
</head>
<body>
<?php include('include/header.php');?>

    <div class="wrapper">
        <div class="container">
            <div class="row">
<?php include('include/sidebar.php');?>             
            <div class="span9">
                    <div class="content">

    <div class="module">
        <div class="module-head">
            <h3>Manage Admins</h3>
        </div>
        <div class="module-body table">

            <br />

            <table cellpadding="0" cellspacing="0" border="0" 
                   class="datatable-1 table table-bordered table-striped display" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>

<?php 
$query=mysqli_query($bd, "SELECT * FROM admin");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?>                                  
                    <tr>
                        <td><?php echo htmlentities($cnt);?></td>
                        <td><?php echo htmlentities($row['username']);?></td>
                        <td><?php echo htmlentities($row['email']);?></td>
                        <td><?php echo htmlentities($row['role']);?></td>
                        <td>
                            <?php if($row['status'] === 'active'): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-danger">Inactive</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="post" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <?php if($row['role'] === 'Super Admin'): ?>
                                    <button type="button" class="btn btn-secondary btn-sm" disabled>
                                        <i class="icon-lock"></i> Protected
                                    </button>
                                <?php elseif($row['status'] === 'active'): ?>
                                    <button type="submit" name="deactivate" class="btn btn-warning btn-sm">
                                        <i class="icon-ban-circle"></i> Deactivate
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="activate" class="btn btn-success btn-sm">
                                        <i class="icon-ok"></i> Activate
                                    </button>
                                <?php endif; ?>
                            </form>
                        </td>
                    </tr>
<?php $cnt=$cnt+1; } ?>
                                        
            </table>
        </div>
    </div>                      

                        
                        
                    </div><!--/.content-->
                </div><!--/.span9-->
            </div>
        </div><!--/.container-->
    </div><!--/.wrapper-->

<?php include('include/footer.php');?>

    <script src="scripts/jquery-1.9.1.min.js" type="text/javascript"></script>
    <script src="scripts/jquery-ui-1.10.1.custom.min.js" type="text/javascript"></script>
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <script src="scripts/flot/jquery.flot.js" type="text/javascript"></script>
    <script src="scripts/datatables/jquery.dataTables.js"></script>
    <script>
        $(document).ready(function() {
            $('.datatable-1').dataTable();
            $('.dataTables_paginate').addClass("btn-group datatable-pagination");
            $('.dataTables_paginate > a').wrapInner('<span />');
            $('.dataTables_paginate > a:first-child').append('<i class="icon-chevron-left shaded"></i>');
            $('.dataTables_paginate > a:last-child').append('<i class="icon-chevron-right shaded"></i>');
        } );
    </script>
</body>
<?php } ?>
