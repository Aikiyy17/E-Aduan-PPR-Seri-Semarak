<?php
include('related/config.php');
date_default_timezone_set('Asia/Kuala_Lumpur');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Announcements | E-Aduan PPR Seri Semarak</title>

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }

    .navbar-brand {
      font-weight: 600;
      letter-spacing: 1px;
    }

    .announcement-section {
      padding: 60px 20px;
      background-color: #f8f9fa;
      margin-top: 80px;
    }

    .announcement-card {
      background: #fff;
      border: 1px solid #ddd;
      border-radius: 10px;
      padding: 20px;
      margin-bottom: 30px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
    }

    .announcement-card img {
      max-width: 100%;
      height: auto;
      border-radius: 5px;
      margin-top: 15px;
    }

    .announcement-date {
      font-size: 0.9rem;
      color: #888;
    }

    footer {
      background-color: #343a40;
      color: white;
      padding: 20px 0;
      text-align: center;
      margin-top: 40px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container">
      <a class="navbar-brand" href="index.html">E-Aduan PPR Seri Semarak</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Announcement</a></li>
          <li class="nav-item"><a class="nav-link" href="Resident/login.php">Resident</a></li>
          <li class="nav-item"><a class="nav-link" href="Admin/index.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Announcement Section -->
  <div class="container announcement-section">
    <h2 class="text-center mb-5">Latest Announcements</h2>

    <?php
    $query = mysqli_query($bd, "SELECT * FROM announcements ORDER BY date_posted DESC");
    while($row = mysqli_fetch_array($query)) {
    ?>
    <div class="announcement-card">
      <h4><?php echo htmlentities($row['title']); ?></h4>
            <?php if(!empty($row['image'])) { ?>
        <img src="Admin/announcement_images/<?php echo htmlentities($row['image']); ?>" alt="Announcement Image" style="margin-bottom: 15px; border:1px solid gray;"> 
      <?php } ?>
      <p class="announcement-date">Posted on: <?php echo htmlentities($row['date_posted']); ?></p>
      <p><?php echo nl2br(htmlentities($row['description'])); ?></p>
    </div>
    <?php } ?>

  </div>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p class="mb-0">&copy; 2025 E-Aduan. All rights reserved.</p>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
