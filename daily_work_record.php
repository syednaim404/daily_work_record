<?php
include 'connect.php';
include 'function.php';
include 'basicinfo.php';
include 'header.php';
include 'navbar.php';
?>
<!-- Scroll-Text Emergency-Number Important-links  Section -->
<?php
$scroll_texts = get_posts(
    'special_div',
    'title, title_bn',
    '',
    'category = ?',
    array('Scroll Text')
);

$scroll_text_list = [];

while ($row = mysqli_fetch_array($scroll_texts['query'])) {
    $scroll_text_list[] = [
        'title'      => $row['title'],
        'title_bn'   => $row['title_bn'],
    ];
}
?>

<?php
$teachers = get_posts(
    'teachers',
    'uid, photo, name, designation, mobile, seniority, status, teacherid',
    '',
    'status = ?',
    array('Active')
);

$teacher_list = [];

while ($row = mysqli_fetch_array($teachers['query'])) {
    $teacher_list[] = [
        'uid'         => $row['uid'],
        'photo'       => $row['photo'],
        'name'        => $row['name'],
        'designation' => $row['designation'],
        'mobile'      => $row['mobile'],
        'seniority'   => $row['seniority'],
        'status'      => $row['status'],
        'teacherid'   => $row['teacherid'],
    ];
}

// Seniority অনুযায়ী ছোট থেকে বড় ক্রমে সাজানো
usort($teacher_list, function ($a, $b) {
    return (int)$a['seniority'] <=> (int)$b['seniority'];
});
?>










<!-- notice section -->
<div class="notice-update">
    <div class="container">
        <div class="notice-scroll">
            <strong>NOTICE UPDATE:</strong>&nbsp;&nbsp;

            <span>
                <?php foreach ($scroll_text_list as $index => $item) { ?>

                    <?php if ($index > 0) { ?>
                        &nbsp; | &nbsp;
                    <?php } ?>

                    <?php if (!empty($item['url'])) { ?>
                        <a href="<?php echo htmlspecialchars($item['url']); ?>">
                            <?php echo htmlspecialchars($item['title_bn']); ?>
                        </a>
                    <?php } else { ?>
                        <?php echo htmlspecialchars($item['title_bn']); ?>
                    <?php } ?>

                <?php } ?>
            </span>
        </div>
    </div>
</div>


<div class="container mt-5 mb-5">
    <div class="row g-4">

        <?php foreach ($teacher_list as $teacher) { ?>

            <div class="col-12 col-sm-6 col-lg-3">

                <div class="card h-100 shadow-sm text-center">

                    <!-- Teacher Image -->
                    <div class="p-3">
                        <img
                            src="<?php echo htmlspecialchars($teacher['photo']); ?>"
                            alt="<?php echo htmlspecialchars($teacher['name']); ?>"
                            class="img-fluid rounded"
                            style="width: 150px; height: 150px; object-fit: cover;">
                    </div>

                    <!-- Teacher Information -->
                    <div class="card-body">

                        <h5 class="card-title mb-2">
                            <?php echo htmlspecialchars($teacher['name']); ?>
                        </h5>

                        <p class="card-text mb-2">
                            <strong>Designation:</strong>
                            <?php echo htmlspecialchars($teacher['designation']); ?>
                        </p>

                        <p class="card-text mb-3">
                            <strong>Mobile:</strong>
                            <?php echo htmlspecialchars($teacher['mobile']); ?>
                        </p>

                        <!-- Details Button -->
                        <a href="teacher-details.php?id=<?php echo urlencode($teacher['teacherid']); ?>"
                            class="btn btn-primary btn-sm">
                            View Details
                        </a>

                    </div>
                </div>

            </div>

        <?php } ?>

    </div>
</div>




<?php include 'footer.php'; ?>