<?php
include 'connection.php';
$id = $_GET['id'];
$del = mysqli_query($conn,"DELETE FROM students where id = '$id'");
if($del)
{
    header("Location:students.php");
}
else
    echo "Not deleted";
?>