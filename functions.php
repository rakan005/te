<?php
// Small helper functions; all database commands use mysqli as in Chapters 4 and 5.
// htmlspecialchars and mysqli_real_escape_string are simple safety measures.
function clean_text($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function sql_text($value) {
    global $conn;
    return mysqli_real_escape_string($conn, trim((string)$value));
}
function go_to($page) {
    header("Location: " . $page);
    exit();
}
function is_student() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'student';
}
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin';
}
function require_student() {
    if (!is_student()) { go_to('login.php'); }
}
function require_admin() {
    if (!is_admin()) { go_to('admin_login.php'); }
}
function get_row($sql) {
    global $conn;
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) { return mysqli_fetch_assoc($result); }
    return false;
}
function get_workshop($id) {
    $id = (int)$id;
    return get_row("SELECT * FROM workshops WHERE workshop_id=$id");
}
function get_category($id) {
    $id = (int)$id;
    $row = get_row("SELECT category_name FROM categories WHERE category_id=$id");
    return $row ? $row['category_name'] : 'Uncategorized';
}
function get_instructor($id) {
    $id = (int)$id;
    $row = get_row("SELECT full_name FROM instructors WHERE instructor_id=$id");
    return $row ? $row['full_name'] : 'TBA';
}
function booked_count($id) {
    $id = (int)$id;
    $row = get_row("SELECT COUNT(*) AS total FROM registrations WHERE workshop_id=$id AND status='Registered'");
    return $row ? (int)$row['total'] : 0;
}
function available_seats($workshop) {
    $left = (int)$workshop['capacity'] - booked_count($workshop['workshop_id']);
    if ($left < 0) { $left = 0; }
    return $left;
}
function workshop_is_future($workshop) {
    return $workshop['workshop_date'] >= date('Y-m-d');
}
function flash_message($message) {
    $_SESSION['message'] = $message;
}
function page_error($message) {
    $_SESSION['error'] = $message;
}
function workshop_card($workshop) {
    $id = (int)$workshop['workshop_id'];
    $category = get_category($workshop['category_id']);
    $seats = available_seats($workshop);
    $booked = booked_count($id);
    $capacity = (int)$workshop['capacity'];
    $percent = $capacity > 0 ? round($booked * 100 / $capacity) : 0;
    if ($percent > 100) { $percent = 100; }
    $past = !workshop_is_future($workshop);
    $status = $past ? 'Completed' : ($seats == 0 ? 'Full' : 'Open');
    ?>
    <article class="session-card">
      <a class="session-art art-tone-<?php echo ($id % 3) + 1; ?>" href="workshop.php?id=<?php echo $id; ?>">
        <span class="session-art-top">CAMPUS / SESSION <?php echo $id; ?></span>
        <span class="session-art-icon">{ }</span>
        <span class="session-art-bottom"><?php echo clean_text($category); ?></span>
      </a>
      <div class="session-content">
        <div class="session-tags"><span class="track-tag"><?php echo clean_text($category); ?></span>
          <span class="session-state <?php echo $past ? 'is-past' : ($seats == 0 ? 'is-full' : 'is-open'); ?>"><?php echo $status; ?></span>
        </div>
        <h3><a href="workshop.php?id=<?php echo $id; ?>"><?php echo clean_text($workshop['title']); ?></a></h3>
        <p class="session-description"><?php echo clean_text($workshop['description']); ?></p>
        <div class="session-facts"><span>▦ <?php echo clean_text($workshop['workshop_date']); ?></span><span>⌖ <?php echo clean_text($workshop['location']); ?></span></div>
        <div class="seat-meter"><span style="width:<?php echo $percent; ?>%"></span></div>
        <div class="session-bottom"><span><?php echo $seats; ?> / <?php echo $capacity; ?> seats left</span>
          <a class="session-view" href="workshop.php?id=<?php echo $id; ?>">View session →</a></div>
      </div>
    </article>
    <?php
}
?>
