<?php
include 'connection.php';

$status = $_GET['status'] ?? 'All';
$format = $_GET['format'] ?? 'csv';

// Fetch data
$query = ($status === 'All') ? "SELECT * FROM students" : "SELECT * FROM students WHERE status='$status'";
$result = mysqli_query($conn, $query);

// Prepare data
$students = [];
while ($row = mysqli_fetch_assoc($result)) {
  $students[] = [
    'Name' => $row['fname'] . ' ' . $row['lname'],
    'Marks' => $row['marks'],
    'Status' => $row['status']
  ];
}

// Export as CSV
if ($format === 'csv') {
  header('Content-Type: text/csv');
  header('Content-Disposition: attachment; filename="students.csv"');

  $output = fopen('php://output', 'w');
  fputcsv($output, ['Name', 'Marks', 'Status']);
  foreach ($students as $student) {
    fputcsv($output, $student);
  }
  fclose($output);
  exit();
}

// PDF not supported
if ($format === 'pdf') {
  echo "<div style='margin: 2rem; text-align: center; font-family: sans-serif;'>
          <h3 style='color: red;'>PDF export is currently unavailable.</h3>
          <p>Please install <strong>FPDF</strong> or use the CSV export option.</p>
          <a href='export.php?format=csv&status=$status' style='color: green;'>Download CSV instead</a>
        </div>";
  exit();
}

// Invalid format
echo "<div style='margin: 2rem; text-align: center; font-family: sans-serif;'>
        <h3 style='color: red;'>Invalid export format specified.</h3>
      </div>";
?>