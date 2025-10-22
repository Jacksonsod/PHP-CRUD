<?php
error_reporting(0);
include 'includes/header.php';
include 'includes/navbar.php';
include 'includes/session_user.php';
include 'connection.php';
?>
<?php
if (!isset($_SESSION['username'])) {
  header("location:login.php");
}
?>
<div class="container mt-4">
  <div class="row">
    <?php include 'includes/sidebar.php'; ?>
    <div class="col-md-9" style="margin-right: 1cm;">
      <h2 style="color: darkgreen; text-transform: capitalize;">
        <?php echo "Welcome " . $_SESSION['fname'] . " " . $_SESSION['lname']; ?>
      </h2>
      <center><h2>All Registered Students</h2></center>

      <table class="table table-bordered table-striped">
        <thead class="thead-dark">
          <tr>
            <th>Firstname</th>
            <th>Lastname</th>
            <th>Gender</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Department</th>
            <th>Hobbies</th>
            <th>Transcript</th>
            <th colspan="2">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $rows = mysqli_query($conn, "SELECT * FROM students ORDER BY fname ASC");
          while ($result = mysqli_fetch_array($rows)) {
          ?>
          <tr>
            <td><?php echo $result['fname']; ?></td>
            <td><?php echo $result['lname']; ?></td>
            <td><?php echo $result['gender']; ?></td>
            <td><?php echo $result['phone']; ?></td>
            <td><?php echo $result['email']; ?></td>
            <td><?php echo $result['department']; ?></td>
            <td><?php echo $result['hobbies']; ?></td>
            <td>
              <?php if (!empty($result['transcript']) && file_exists($result['transcript'])): ?>
                <a href="<?php echo $result['transcript']; ?>" target="_blank" class="btn btn-info btn-sm">View</a>
              <?php else: ?>
                <span class="text-muted">No file</span>
              <?php endif; ?>
            </td>
            <td><a href="update.php?id=<?php echo $result['id']; ?>" class="btn btn-warning btn-sm">Edit</a></td>
            <td>
            <a href="delete.php?id=<?php echo $result['id']; ?>"
               class="btn btn-danger btn-sm"
               onclick="return confirm('Are you sure you want to delete this student?');">
               Delete
            </a>
          </td>
          </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>