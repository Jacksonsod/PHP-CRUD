<?php 
include 'includes/header.php'; 
?>
<?php include 'includes/navbar.php'; ?>

<div class="container mt-4">
  <h2 class="mb-4">Welcome, <?php echo $_SESSION['fname'] . " " . $_SESSION['lname'] ?>👋</h2>

  <div class="row">
    <!-- Quick Stats -->
    <div class="col-md-4">
      <div class="card text-white bg-primary mb-3">
        <div class="card-body">
          <h5 class="card-title">Total Students</h5>
          <p class="card-text display-4"></p>
        </div>
      </div>
    </div>

    <!-- Navigation Cards -->
    <div class="col-md-4">
      <div class="card border-info mb-3">
        <div class="card-body">
          <h5 class="card-title">Register a Student</h5>
          <p class="card-text">Add a new student to the system.</p>
          <a href="register.php" class="btn btn-info">Go to Register</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card border-success mb-3">
        <div class="card-body">
          <h5 class="card-title">View All Students</h5>
          <p class="card-text">See the list of all registered students.</p>
          <a href="students.php" class="btn btn-success">View Students</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Motivational Section -->
  <div class="mt-5 p-4 bg-light border rounded">
    <h4>💡 Tip of the Day</h4>
    <p>“Education is the most powerful weapon which you can use to change the world.”</p>
    <p class="text-muted">Keep empowering learners, one registration at a time.</p>
  </div>
</div>

<?php include 'includes/footer.php'; ?>