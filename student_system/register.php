<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>
<?php
if (!isset($_SESSION['username'])) {
  header("location:login.php");
}
?>
<div class="container mt-4">
  <div class="row">
    <?php include 'includes/sidebar.php'; ?>
    <div class="col-md-9">
      <h2>Register Student</h2>
      <form action="register.php" method="POST" enctype="multipart/form-data">
        <div class="form-group">
          <label>Firstname</label>
          <input type="text" name="firstname" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Lastname</label>
          <input type="text" name="lastname" class="form-control" required>
        </div>
        <div class="form-group">
          <label>Gender</label><br>
          <input type="radio" name="gender" value="Male" required> Male
          <input type="radio" name="gender" value="Female"> Female
        </div>
        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" class="form-control">
        </div>
        <div class="form-group">
          <label>Department</label>
          <select name="dep" class="form-control">
            <option>ICT</option>
            <option>Engineering</option>
            <option>Business</option>
          </select>
        </div>
        <div class="form-group">
          <label>Hobbies</label>
          <textarea name="hobbies" class="form-control"></textarea>
        </div>
        <div class="form-group">
          <label>Marks</label>
          <input type="number" name="marks" class="form-control" required min="0" max="100">
        </div>
        <div class="form-group">
          <label>Transcript File</label>
          <input type="file" name="transcript" class="form-control-file" required>
        </div>
        <button type="submit" name="submit" class="btn btn-primary">Register</button>
      </form>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<?php

include 'connection.php';

// Status classification
function calculateStatus($marks) {
  if ($marks >= 70) return 'High';
  elseif ($marks >= 40) return 'Middle';
  else return 'Low';
}
if (isset($_POST['submit'])) {
  $fname = $_POST['firstname'];
  $lname = $_POST['lastname'];
  $gender = $_POST['gender'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $dep = $_POST['dep'];
  $hob = $_POST['hobbies'];
  $marks = $_POST['marks'];
  $status = calculateStatus($marks);

  // Transcript upload
  $file = $_FILES['transcript'];
  $allowed_types = ['pdf', 'doc', 'docx', 'txt'];
  $max_size = 50 * 1024; // 50KB
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
  $target_dir = "transcripts/";
  $target_file = $target_dir . basename($file['name']);

  // Validate file
  if (!in_array($ext, $allowed_types)) {
    echo "<div class='alert alert-danger text-center'>Invalid file format.</div>";
    exit();
  }
  if ($file['size'] > $max_size) {
    echo "<div class='alert alert-warning text-center'>File exceeds 50KB limit.</div>";
    exit();
  }
  if (file_exists($target_file)) {
    echo "<div class='alert alert-info text-center'>File already exists. Please rename it.</div>";
    exit();
  }

  // Move file and insert data
  if (move_uploaded_file($file['tmp_name'], $target_file)) {
    $ins = mysqli_query($conn, "INSERT INTO students VALUES ('','$fname','$lname','$gender','$phone','$email','$dep','$hob','$marks','$status','$target_file')");
    if ($ins) {
      echo "<div class='alert alert-success text-center'>Student registered successfully with status: $status</div>";
    } else {
      echo "<div class='alert alert-danger text-center'>Registration failed!</div>";
    }
  } else {
    echo "<div class='alert alert-danger text-center'>Transcript upload failed.</div>";
  }
}
?>