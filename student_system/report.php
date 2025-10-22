<?php
include 'connection.php';
$status = $_GET['status'] ?? 'All';

$query = ($status === 'All') ? "SELECT * FROM students" : "SELECT * FROM students WHERE status='$status'";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Student Status Report</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

  <style>
    @media print {
      body * {
        visibility: hidden;
      }
      #printable, #printable * {
        visibility: visible;
      }
      #printable {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
      }
    }
  </style>
</head>
<body>
<?php include './includes/navbar.php'; ?>

<div class="container mt-4">
  <h2 class="text-center text-success">Student Status Report</h2>
  <form method="GET" action="report.php" class="form-inline justify-content-center mb-3 no-print">
    <label class="mr-2">Filter by Status:</label>
    <select name="status" class="form-control mr-2">
      <option value="All" <?php if ($status === 'All') echo 'selected'; ?>>All</option>
      <option value="High" <?php if ($status === 'High') echo 'selected'; ?>>High</option>
      <option value="Middle" <?php if ($status === 'Middle') echo 'selected'; ?>>Middle</option>
      <option value="Low" <?php if ($status === 'Low') echo 'selected'; ?>>Low</option>
    </select>
    <button type="submit" class="btn btn-primary">Apply</button>
  </form>
  <div id="printable">
    <table class="table table-bordered table-striped">
      <thead class="thead-dark">
        <tr>
          <th>Name</th>
          <th>Marks</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['fname'] . ' ' . $row['lname']; ?></td>
            <td><?php echo $row['marks']; ?></td>
            <td>
              <?php
                $badge = ($row['status'] === 'High') ? 'success' :
                         (($row['status'] === 'Middle') ? 'warning' : 'danger');
              ?>
              <span class="badge badge-<?php echo $badge; ?>"><?php echo $row['status']; ?></span>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
  <div class="text-center mt-3 no-print">
    <a href="export.php?format=pdf&status=<?php echo $status; ?>" class="btn btn-outline-danger mr-2">Export PDF</a>
    <a href="export.php?format=csv&status=<?php echo $status; ?>" class="btn btn-outline-success mr-2">Export CSV</a>
    <button onclick="window.print()" class="btn btn-outline-primary">Print Report</button>
  </div>
</div>
</body>
</html>