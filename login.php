<?php
include('config.php'); include('functions.php');
if (is_student()) go_to('user_home.php');
$page_title='Student login';
include('header.php');
?>
<main id="main-content"><section class="auth-section"><div class="container auth-wrap"><div class="auth-side"><div><span class="kicker">WELCOME BACK</span><h1>Your next skill<br>starts here.</h1><p>Sign in to register for workshops and view your learning journey.</p></div></div>
<div class="auth-form-wrap"><div class="auth-form"><span class="kicker dark">STUDENT PORTAL</span><h2>Sign in</h2>
<form action="checklogin.php" method="post" class="settings-form">
<input type="hidden" name="role" value="student">
<label for="email">University email</label><input type="email" name="email" id="email" required>
<label for="password">Password</label><input type="password" name="password" id="password" required>
<button type="submit" class="btn btn-primary">LOG IN ↗</button>
</form><p>New student? <a href="register.php">Create an account</a></p><p><a href="admin_login.php">Organizer login</a></p>
</div></div></div></section></main><?php include('footer.php'); ?>
