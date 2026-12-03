<?php
include('config.php');include('functions.php');
require_admin();
$page_title='Organizer dashboard';
$result=mysqli_query($conn,"SELECT * FROM workshops ORDER BY workshop_date ASC");
$summary=get_row('SELECT COUNT(*) AS total FROM workshops');
$total=$summary ? $summary['total'] : 0;
$registered=get_row("SELECT COUNT(*) AS total FROM registrations WHERE status='Registered'");
$booked=$registered ? (int)$registered['total'] : 0;
$today=date('Y-m-d');
$future=get_row("SELECT COUNT(*) AS total FROM workshops WHERE workshop_date >= '$today'");
$upcoming=$future ? (int)$future['total'] : 0;
$search=isset($_GET['q'])?trim($_GET['q']):'';
include('header.php');
?>
<main id="main-content" class="workspace-page organizer-workspace">
<section class="workspace-heading organizer-heading"><div class="container workspace-heading-inner"><div><span class="kicker dark">ORGANIZER PORTAL</span><h1>Workshop overview<span class="dot">.</span></h1><p>Manage sessions and track student registrations.</p></div><a href="admin_workshop.php" class="btn btn-primary">+ CREATE WORKSHOP</a></div></section>
<div class="workspace-content"><div class="container">
<div class="workspace-stats organizer-stats">
<div class="stat-tile"><div class="stat-tile-label">TOTAL WORKSHOPS</div><strong><?php echo (int)$total; ?></strong><small>All sessions</small></div>
<div class="stat-tile"><div class="stat-tile-label">UPCOMING</div><strong><?php echo $upcoming; ?></strong><small>On the calendar</small></div>
<div class="stat-tile"><div class="stat-tile-label">CONFIRMED SIGNUPS</div><strong><?php echo $booked; ?></strong><small>Active reservations</small></div>
<div class="stat-tile"><div class="stat-tile-label">YOUR ROLE</div><strong>Admin</strong><small><?php echo clean_text($_SESSION['name']); ?></small></div>
</div>
<section class="workspace-panel admin-list-panel"><div class="panel-heading admin-toolbar"><div><span class="kicker dark">SESSION MANAGEMENT</span><h2>All workshops</h2><p>View, edit, and review attendees.</p></div><form action="admin_home.php" method="get" class="admin-search"><label for="q" class="sr-only">Search</label><input id="q" type="search" name="q" value="<?php echo clean_text($search); ?>" placeholder="Search workshops…"><button type="submit">⌕</button></form></div>
<div class="table-shell"><table class="data-table modern-table"><thead><tr><th>WORKSHOP</th><th>DATE & LOCATION</th><th>RESERVATIONS</th><th>STATUS</th><th>ACTIONS</th></tr></thead><tbody>
<?php if($result) { while($w=mysqli_fetch_assoc($result)) {
  if($search!='' && stripos($w['title'].' '.get_category($w['category_id']),$search)===false)continue;
  $booked_count=booked_count($w['workshop_id']);$free=available_seats($w);
?>
<tr><td><div class="admin-workshop-name"><span class="mini-category">W</span><span><strong><?php echo clean_text($w['title']); ?></strong><small><?php echo clean_text(get_category($w['category_id']).' · '.get_instructor($w['instructor_id'])); ?></small></span></div></td>
<td><strong><?php echo clean_text($w['workshop_date']); ?></strong><small><?php echo clean_text($w['location']); ?></small></td>
<td><strong><?php echo $booked_count; ?> / <?php echo (int)$w['capacity']; ?></strong><small><?php echo $free; ?> seats free</small></td>
<td><span class="table-state <?php echo workshop_is_future($w) ? 'open' : 'closed'; ?>"><?php echo workshop_is_future($w) ? 'Upcoming' : 'Completed'; ?></span></td>
<td class="actions-cell"><a href="admin_workshop.php?id=<?php echo (int)$w['workshop_id']; ?>">Edit</a><a href="attendees.php?id=<?php echo (int)$w['workshop_id']; ?>">Attendees</a></td></tr>
<?php } } ?></tbody></table></div></section>
</div></div></main><?php include('footer.php'); ?>
