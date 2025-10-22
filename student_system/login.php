<?php
session_start();
include 'connection.php';
include 'includes/header.php';

// Handle login
if (isset($_POST['login'])) {
  $user = $_POST['username'];
  $pass = $_POST['password'];

  $sel = mysqli_query($conn, "SELECT * FROM users WHERE username = '$user' AND password = '$pass'");
  if (mysqli_num_rows($sel) > 0) {
    $row = mysqli_fetch_assoc($sel);

    // Match credentials
    if ($pass === strval($row['password']) && $user === $row['username']) {
      $_SESSION['username'] = $user;
      $_SESSION['fname'] = $row['fname'];     // Make sure your DB column is 'fname'
      $_SESSION['lname'] = $row['lname'];     // Make sure your DB column is 'lname'
      header("Location: students.php");
      exit();
    } else {
      echo "<div class='alert alert-danger text-center'>Invalid credentials</div>";
    }
  } else {
    echo "<div class='alert alert-warning text-center'>User not found</div>";
  }
}
?>

<div class="container mt-5">
  <h2>Login</h2>
  <form method="POST" action="">
    <div class="form-group">
      <label>Username</label>
      <input type="text" name="username" class="form-control" required>
    </div>
    <div class="form-group">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required>
    </div>
    <button type="submit" name="login" class="btn btn-primary">Login</button>
  </form>
  <p class="mt-3">Don't have an account? <a href="register_user.php">Register here</a></p>
</div>

<?php include 'includes/footer.php'; ?>