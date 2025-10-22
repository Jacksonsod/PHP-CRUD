<?php
error_reporting(0);
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (!isset($_SESSION['username'])) {
  header("location:login.php");
}

include 'includes/header.php';
include 'includes/navbar.php';
include 'connection.php';
?>

<div class="container mt-4">
  <div class="row">
    <?php include 'includes/sidebar.php'; ?>
    <div class="col-md-9">
      <h2>Update Student</h2>

      <?php
      $id = $_GET['id'];
      $rows = mysqli_query($conn, "SELECT * FROM students WHERE id = '$id'");
      while ($result = mysqli_fetch_array($rows)) {
      ?>

      <form action="update.php" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $result['id']; ?>">

        <div class="form-group">
          <label>Firstname</label>
          <input type="text" name="firstname" value="<?php echo $result['fname']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Lastname</label>
          <input type="text" name="lastname" value="<?php echo $result['lname']; ?>" class="form-control" required>
        </div>

        <div class="form-group">
          <label>Gender</label><br>
          <input type="radio" name="gender" value="male" <?php if ($result['gender'] == 'male') echo 'checked'; ?>> Male
          <input type="radio" name="gender" value="female" <?php if ($result['gender'] == 'female') echo 'checked'; ?>> Female
        </div>

        <div class="form-group">
          <label>Phone</label>
          <input type="text" name="phone" value="<?php echo $result['phone']; ?>" class="form-control">
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="email" name="email" value="<?php echo $result['email']; ?>" class="form-control">
        </div>

        <div class="form-group">
          <label>Department</label>
          <select name="dep" class="form-control">
            <option value="ICT" <?php if ($result['department'] == 'ICT') echo 'selected'; ?>>ICT</option>
            <option value="Engineering" <?php if ($result['department'] == 'Engineering') echo 'selected'; ?>>Engineering</option>
            <option value="Business" <?php if ($result['department'] == 'Business') echo 'selected'; ?>>Business</option>
          </select>
        </div>

        <div class="form-group">
          <label>Hobbies</label>
          <textarea name="hobbies" class="form-control"><?php echo $result['hobbies']; ?></textarea>
        </div>

        <div class="form-group">
          <label>Transcript File (optional)</label><br>
          <?php if (!empty($result['transcript']) && file_exists($result['transcript'])): ?>
            <a href="<?php echo $result['transcript']; ?>" target="_blank">Current File</a><br>
          <?php endif; ?>
          <input type="file" name="transcript" class="form-control-file">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">Update Student</button>
      </form>

      <?php } ?>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>

<?php
if (isset($_POST['submit'])) {
  $id = $_POST['id'];
  $fname = $_POST['firstname'];
  $lname = $_POST['lastname'];
  $gender = $_POST['gender'];
  $phone = $_POST['phone'];
  $email = $_POST['email'];
  $dep = $_POST['dep'];
  $hob = $_POST['hobbies'];

  $transcript_path = null;
  $file = $_FILES['transcript'];

  if (!empty($file['name'])) {
    $allowed_types = ['pdf', 'doc', 'docx', 'txt'];
    $max_size = 50 * 1024;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $target_dir = "transcripts/";
    $target_file = $target_dir . basename($file['name']);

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

    if (move_uploaded_file($file['tmp_name'], $target_file)) {
      $transcript_path = $target_file;
    } else {
      echo "<div class='alert alert-danger text-center'>Transcript upload failed.</div>";
      exit();
    }
  }

  // Build update query
  $query = "UPDATE students SET fname='$fname', lname='$lname', gender='$gender', phone='$phone', email='$email', department='$dep', hobbies='$hob'";
  if ($transcript_path) {
    $query .= ", transcript='$transcript_path'";
  }
  $query .= " WHERE id='$id'";

  $update = mysqli_query($conn, $query);
  if ($update) {
    echo "<div class='alert alert-success text-center'>Student updated successfully.</div>";
  } else {
    echo "<div class='alert alert-danger text-center'>Update failed!</div>";
  }
}
?>