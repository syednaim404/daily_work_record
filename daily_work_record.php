<?php
require("header.php");
$teacher_info_elm = "<div class='col-md-8'>
<h1>Teacher Name</h1>
<p><strong>Subject:</strong> Math</p>
<p><strong>Email:</strong> teacher@example.com</p>
<p><strong>Phone:</strong> (123) 456-7890</p>
<p><strong>Office Hours:</strong> Monday-Friday, 9:00 AM - 5:00 PM</p>
<h2 class='about mt-4'>About</h2>
<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quibusdam cum officia, tempore libero ex cupiditate quam consequuntur quis nesciunt exercitationem aliquid dolores non, aliquam eveniet sequi maxime, consectetur magni laboriosam!Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam ac urna vestibulum, feugiat lorem at, ullamcorper est.</p>
</div>
<div class='col-md-4'>
<img src='images/author3.jpg' alt='Teacher Photo' class='img-fluid'>
</div>";
if (isset($_GET['staffs_info'])) {
  $staffs_id = mysqli_real_escape_string($conn, strip_tags($_GET['staffs_info']));
  $get_teachers_sql = manual_query("SELECT * FROM staffs WHERE staffid='{$staffs_id}'");
  if ($get_teachers_sql['count'] == 1) {
    $teacher_res = mysqli_fetch_assoc($get_teachers_sql['query']);
    if ($teacher_res['photo'] != "") {
      $teachers_photo = $default_file_location . $teacher_res['photo'];
    } else {
      $teachers_photo = $default_file_location . 'uploads/demo.png';
    }
    $teacher_info_elm = "<div class='col-md-8'>
    <h1>{$teacher_res['name']}</h1>
    <p><strong>Designation:</strong> {$teacher_res['designation']}</p>
    <p><strong>Email:</strong> {$teacher_res['email']}</p>
    <p><strong>Phone:</strong> {$teacher_res['mobile']}</p>
    </div>
    <div class='col-md-4'>
    <img src='{$teachers_photo}' alt='{$teacher_res['name']}' class='img-fluid'>
    </div>";
  }
}
?>
<!-- Body Area Start -->
<!-- Teachers Area Start -->
<div class="archive-page">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 col-md-12">
        <div class="ab text-center">
          <h1>Staffs Details</h1>

        </div>
      </div>
    </div>
    <div class="container mt-5">
      <div class="row">
        <?php
        echo $teacher_info_elm;
        ?>
      </div>
    </div>


  </div>
</div>

<!-- Teachers Area End -->

<?php
require("footer.php");
?>