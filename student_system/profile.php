<?php
session_start();
include 'connection.php';

// Redirect if not logged in
if (!isset($_SESSION['username'])) {
  header("Location: login.php");
  exit();
}

$username = $_SESSION['username'];
$default_image = 'uploads/default.png';
$user_image = $default_image;

// Fetch user info
$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
$row = mysqli_fetch_assoc($query);

if ($row) {
  if (!empty($row['image']) && file_exists($row['image'])) {
    $user_image = $row['image'];
  }
} else {
  echo "User not found.";
  exit();
}
?>

<?php include 'includes/header.php'; ?>

<div class="container mt-5">
  <h2>Your Profile</h2>
  <div class="card mx-auto" style="max-width: 400px;">
    <img src="<?php echo $user_image; ?>" class="card-img-top" alt="Profile Picture" style="height: 300px; object-fit: cover;">
    <div class="card-body text-center">
      <h5 class="card-title"><?php echo "Username: " .  htmlspecialchars($row['username']); ?></h5>
      <p class="card-text"><strong>User ID:</strong> <?php echo $row['userid']; ?></p>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>