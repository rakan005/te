<?php
// Chapter 5: login, role checking, sessions, and redirect.
include('config.php'); include('functions.php');
if ($_SERVER['REQUEST_METHOD'] != 'POST') go_to('login.php');
$email = isset($_POST['email']) ? sql_text($_POST['email']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$role = isset($_POST['role']) && $_POST['role'] == 'admin' ? 'admin' : 'student';
if ($role == 'admin') {
  $row=get_row("SELECT * FROM instructors WHERE email='$email'");
  $return_page='admin_login.php';
} else {
  $row=get_row("SELECT * FROM students WHERE university_email='$email'");
  $return_page='login.php';
}
if ($row && isset($row['password_hash']) && $row['password_hash'] != '' && password_verify($password,$row['password_hash'])) {
  session_regenerate_id(true);
  $_SESSION['role']=$role;
  $_SESSION['name']=$row['full_name'];
  $_SESSION['user_id']=$role=='admin' ? (int)$row['instructor_id'] : (int)$row['student_id'];
  if ($role == 'admin') go_to('admin_home.php');
  go_to('user_home.php');
}
page_error('Incorrect email or password.');
go_to($return_page);
?>
