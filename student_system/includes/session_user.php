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