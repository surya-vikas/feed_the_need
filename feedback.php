<?php
session_start();
include 'connection.php';

if (isset($_POST['send'])) {   // 👈 match your button name here
  $email = $_POST['email'];
  $name = $_POST['name'];
  $msg = $_POST['message'];

  $sanitized_emailid = mysqli_real_escape_string($connection, $email);
  $sanitized_name = mysqli_real_escape_string($connection, $name);
  $sanitized_msg = mysqli_real_escape_string($connection, $msg);

  $query = "INSERT INTO user_feedback (name, email, message) VALUES ('$sanitized_name', '$sanitized_emailid', '$sanitized_msg')";
  $query_run = mysqli_query($connection, $query);

  if ($query_run) {
      header("Location: contact.html");
      exit();
  } else {
      echo "<script>alert('Data not saved');</script>";
  }
}
?>
