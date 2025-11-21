<?php
include('includes/config.php');

$userEmail = $_SESSION['login'];
$userQuery = mysqli_query($bd, "SELECT fullName FROM users WHERE userEmail='$userEmail'");
$userRow = mysqli_fetch_array($userQuery);

?>

<style>
    /* Sidebar container */
#sidebar {
  width: 250px;
  height: 100vh;
  background-color: #1f1f2e;
  color: #fff;
  position: fixed;
  top: 0;
  left: 0;
  overflow-y: auto;
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
  padding-top: 20px;
}

/* Header section */
.sidebar-header {
  text-align: center;
  padding: 10px 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.profile-pic {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  object-fit: cover;
  margin-bottom: 10px;
}

.username {
  font-size: 16px;
  font-weight: 600;
  margin: 0;
  margin-top: 5px;
}

/* Menu styling */
.sidebar-menu {
  list-style: none;
  padding: 0;
  margin: 20px 0;
}

.sidebar-menu li {
  margin: 5px 0;
}

.sidebar-menu a {
  display: block;
  padding: 12px 20px;
  color: #ccc;
  text-decoration: none;
  font-size: 15px;
  transition: background 0.3s, color 0.3s;
}

.sidebar-menu a i {
  margin-right: 10px;
  color: #888;
}

/* Hover effect */
.sidebar-menu a:hover {
  background-color: #2a2a3d;
  color: #fff;
}

/* Submenu styling */
.has-submenu > a::after {
  content: "▸";
  float: right;
  font-size: 12px;
  color: #888;
}

.submenu {
  list-style: none;
  padding-left: 20px;
  display: none;
}

.has-submenu:hover .submenu {
  display: block;
}

.submenu a {
  font-size: 14px;
  padding: 8px 20px;
  color: #aaa;
}

.submenu a:hover {
  background-color: #333;
  color: #fff;
}

</style>
<aside id="sidebar">
  <div class="sidebar-header">
    <a href="profile.php">
      <img src="assets/img/ui-sam.jpg" alt="User" class="profile-pic">
    </a>
    <h5 class="username"><?php echo htmlentities($userRow['fullName']); ?></h5>
  </div>

  <ul class="sidebar-menu">
    <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
    <li class="has-submenu">
      <a href="#"><i class="fa fa-cogs"></i> Account Settings</a>
      <ul class="submenu">
        <li><a href="profile.php">Profile</a></li>
        <li><a href="change-password.php">Change Password</a></li>
      </ul>
    </li>

    <li class="has-submenu">
      <a href="#"><i class="fa fa-edit"></i> Complaint</a>
      <ul class="submenu">
        <li><a href="register-complaint.php">Lodge Complaint</a></li>
        <li><a href="complaint-history.php">Complaint History</a></li>
      </ul>
    </li>

        <li class="has-submenu">
      <a href="#"><i class="fa fa-edit"></i> Services</a>
      <ul class="submenu">
        <li><a href="service-request.php">Request Services</a></li>
        <li><a href="service-history.php">Request History</a></li>
      </ul>
    </li>

    <li><a href="logout.php"><i class="fa fa-history"></i> Logout</a></li> 
  </ul>
</aside>
