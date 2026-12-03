<?php
include('config.php');
include('functions.php');
$page_title='Discover. Learn. Grow.';
$active='home';
// Chapter 4 Part 4: simple COUNT report.
$today=date('Y-m-d');
$total_row=get_row("SELECT COUNT(*) AS total FROM workshops WHERE workshop_date >= '$today'");
$total_upcoming = $total_row ? $total_row['total'] : 0;
$cat_row=get_row("SELECT COUNT(*) AS total FROM categories");
$total_categories = $cat_row ? $cat_row['total'] : 0;
$featured=mysqli_query($conn,"SELECT * FROM workshops WHERE workshop_date >= '$today' ORDER BY workshop_date ASC");
include('header.php');
?>
<main id="main-content">
<header class="masthead hybrid-masthead"><div class="masthead-vignette"></div>
<div class="container hero-layout"><div class="masthead-content"><span class="eyebrow"><span class="eyebrow-line"></span> YOUR CAMPUS. YOUR NEXT SKILL.</span>
<h1>LEARN.<br><span>BUILD.</span><br>CONNECT.</h1><p>Discover practical university workshops, reserve your spot, and build skills with your campus community.</p>
<div class="hero-buttons"><a class="btn btn-primary" href="workshops.php">FIND A WORKSHOP ↗</a><a class="hero-secondary" href="#experience">How it works ↓</a></div>
<div class="hero-trust"><span class="status-dot"></span> Workshop registration made simple</div></div></div>
<div class="hero-bottom-bar"><div class="container hero-bottom-inner"><span>CAMPUS WORKSHOP REGISTRATION SYSTEM</span><span>DISCOVER / REGISTER / GROW</span><a href="#about">SCROLL TO EXPLORE ↓</a></div></div>
</header>
<section class="home-quickbar"><div class="container quickbar-grid"><div class="quick-stat"><b><?php echo (int)$total_upcoming; ?></b><span>Upcoming sessions</span></div><div class="quick-stat"><b><?php echo (int)$total_categories; ?></b><span>Learning tracks</span></div><div class="quick-stat"><b>01</b><span>Connected campus</span></div><a href="workshops.php" class="quickbar-action"><span>Explore all workshops</span><strong>↗</strong></a></div></section>
<section class="about-section compact-about" id="about"><div class="container narrow text-center"><span class="kicker">LEARNING IS BETTER TOGETHER</span><h2>Your learning journey,<br><em>all in one place.</em></h2><p>Browse upcoming workshops, find what inspires you, and manage every registration in one simple campus website.</p></div></section>
<section class="workshops-section home-sessions" id="workshops"><div class="container"><div class="section-heading"><div><span class="kicker dark">UPCOMING ON CAMPUS</span><h2>Upcoming sessions<span class="dot">.</span></h2><p>Small sessions. Real skills. New opportunities.</p></div><a class="text-link" href="workshops.php">Browse the full catalog →</a></div>
<div class="session-grid">
<?php if($featured) { $shown=0; while($workshop=mysqli_fetch_assoc($featured)) { if($shown<3) { workshop_card($workshop); $shown++; } } } ?>
</div></div></section>
<section class="feature-section" id="experience"><div class="container"><div class="section-heading"><div><span class="kicker dark">HOW IT WORKS</span><h2>Three steps to your next skill<span class="dot">.</span></h2></div></div><div class="journey-grid"><article class="journey-card"><span class="journey-no">01</span><h3>Discover a workshop</h3><p>Search by title, select a category, and see the available seats.</p></article><article class="journey-card"><span class="journey-no">02</span><h3>Reserve your spot</h3><p>Create a student account and register for a session.</p></article><article class="journey-card"><span class="journey-no">03</span><h3>Stay organized</h3><p>Track and cancel your registrations from your dashboard.</p></article></div></div></section>
<section class="cta-section hybrid-cta"><div class="container text-center"><span class="kicker">YOUR NEXT STEP STARTS HERE</span><h2>Make your next<br>move count.</h2><p>Join your campus learning community today.</p><a class="btn btn-primary" href="workshops.php">EXPLORE WORKSHOPS ↗</a></div></section>
</main>
<?php include('footer.php'); ?>
