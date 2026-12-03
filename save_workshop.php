<?php
// Chapter 4 Parts 2 and 3: INSERT and UPDATE.
include('config.php');include('functions.php');
require_admin();
if($_SERVER['REQUEST_METHOD']!='POST')go_to('admin_home.php');
$id=isset($_POST['workshop_id'])?(int)$_POST['workshop_id']:0;
$title=isset($_POST['title'])?sql_text($_POST['title']):'';
$description=isset($_POST['description'])?sql_text($_POST['description']):'';
$category=(int)(isset($_POST['category_id'])?$_POST['category_id']:0);
$instructor=(int)(isset($_POST['instructor_id'])?$_POST['instructor_id']:0);
$date=isset($_POST['workshop_date'])?sql_text($_POST['workshop_date']):'';
$location=isset($_POST['location'])?sql_text($_POST['location']):'';
$capacity=isset($_POST['capacity'])?(int)$_POST['capacity']:0;
if($title==''||$description==''||$date==''||$location==''||$capacity<1||$capacity>10000||$category<1||$instructor<1||strlen($title)>120||strlen($description)>255||strlen($location)>100) {
 page_error('Please complete every field correctly.');go_to($id?'admin_workshop.php?id='.$id:'admin_workshop.php');
}
if(!get_row("SELECT * FROM categories WHERE category_id=$category") || !get_row("SELECT * FROM instructors WHERE instructor_id=$instructor")) {
 page_error('Invalid category or instructor.');go_to('admin_home.php');
}
if($id>0) {
 if(!get_workshop($id)) { page_error('Workshop not found.');go_to('admin_home.php'); }
 $sql="UPDATE workshops SET title='$title',description='$description',category_id=$category,instructor_id=$instructor,workshop_date='$date',location='$location',capacity=$capacity WHERE workshop_id=$id";
} else {
 $sql="INSERT INTO workshops (title,description,category_id,instructor_id,workshop_date,location,capacity) VALUES ('$title','$description',$category,$instructor,'$date','$location',$capacity)";
}
if(mysqli_query($conn,$sql))flash_message('Workshop saved successfully.');
else page_error('Could not save this workshop.');
go_to('admin_home.php');
?>
