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

<div class="container mt-5">
    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Mobile</th>
                    <th>Details</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($teacher_list as $teacher) { ?>
                    <tr>
                        <td>
                            <img
                                src="<?php echo htmlspecialchars($teacher['photo']); ?>"
                                alt="<?php echo htmlspecialchars($teacher['name']); ?>"
                                width="100"
                                height="100"
                                class="img-thumbnail">
                        </td>

                        <td>
                            <?php echo htmlspecialchars($teacher['name']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($teacher['designation']); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($teacher['mobile']); ?>
                        </td>

                        <td>
                            <a href="teacher-details.php?id=<?php echo urlencode($teacher['teacherid']); ?>"
                                class="btn btn-primary btn-sm">
                                View Details
                            </a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>



<?php include 'footer.php'; ?>