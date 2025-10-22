<?php
session_start();
include 'connection.php';

$default_image = 'uploads/default.png';
$user_image = $default_image;

if (isset($_SESSION['username'])) {
  $username = $_SESSION['username'];
  $query = mysqli_query($conn, "SELECT image FROM users WHERE username = '$username'");
  if ($row = mysqli_fetch_assoc($query)) {
    if (!empty($row['image']) && file_exists($row['image'])) {
      $user_image = $row['image'];
    }
  }
}
?>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">Student Management System</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarContent"
    aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarContent">
    <ul class="navbar-nav mr-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      <li class="nav-item"><a class="nav-link" href="students.php">All Students</a></li>
       <li class="nav-item"><a class="nav-link" href="report.php">Report</a></li>
    </ul>

    <?php if (isset($_SESSION['username'])): ?>
    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="profileDropdown" role="button"
          data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <img src="<?php echo $user_image; ?>" alt="Profile" class="rounded-circle" width="30" height="30">
          <span class="ml-2"><?php //echo htmlspecialchars($_SESSION['username']); ?></span>
        </a>
        <div class="dropdown-menu dropdown-menu-right" aria-labelledby="profileDropdown">
          <a class="dropdown-item" href="profile.php">Profile</a>
          <a class="dropdown-item" href="logout.php">Logout</a>
        </div>
      </li>
    </ul>
    <?php endif; ?>
  </div>
</nav>
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>