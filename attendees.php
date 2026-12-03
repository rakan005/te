<?php
include('config.php');include('functions.php');
require_admin();
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$w=get_workshop($id);
if(!$w) { page_error('Workshop not found.');go_to('admin_home.php'); }
$registrations=mysqli_query($conn,"SELECT * FROM registrations WHERE workshop_id=$id ORDER BY registration_date DESC");
$page_title='Workshop attendees';include('header.php');
?>
<main id="main-content"><section class="page-hero short-hero"><div class="container"><span class="kicker">ORGANIZER PORTAL</span><h1>Workshop attendees<span class="dot">.</span></h1><p><?php echo clean_text($w['title']); ?></p></div></section>
<section class="content-section"><div class="container"><a href="admin_home.php" class="back-link dark-link">← BACK TO DASHBOARD</a>
<div class="workspace-panel admin-list-panel"><div class="panel-heading"><div><h2>Student registrations</h2><p>Registered and cancelled records for this workshop.</p></div></div>
<div class="table-shell"><table class="data-table modern-table"><thead><tr><th>STUDENT</th><th>UNIVERSITY ID</th><th>EMAIL</th><th>REGISTRATION DATE</th><th>STATUS</th></tr></thead><tbody>
<?php if($registrations) { while($r=mysqli_fetch_assoc($registrations)) {
$student_id=(int)$r['student_id'];$s=get_row("SELECT * FROM students WHERE student_id=$student_id");if(!$s)continue;
?>
<tr><td><?php echo clean_text($s['full_name']); ?></td><td><?php echo clean_text($s['university_id']); ?></td><td><?php echo clean_text($s['university_email']); ?></td><td><?php echo clean_text($r['registration_date']); ?></td><td><span class="status <?php echo strtolower($r['status']); ?>"><?php echo clean_text($r['status']); ?></span></td></tr>
<?php } } ?></tbody></table></div></div></div></section></main><?php include('footer.php'); ?>
