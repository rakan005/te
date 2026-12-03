<?php
if (!isset($page_title)) { $page_title = 'Campus Workshops'; }
if (!isset($active)) { $active = ''; }
?>
<!DOCTYPE html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo clean_text($page_title); ?> | Campus Workshops</title>
<link rel="stylesheet" href="assets/css/styles.css">
<script src="assets/js/main.js" defer></script>
</head><body id="page-top" class="<?php echo $active == 'home' ? 'is-home' : 'is-interior'; ?>">
<a class="skip-link" href="#main-content">Skip to content</a>
<nav class="site-nav <?php echo $active == 'home' ? '' : 'scrolled'; ?>" id="siteNav">
 <div class="container nav-inner">
 <a class="brand" href="index.php"><span class="brand-mark">C</span> CAMPUS<span class="brand-light">/WORKSHOPS</span></a>
 <button class="nav-toggle" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="menu">☰</button>
 <div class="nav-links" id="menu">
 <a href="index.php">Home</a><a href="workshops.php">Workshops</a>
 <?php if (is_student()) { ?>
   <a href="user_home.php">My dashboard</a><a href="edit_profile.php">Profile</a><a class="nav-action" href="logout.php">Log out</a>
 <?php } elseif (is_admin()) { ?>
   <a href="admin_home.php">Organizer dashboard</a><a href="admin_workshop.php">Add workshop</a><a class="nav-action" href="logout.php">Log out</a>
 <?php } else { ?>
   <a href="login.php">Student login</a><a class="nav-action" href="register.php">Join campus ↗</a>
 <?php } ?>
 </div></div>
</nav>
<?php
if (isset($_SESSION['message'])) {
  echo '<div class="container flash-container"><div class="alert alert-success">' . clean_text($_SESSION['message']) . '</div></div>';
  unset($_SESSION['message']);
}
if (isset($_SESSION['error'])) {
  echo '<div class="container flash-container"><div class="alert alert-error">' . clean_text($_SESSION['error']) . '</div></div>';
  unset($_SESSION['error']);
}
?>
