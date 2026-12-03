<?php
// Chapter 4 Part 3: update a selected database row.
include('config.php'); include('functions.php');
require_student();
if ($_SERVER['REQUEST_METHOD'] != 'POST') go_to('user_home.php');
$registration_id=isset($_POST['registration_id']) ? (int)$_POST['registration_id'] : 0;
$student_id=(int)$_SESSION['user_id'];
$registration=get_row("SELECT * FROM registrations WHERE registration_id=$registration_id AND student_id=$student_id");
if (!$registration || $registration['status']!='Registered') {
  page_error('Registration not found or already cancelled.'); go_to('user_home.php');
}
$workshop=get_workshop($registration['workshop_id']);
if (!$workshop || !workshop_is_future($workshop)) {
  page_error('Past workshop registrations cannot be cancelled.'); go_to('user_home.php');
}
$sql="UPDATE registrations SET status='Cancelled' WHERE registration_id=$registration_id AND student_id=$student_id";
if (mysqli_query($conn,$sql)) flash_message('Your registration has been cancelled.');
else page_error('Could not cancel the registration.');
go_to('user_home.php');
?>
