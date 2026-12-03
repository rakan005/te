<?php
// Chapter 3: POST form; Chapter 4 Part 2: INSERT with mysqli_query().
include('config.php');
include('functions.php');
if ($_SERVER['REQUEST_METHOD'] != 'POST') go_to('register.php');
$id = isset($_POST['university_id']) ? sql_text($_POST['university_id']) : '';
$name = isset($_POST['full_name']) ? sql_text($_POST['full_name']) : '';
$email = isset($_POST['university_email']) ? sql_text($_POST['university_email']) : '';
$major = isset($_POST['major']) ? sql_text($_POST['major']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
if ($id == '' || $name == '' || $email == '' || $major == '' || strlen($password) < 8 || 
                                              !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  page_error('Please complete the form correctly. Password must contain at least 8 characters.');
  go_to('register.php');
}
if (strlen($id) > 20 || strlen($name) > 100 || strlen($email) > 120 || strlen($major) > 80) {
  page_error('One of the fields is too long.');
  go_to('register.php');
}
// Extra safety: passwords are stored as hashes, not plain text (unlike the lecture demo).
$hash = sql_text(password_hash($password, PASSWORD_DEFAULT));
$sql = "INSERT INTO students (university_id,full_name,university_email,major,password_hash) VALUES ('$id','$name','$email','$major','$hash')";
$result = mysqli_query($conn, $sql);
if ($result) {
  flash_message('Your account was created. You can now sign in.');
  go_to('login.php');
}
page_error('Could not create account. University ID or email may already exist.');
go_to('register.php');
?>