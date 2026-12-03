<?php
include('config.php'); include('functions.php');
require_student();
$page_title='My student dashboard';
$id=(int)$_SESSION['user_id'];
$student=get_row("SELECT * FROM students WHERE student_id=$id");
if (!$student) { page_error('Student not found.'); go_to('logout.php'); }
$registrations=mysqli_query($conn,"SELECT * FROM registrations WHERE student_id=$id ORDER BY registration_date DESC");
$total=0;$active_count=0;$cancelled_count=0;$upcoming_count=0;
if ($registrations) {
  while($r=mysqli_fetch_assoc($registrations)) {
    $total++;
    if ($r['status']=='Registered') {
      $active_count++;
      $w=get_workshop($r['workshop_id']);
      if ($w && workshop_is_future($w)) $upcoming_count++;
    } else $cancelled_count++;
  }
}
$registrations=mysqli_query($conn,"SELECT * FROM registrations WHERE student_id=$id ORDER BY registration_date DESC");
include('header.php');
?>
<main id="main-content" class="workspace-page">
<section class="workspace-heading student-heading"><div class="container workspace-heading-inner"><div><span class="kicker dark">STUDENT WORKSPACE</span><h1>Welcome back, <?php echo clean_text($student['full_name']); ?>.</h1><p>Your workshop registrations and learning journey.</p></div><a class="btn btn-primary" href="workshops.php">+ FIND A WORKSHOP</a></div></section>
<div class="workspace-content"><div class="container">
<div class="workspace-stats">
<div class="stat-tile"><div class="stat-tile-label">TOTAL REGISTRATIONS</div><strong><?php echo $total; ?></strong><small>All your sessions</small></div>
<div class="stat-tile"><div class="stat-tile-label">UPCOMING WORKSHOPS</div><strong><?php echo $upcoming_count; ?></strong><small>On your calendar</small></div>
<div class="stat-tile"><div class="stat-tile-label">ACTIVE RESERVATIONS</div><strong><?php echo $active_count; ?></strong><small>Confirmed sessions</small></div>
<div class="stat-tile"><div class="stat-tile-label">CANCELLED</div><strong><?php echo $cancelled_count; ?></strong><small>Cancelled sessions</small></div>
</div>
<div class="workspace-grid"><section class="workspace-panel registrations-panel"><div class="panel-heading"><div><span class="kicker dark">YOUR SESSIONS</span><h2>My registrations</h2></div><a class="text-link" href="workshops.php">Explore more →</a></div>
<div class="registrations-modern">
<?php if($registrations) { while($r=mysqli_fetch_assoc($registrations)) {
  $w=get_workshop($r['workshop_id']); if (!$w) continue;
?>
<article class="registration-item"><div class="date-tile"><strong><?php echo clean_text(date('d',strtotime($w['workshop_date']))); ?></strong><span><?php echo clean_text(date('M',strtotime($w['workshop_date']))); ?></span></div>
<div class="registration-info"><span class="track-tag"><?php echo clean_text(get_category($w['category_id'])); ?></span><h3><a href="workshop.php?id=<?php echo (int)$w['workshop_id']; ?>"><?php echo clean_text($w['title']); ?></a></h3><p><?php echo clean_text($w['location'].' · '.$w['workshop_date']); ?></p></div>
<div class="registration-side"><span class="status <?php echo strtolower($r['status']); ?>"><?php echo clean_text($r['status']); ?></span>
<?php if($r['status']=='Registered' && workshop_is_future($w)) { ?><form method="post" action="cancel_registration.php"><input type="hidden" name="registration_id" value="<?php echo (int)$r['registration_id']; ?>"><button class="subtle-button" type="submit">Cancel registration</button></form><?php } ?>
</div></article>
<?php } } ?>
<?php if($total == 0) { ?><div class="dashboard-empty"><h3>No registrations yet</h3><p>Start by exploring a workshop.</p><a class="btn btn-primary" href="workshops.php">EXPLORE WORKSHOPS</a></div><?php } ?>
</div></section>
<aside class="workspace-sidebar"><section class="workspace-panel profile-mini"><div class="profile-mini-top"><div class="avatar-circle">S</div><div><h3><?php echo clean_text($student['full_name']); ?></h3><span>Student profile</span></div></div><dl><div><dt>University ID</dt><dd><?php echo clean_text($student['university_id']); ?></dd></div><div><dt>Email</dt><dd><?php echo clean_text($student['university_email']); ?></dd></div><div><dt>Major</dt><dd><?php echo clean_text($student['major']); ?></dd></div></dl><a class="text-link" href="edit_profile.php">Edit profile →</a></section></aside>
</div></div></div></main>
<?php include('footer.php'); ?>
