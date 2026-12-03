<?php
include('config.php');
include('functions.php');
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$workshop = get_workshop($id);
if (!$workshop) { http_response_code(404); echo 'Workshop not found. <a href="workshops.php">Go back</a>'; exit(); }
$seats = available_seats($workshop);
$upcoming = workshop_is_future($workshop);
$registered = false;
if (is_student()) {
  $student_id=(int)$_SESSION['user_id'];
  $old=get_row("SELECT * FROM registrations WHERE student_id=$student_id AND workshop_id=$id AND status='Registered'");
  if ($old) $registered=true;
}
$page_title=$workshop['title'];
include('header.php');
?>
<main id="main-content">
<section class="page-hero detail-hero"><div class="container"><a class="back-link" href="workshops.php">← BACK TO WORKSHOPS</a><span class="kicker"><?php echo clean_text(get_category($workshop['category_id'])); ?> / CAMPUS SESSION</span><h1><?php echo clean_text($workshop['title']); ?><span class="dot">.</span></h1><p><?php echo clean_text($workshop['description']); ?></p></div></section>
<section class="content-section detail-section"><div class="container detail-layout"><div class="detail-main"><span class="kicker dark">LEARN BY DOING</span><h2>About this workshop</h2><p><?php echo clean_text($workshop['description']); ?></p>
<div class="detail-divider"></div><h3>Workshop information</h3>
<div class="info-grid">
<div><span>DATE</span><strong><?php echo clean_text($workshop['workshop_date']); ?></strong></div>
<div><span>LOCATION</span><strong><?php echo clean_text($workshop['location']); ?></strong></div>
<div><span>INSTRUCTOR</span><strong><?php echo clean_text(get_instructor($workshop['instructor_id'])); ?></strong></div>
<div><span>CATEGORY</span><strong><?php echo clean_text(get_category($workshop['category_id'])); ?></strong></div>
</div></div>
<aside class="booking-panel enhanced-booking"><span class="kicker dark">YOUR NEXT LEARNING SESSION</span><h3><?php echo clean_text($workshop['title']); ?></h3>
<div class="capacity-stat"><strong><?php echo $seats; ?></strong><span>seats still available / <?php echo (int)$workshop['capacity']; ?> total</span></div>
<?php if (!$upcoming) { ?><p>This workshop has ended.</p>
<?php } elseif ($registered) { ?><p class="booking-status">You're already registered.</p><a class="btn btn-secondary" href="user_home.php">MY DASHBOARD</a>
<?php } elseif ($seats == 0) { ?><p>This workshop is fully booked.</p>
<?php } elseif (!is_student()) { ?><p>Sign in as a student to reserve your spot.</p><a class="btn btn-primary" href="login.php">STUDENT LOGIN ↗</a>
<?php } else { ?><form method="post" action="register_workshop.php"><input type="hidden" name="workshop_id" value="<?php echo $id; ?>"><button type="submit" class="btn btn-primary">RESERVE MY SEAT ↗</button></form><?php } ?>
</aside></div></section></main><?php include('footer.php'); ?>
