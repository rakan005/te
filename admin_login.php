<?php include('config.php'); include('functions.php'); $page_title='Organizer sign in'; include('header.php'); ?>
<main id="main-content"><section class="auth-section"><div class="container auth-wrap"><div class="auth-side"><div><span class="kicker">ORGANIZER PORTAL</span><h1>Plan better.<br>Teach more.</h1><p>Manage workshops and track student registrations.</p></div></div>
<div class="auth-form-wrap"><div class="auth-form"><span class="kicker dark">STAFF ACCESS</span><h2>Organizer login</h2>
<form method="post" action="checklogin.php" class="settings-form"><input type="hidden" name="role" value="admin">
<label for="email">Instructor email</label><input id="email" type="email" name="email" required>
<label for="password">Password</label><input id="password" type="password" name="password" required>
<button class="btn btn-primary" type="submit">SIGN IN ↗</button></form><p><a href="login.php">Student login</a></p></div></div></div></section></main><?php include('footer.php'); ?>
