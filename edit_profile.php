<?php
include('config.php');include('functions.php');
require_student();
$id=(int)$_SESSION['user_id'];
$student=get_row("SELECT * FROM students WHERE student_id=$id");
if(!$student) go_to('logout.php');
if ($_SERVER['REQUEST_METHOD']=='POST') {
 $name=isset($_POST['full_name'])?sql_text($_POST['full_name']):'';
 $major=isset($_POST['major'])?sql_text($_POST['major']):'';
 if ($name!='' && $major!='' && strlen($name)<=100 && strlen($major)<=80) {
  $sql="UPDATE students SET full_name='$name',major='$major' WHERE student_id=$id";
  if(mysqli_query($conn,$sql)) { flash_message('Profile updated.');go_to('user_home.php'); }
 }
 page_error('Please provide a valid name and major.');go_to('edit_profile.php');
}
$page_title='Edit student profile';include('header.php');
?>
<main id="main-content"><section class="page-hero short-hero"><div class="container"><span class="kicker">STUDENT PROFILE</span><h1>Edit your profile<span class="dot">.</span></h1></div></section><section class="content-section"><div class="container narrow-form"><form class="settings-form" action="edit_profile.php" method="post">
<label>University ID</label><input value="<?php echo clean_text($student['university_id']); ?>" disabled>
<label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="100" required value="<?php echo clean_text($student['full_name']); ?>">
<label>University email</label><input value="<?php echo clean_text($student['university_email']); ?>" disabled>
<label for="major">Major</label><input id="major" name="major" maxlength="80" required value="<?php echo clean_text($student['major']); ?>">
<button class="btn btn-primary" type="submit">SAVE CHANGES</button></form></div></section></main><?php include('footer.php'); ?>
