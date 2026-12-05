
<?php
$ck_this_page = "Single Teacher";
require("header.php");

// Get Teacher ID
$teacher_id = isset($_GET['teachers_info'])
    ? trim($_GET['teachers_info'])
    : '';

if ($teacher_id == '') {
    echo "<div class='container py-5 text-center'>
            <h3>Teacher ID Not Found!</h3>
            <a href='teachers.php' class='btn btn-primary mt-3'>Back to Teachers</a>
          </div>";

    require("footer.php");
    exit;
}

// Get Teacher Information
$teacher_id_safe = mysqli_real_escape_string($conn, $teacher_id);

$teacher_sql = manual_query("
    SELECT *
    FROM teachers
    WHERE teacherid = '{$teacher_id_safe}'
    AND status = 'Active'
    LIMIT 1
");

$teacher = mysqli_fetch_assoc($teacher_sql['query']);

// Check Teacher
if (!$teacher) {
    echo "<div class='container py-5 text-center'>
            <h3>Teacher Information Not Found!</h3>
            <a href='teachers.php' class='btn btn-primary mt-3'>Back to Teachers</a>
          </div>";

    require("footer.php");
    exit;
}

// Normalize and Escape Text
function teacher_value($value) {
    if ($value === null || trim((string)$value) === '') {
        return 'N/A';
    }

    return htmlspecialchars(
        normalizer_normalize((string)$value, Normalizer::FORM_C),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Date Format
function teacher_date($date) {
    if (empty($date) || $date == '0000-00-00') {
        return 'N/A';
    }

    $timestamp = strtotime($date);

    return $timestamp ? date('d M Y', $timestamp) : 'N/A';
}

// Teacher Photo
if (!empty($teacher['photo'])) {
    $teacher_photo = $default_file_location . $teacher['photo'];
} else {
    $teacher_photo = $default_file_location . 'uploads/demo.png';
}
?>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>
.td-wrap {
    --td-ink:#0b3c4d;
    --td-line:#dfe5e8;
    --td-panel:#f6f8f9;
    --td-muted:#6b7780;
    padding:40px 0 60px;
}

.td-wrap h1.td-name {
    font-size:1.6rem;
    font-weight:600;
    color:var(--td-ink);
    margin:0;
}

.td-wrap .td-desig {
    font-size:1.25rem;
    font-weight:600;
    color:#0f6a80;
    margin:2px 0 14px;
}

.td-top {
    display:flex;
    gap:20px;
    align-items:flex-start;
}

.td-photo {
    flex:0 0 auto;
    width:140px;
    padding:4px;
    background:#fff;
    border:1px solid var(--td-line);
    border-radius:4px;
}

.td-photo img {
    display:block;
    width:100%;
    aspect-ratio:7/9;
    object-fit:cover;
}

.td-meta {
    list-style:none;
    margin:0;
    padding:0;
}

.td-meta li {
    display:flex;
    align-items:center;
    gap:14px;
    font-size:.82rem;
    color:#333;
    margin-bottom:7px;
}

.td-meta i {
    width:16px;
    text-align:center;
    color:#222;
}

.td-meta b {
    font-weight:700;
}

.td-panel {
    background:var(--td-panel);
    border:1px solid var(--td-line);
    border-radius:4px;
    padding:18px 20px;
    height:100%;
}

.td-panel h3 {
    font-size:1.1rem;
    font-weight:600;
    color:#0f6a80;
    margin:0 0 18px;
}

.td-item {
    display:flex;
    gap:16px;
    margin-bottom:16px;
}

.td-item i {
    width:16px;
    margin-top:3px;
    text-align:center;
    color:#222;
    flex-shrink:0;
}

.td-item .lbl {
    font-size:.85rem;
    font-weight:700;
    color:#111;
    line-height:1.2;
}

.td-item .val {
    font-size:.78rem;
    color:var(--td-muted);
    margin-top:2px;
    overflow-wrap:anywhere;
}

@media(max-width:575px) {
    .td-top {
        flex-direction:column;
    }

    .td-photo {
        width:130px;
    }
}
</style>

<!-- Teachers Area Start -->
<div class="archive-page td-wrap">
    <div class="container">

        <!-- Teacher Profile Header -->
        <div class="td-top">

            <div class="td-photo">
                <img
                    src="<?php echo htmlspecialchars($teacher_photo, ENT_QUOTES, 'UTF-8'); ?>"
                    alt="<?php echo teacher_value($teacher['name']); ?>"
                >
            </div>

            <div>

                <h1 class="td-name">
                    <?php echo teacher_value($teacher['name']); ?>
                </h1>

                <div class="td-desig">
                    <?php echo teacher_value($teacher['designation']); ?>
                </div>

                <ul class="td-meta">

                    <li>
                        <i class="fa-regular fa-id-card"></i>
                        <span>
                            BCS Batch: <b><?php echo teacher_value($teacher['idno']); ?></b>
                        </span>
                    </li>

                   

                    <li>
                        <i class="fa-solid fa-book-open"></i>
                        <span>
                            Subject: <b><?php echo teacher_value($teacher['subject']); ?></b>
                        </span>
                    </li>

                    <li>
                        <i class="fa-solid fa-calendar-days"></i>
                        <span>
                            Joining Date: <b><?php echo teacher_date($teacher['joinhere']); ?></b>
                        </span>
                    </li>

                    <li>
                        <i class="fa-regular fa-address-card"></i>
                        <span>
                            Job Status: <b><?php echo teacher_value($teacher['status']); ?></b>
                        </span>
                    </li>

                </ul>

            </div>
        </div>

        <!-- Teacher Details -->
        <div class="row mt-4">

            <!-- Personal Details -->
            <div class="col-lg-6 col-md-8 mb-4">

                <div class="td-panel">

                    <h3>Personal Details:</h3>

                    <div class="td-item">
                        <i class="fa-solid fa-user"></i>
                        <div>
                            <div class="lbl">Name</div>
                            <div class="val"><?php echo teacher_value($teacher['name']); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-regular fa-user"></i>
                        <div>
                            <div class="lbl">Father's Name</div>
                            <div class="val"><?php echo teacher_value($teacher['fname']); ?></div>
                        </div>
                    </div>

                    <!--<div class="td-item">-->
                    <!--    <i class="fa-regular fa-user"></i>-->
                    <!--    <div>-->
                    <!--        <div class="lbl">Mother's Name</div>-->
                    <!--        <div class="val"><?php echo teacher_value($teacher['mname']); ?></div>-->
                    <!--    </div>-->
                    <!--</div>-->

                    <div class="td-item">
                        <i class="fa-solid fa-heart-pulse"></i>
                        <div>
                            <div class="lbl">Blood Group</div>
                            <div class="val"><?php echo teacher_value($teacher['blood']); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-calendar"></i>
                        <div>
                            <div class="lbl">Date of Birth</div>
                            <div class="val"><?php echo teacher_date($teacher['dob']); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-globe"></i>
                        <div>
                            <div class="lbl">Religion</div>
                            <div class="val"><?php echo teacher_value($teacher['religion']); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-phone"></i>
                        <div>
                            <div class="lbl">Telephone</div>
                            <div class="val"><?php echo teacher_value($teacher['telephone']); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-mobile-screen"></i>
                        <div>
                            <div class="lbl">Mobile Number</div>
                            <div class="val"><?php echo teacher_value($teacher['mobile']); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-envelope"></i>
                        <div>
                            <div class="lbl">Email</div>
                            <div class="val"><?php echo teacher_value($teacher['email']); ?></div>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Professional Details -->
            <div class="col-lg-6 col-md-8 mb-4">

                <div class="td-panel">

                    <h3>Professional Details:</h3>

                   

                    

                    <div class="td-item">
                        <i class="fa-solid fa-graduation-cap"></i>
                        <div>
                            <div class="lbl">Educational Qualification</div>
                            <div class="val"><?php echo nl2br(teacher_value($teacher['education'])); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-calendar-check"></i>
                        <div>
                            <div class="lbl">Joining Date (Institution)</div>
                            <div class="val"><?php echo teacher_date($teacher['joinhere']); ?></div>
                        </div>
                    </div>

                   

                    

                    <div class="td-item">
                        <i class="fa-solid fa-map-marker-alt"></i>
                        <div>
                            <div class="lbl">Present Address</div>
                            <div class="val"><?php echo nl2br(teacher_value($teacher['present_address'])); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-solid fa-house"></i>
                        <div>
                            <div class="lbl">Permanent Address</div>
                            <div class="val"><?php echo nl2br(teacher_value($teacher['permanent_address'])); ?></div>
                        </div>
                    </div>

                    <div class="td-item">
                        <i class="fa-brands fa-skype"></i>
                        <div>
                            <div class="lbl">Skype</div>
                            <div class="val"><?php echo teacher_value($teacher['skype']); ?></div>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>
</div>

<!-- Teachers Area End -->

<?php
require("footer.php");
?>
