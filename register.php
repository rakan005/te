<?php
include('config.php');
include('functions.php');
$page_title = 'Create a student account';
include('header.php');
?>
<main id="main-content">
    <section class="auth-section">
        <div class="container auth-wrap">
            <div class="auth-side">
                <div><span class="kicker">WELCOME TO CAMPUS</span>
                    <h1>Learn. Build.<br>Connect.</h1>
                    <p>Create a student profile and join the next campus workshop.</p>
                </div>
            </div>
            <div class="auth-form-wrap">
                <div class="auth-form"><span class="kicker dark">STUDENT REGISTRATION</span>
                    <h2>Create your account</h2>
                    <form method="post" action="register_q.php" class="settings-form">
                        <label for="university_id">University ID</label><input id="university_id" name="university_id" maxlength="20" required>
                        <label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="100" required>
                        <label for="university_email">University email</label><input id="university_email" type="email" name="university_email" maxlength="120" required>
                        <label for="major">Major</label><input id="major" name="major" maxlength="80" required>
                        <label for="password">Password</label><input id="password" name="password" type="password" minlength="8" required>
                        <button class="btn btn-primary" type="submit">CREATE ACCOUNT ↗</button>
                    </form>
                    <p>Already registered? <a href="login.php">Sign in</a></p>
                </div>
            </div>
        </div>
    </section>
</main><?php include('footer.php'); ?>