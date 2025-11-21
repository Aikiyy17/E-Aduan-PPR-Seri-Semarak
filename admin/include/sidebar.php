<?php
$role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
?>

<div class="span3">
    <div class="sidebar" style="background:#f8f8f8; padding:15px; border-right:1px solid #ddd; min-height:100vh;">

        <h4 style="margin-bottom:20px;">Admin Menu</h4>

        <ul class="nav nav-pills nav-stacked">
            <li><a href="dashboard.php"><i class="icon-dashboard"></i> Dashboard</a></li>

            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="collapse" href="#complaintMenu">
                    <i class="icon-warning-sign"></i> Manage Complaint <span class="pull-right icon-chevron-down"></span>
                </a>
                <ul id="complaintMenu" class="collapse">
                    <li><a href="notprocess-complaint.php">Not Processed</a></li>
                    <li><a href="inprocess-complaint.php">Pending</a></li>
                    <li><a href="closed-complaint.php">Closed</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="collapse" href="#serviceMenu">
                    <i class="icon-wrench"></i> Manage Services <span class="pull-right icon-chevron-down"></span>
                </a>
                <ul id="serviceMenu" class="collapse">
                    <li><a href="notprocess-service.php">Not Processed</a></li>
                    <li><a href="inprocess-service.php">Pending</a></li>
                    <li><a href="closed-service.php">Closed</a></li>
                </ul>
            </li>

            <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="collapse" href="#announcementMenu">
                    <i class="icon-bullhorn"></i> Manage Announcement <span class="pull-right icon-chevron-down"></span>
                </a>
                <ul id="announcementMenu" class="collapse">
                    <li><a href="add-announcement.php">Add Announcement</a></li>
                    <li><a href="view-announcement.php">View Announcement</a></li>
                </ul>
            </li>

            <?php if ($role === 'Super Admin') : ?>
                <li><a href="manage-users.php"><i class="icon-group"></i> Manage Admin</a></li>
                <li><a href="user-logs.php"><i class="icon-time"></i> User Login Log</a></li>
            <?php endif; ?>

            <li><a href="category.php"><i class="icon-folder-open"></i> Add Category</a></li>
            <li><a href="subcategory.php"><i class="icon-folder-open"></i> Add Sub-Category</a></li>
            <li><a href="logout.php"><i class="icon-signout"></i> Logout</a></li>
        </ul>

    </div>
</div>
