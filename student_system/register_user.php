
<?php include 'includes/header.php'; ?>

<div class="container mt-5">
  <h2>Create Account</h2>
  <form method="POST" action="register_user.php" enctype="multipart/form-data">
  <div class="form-group">
    <label>Username</label>
    <input type="text" name="username" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Password</label>
    <input type="password" name="password" class="form-control" required>
  </div>
  <div class="form-group">
    <label>Profile Picture</label>
    <input type="file" name="profile" class="form-control" accept="image/*" required>
  </div>
  <button type="submit" name="register" class="btn btn-success">Register</button>
</form>
</div>

<?php include 'includes/footer.php'; ?>

<?php
if (isset($_POST['register'])) {
  include 'connection.php';

  $user = $_POST['username'];
  $pass = $_POST['password'];
  $profile = $_FILES['profile'];

  // Check for duplicate username
  $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user'");
  if (mysqli_num_rows($check) > 0) {
    echo "Username already exists.";
    exit();
  }

  // Validate image size (max 1MB)
  if ($profile['size'] > 1048576) {
    echo "Image size must not exceed 1MB.";
    exit();
  }

  // Validate image type
  $valid_types = ['jpg', 'jpeg', 'png', 'gif'];
  $imageFileType = strtolower(pathinfo($profile['name'], PATHINFO_EXTENSION));
  if (!in_array($imageFileType, $valid_types)) {
    echo "Invalid image format.";
    exit();
  }

  // Check for duplicate image name
  $target_dir = "uploads/";
  $target_file = $target_dir . basename($profile['name']);
  if (file_exists($target_file)) {
    echo "An image with this name already exists. Please rename your file.";
    exit();
  }

  // Move uploaded file
  if (move_uploaded_file($profile['tmp_name'], $target_file)) {
    $ins = mysqli_query($conn, "INSERT INTO users(userid, username, password, image) VALUES ('', '$user', '$pass', '$target_file')");
    if ($ins) {
      header("Location: login.php");
      exit();
    } else {
      echo "User not created.";
    }
  } else {
    echo "Image upload failed.";
  }
}
?>