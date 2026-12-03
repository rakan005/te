<?php
include('config.php');include('functions.php');
require_admin();
$id=isset($_GET['id'])?(int)$_GET['id']:0;
$w=$id?get_workshop($id):false;
if($id && !$w) { page_error('Workshop not found.');go_to('admin_home.php'); }
$page_title=$w?'Edit workshop':'New workshop';
$categories=mysqli_query($conn,'SELECT * FROM categories ORDER BY category_name ASC');
$instructors=mysqli_query($conn,'SELECT * FROM instructors ORDER BY full_name ASC');
include('header.php');
?>
<main id="main-content"><section class="page-hero short-hero"><div class="container"><span class="kicker">ORGANIZER PORTAL</span><h1><?php echo $w?'Edit workshop':'Create workshop'; ?><span class="dot">.</span></h1></div></section>
<section class="content-section"><div class="container narrow-form"><a class="back-link dark-link" href="admin_home.php">← ALL WORKSHOPS</a>
<form action="save_workshop.php" method="post" class="settings-form">
<input type="hidden" name="workshop_id" value="<?php echo $id; ?>">
<label for="title">Title</label><input id="title" name="title" required maxlength="120" value="<?php echo $w?clean_text($w['title']):''; ?>">
<label for="description">Description</label><textarea id="description" name="description" required maxlength="255" rows="3"><?php echo $w?clean_text($w['description']):''; ?></textarea>
<label for="category_id">Category</label><select id="category_id" name="category_id" required>
<?php if($categories) { while($row=mysqli_fetch_assoc($categories)) { ?><option value="<?php echo (int)$row['category_id']; ?>" <?php if($w && $w['category_id']==$row['category_id'])echo 'selected'; ?>><?php echo clean_text($row['category_name']); ?></option><?php } } ?></select>
<label for="instructor_id">Instructor</label><select id="instructor_id" name="instructor_id" required>
<?php if($instructors) { while($row=mysqli_fetch_assoc($instructors)) { ?><option value="<?php echo (int)$row['instructor_id']; ?>" <?php if($w && $w['instructor_id']==$row['instructor_id'])echo 'selected'; ?>><?php echo clean_text($row['full_name']); ?></option><?php } } ?></select>
<div class="two-fields"><div><label for="workshop_date">Date</label><input id="workshop_date" type="date" name="workshop_date" required value="<?php echo $w?clean_text($w['workshop_date']):''; ?>"></div>
<div><label for="capacity">Capacity</label><input id="capacity" type="number" name="capacity" min="1" max="10000" required value="<?php echo $w?(int)$w['capacity']:20; ?>"></div></div>
<label for="location">Location</label><input id="location" name="location" required maxlength="100" value="<?php echo $w?clean_text($w['location']):''; ?>">
<button type="submit" class="btn btn-primary">SAVE WORKSHOP ↗</button></form></div></section></main><?php include('footer.php'); ?>
