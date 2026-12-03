<?php
// Chapter 4: SELECT + INSERT/UPDATE; Chapter 3: POST + Session.
include('config.php'); include('functions.php');
require_student();
if ($_SERVER['REQUEST_METHOD'] != 'POST') go_to('workshops.php');
$workshop_id=isset($_POST['workshop_id']) ? (int)$_POST['workshop_id'] : 0;
$student_id=(int)$_SESSION['user_id'];
$workshop=get_workshop($workshop_id);
if (!$workshop || !workshop_is_future($workshop)) {
  page_error('This workshop is not available.'); go_to('workshops.php');
}
if (available_seats($workshop) == 0) {
  page_error('This workshop has no available seats.'); go_to('workshop.php?id='.$workshop_id);
}
$existing=get_row("SELECT * FROM registrations WHERE student_id=$student_id AND workshop_id=$workshop_id");
if ($existing) {
  if ($existing['status'] == 'Registered') {
    page_error('You are already registered for this workshop.');
    go_to('workshop.php?id='.$workshop_id);
  }
  $registration_id=(int)$existing['registration_id'];
  $sql="UPDATE registrations SET status='Registered', registration_date=CURRENT_TIMESTAMP WHERE registration_id=$registration_id AND student_id=$student_id";
} else {
  $sql="INSERT INTO registrations (student_id,workshop_id,status) VALUES ($student_id,$workshop_id,'Registered')";
}
if (mysqli_query($conn,$sql)) flash_message('Registration completed successfully.');
else page_error('Registration failed. Please try again.');
go_to('user_home.php');
?>
