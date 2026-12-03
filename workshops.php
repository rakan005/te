<?php
include('config.php');
include('functions.php');
$page_title='Explore workshops';
$active='workshops';
$search = isset($_GET['q']) ? trim($_GET['q']) : '';
$category = isset($_GET['category']) ? (int)$_GET['category'] : 0;
$from_date = isset($_GET['date_from']) ? $_GET['date_from'] : '';
$only_available = isset($_GET['available']);
// Chapter 4 Part 4: ORDER BY. GET parameters are used for filtering (Chapter 3).
$result = mysqli_query($conn, "SELECT * FROM workshops ORDER BY workshop_date ASC");
$cats = mysqli_query($conn, "SELECT * FROM categories ORDER BY category_name ASC");
$found = 0;
include('header.php');
?>
<main id="main-content" class="discovery-page">
<section class="page-hero discover-hero"><div class="container"><span class="kicker">YOUR NEXT STEP STARTS HERE</span><h1>Explore workshops<span class="dot">.</span></h1><p>Find a session that matches your interests and reserve a seat.</p></div></section>
<section class="discover-content"><div class="container">
<form class="discover-filters" action="workshops.php" method="get">
<div class="filter-head"><div><span class="kicker dark">FIND YOUR SESSION</span><h2>What would you like to learn?</h2></div></div>
<div class="search-controls">
<div class="field search-field"><label for="search">Search</label><input type="search" name="q" id="search" maxlength="100" value="<?php echo clean_text($search); ?>" placeholder="Try Java, HTML, or AI"></div>
<div class="field"><label for="category">Category</label><select id="category" name="category"><option value="0">All categories</option>
<?php if($cats) { while($row=mysqli_fetch_assoc($cats)) { ?>
<option value="<?php echo (int)$row['category_id']; ?>" <?php if ($category == (int)$row['category_id']) { echo 'selected'; } ?>><?php echo clean_text($row['category_name']); ?></option>
<?php } } ?></select></div>
<div class="field"><label for="from_date">From date</label><input id="from_date" type="date" name="date_from" value="<?php echo clean_text($from_date); ?>"></div>
<button class="btn btn-primary search-submit" type="submit">SEARCH ↗</button></div>
<div class="filter-footer"><label class="inline-check"><input type="checkbox" name="available" value="1" <?php if($only_available) echo 'checked'; ?>> Available seats only</label><a class="clear-link" href="workshops.php">Clear filters</a></div>
</form>
<div class="results-heading"><div><span class="kicker dark">WORKSHOP CATALOG</span><h2>All campus sessions</h2></div></div>
<div class="session-grid">
<?php
if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $match=true;
    if ($category > 0 && (int)$row['category_id'] != $category) $match=false;
    if ($from_date != '' && $row['workshop_date'] < $from_date) $match=false;
    if ($only_available && (available_seats($row) == 0 || !workshop_is_future($row))) $match=false;
    if ($search != '') {
      $all_text=$row['title'] . ' ' . $row['description'] . ' ' . get_category($row['category_id']) . ' ' . get_instructor($row['instructor_id']);
      if (stripos($all_text, $search) === false) $match=false;
    }
    if ($match) { workshop_card($row); $found++; }
  }
}
?>
</div>
<?php if($found == 0) { ?><div class="empty-state-box"><h3>No matching workshops</h3><p>Try another search or clear your filters.</p><a class="btn btn-primary" href="workshops.php">SHOW ALL WORKSHOPS</a></div><?php } ?>
</div></section>
</main><?php include('footer.php'); ?>
