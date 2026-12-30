
<?php
include("connect.php");

/* ========= HELPER ========= */
function e($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/* ========= ARCHIVE / RESTORE ========= */
if (isset($_GET['archive_id'], $_GET['do'])) {

    $id = intval($_GET['archive_id']);
    $action = $_GET['do'];

    if ($action == "archive") {
        $stmt = $conn->prepare("UPDATE students SET status='Archive' WHERE studentid=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

    } elseif ($action == "active") {
        $stmt = $conn->prepare("UPDATE students SET status='Active' WHERE studentid=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    echo "<script>
        window.location.href='index.php?action=student_view&status=Active';
    </script>";
    exit;
}

/* ========= DELETE ========= */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    // Get student photo
    $stmt = $conn->prepare("SELECT photo FROM students WHERE studentid=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Delete student record
    $stmt = $conn->prepare("DELETE FROM students WHERE studentid=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    // Delete photo
    if (!empty($student['photo'])) {
        @unlink($file_uploaded_area . $student['photo']);
    }

    echo "<script>
        alert('Student Deleted Successfully');
        window.location.href='index.php?action=student_view';
    </script>";
    exit;
}

/* ========= QUERY BUILDER ========= */

$where = [];
$params = [];
$types = "";

/* STATUS FILTER */
if (!empty($_GET['status'])) {

    $where[] = "status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

/* SEARCH */
if (!empty($_GET['search_text'])) {

    $where[] = "(name LIKE ? OR mobile LIKE ?)";

    $search = "%" . $_GET['search_text'] . "%";

    $params[] = $search;
    $params[] = $search;

    $types .= "ss";
}

/* CLASS */
if (!empty($_GET['class'])) {

    $where[] = "class = ?";
    $params[] = $_GET['class'];
    $types .= "s";
}

/* YEAR */
if (!empty($_GET['year'])) {

    $where[] = "year = ?";
    $params[] = $_GET['year'];
    $types .= "s";
}

/* GROUP */
if (!empty($_GET['divition'])) {

    $where[] = "divition = ?";
    $params[] = $_GET['divition'];
    $types .= "s";
}

/* CLASS ROLL */
if (!empty($_GET['classroll'])) {

    $where[] = "classroll = ?";
    $params[] = $_GET['classroll'];
    $types .= "s";
}

/* ACADEMIC YEAR */
if (!empty($_GET['ac_year'])) {

    $where[] = "ac_year = ?";
    $params[] = $_GET['ac_year'];
    $types .= "s";
}

/* FINAL QUERY */
$sql = "SELECT * FROM students";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY studentid DESC";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();

?>

<!-- ================= UI START ================= -->

<h3 align="center" class="maintitle">Student View</h3>

<!-- ================= FILTER FORM ================= -->

<form method="GET" action="">

    <input type="hidden" name="action" value="student_view">

    <div class="row">

        <!-- SEARCH -->
        <div class="col-md-2 mb-2">
            <input
                type="text"
                name="search_text"
                class="form-control form-control-sm"
                placeholder="Name / Mobile"
                value="<?= e($_GET['search_text'] ?? '') ?>">
        </div>

        <!-- CLASS -->
        <div class="col-md-2 mb-2">
            <select name="class" class="form-control form-control-sm">

                <option value="">Class</option>

                <?php
                $classes = ["Four", "Five", "Six", "Seven", "Eight", "Nine", "Ten", "Alim"];

                foreach ($classes as $c) {
                    $selected = (($_GET['class'] ?? '') == $c) ? 'selected' : '';
                    echo "<option value='" . e($c) . "' $selected>" . e($c) . "</option>";
                }
                ?>

            </select>
        </div>

        <!-- CLASS ROLL -->
        <div class="col-md-2 mb-2">
            <input
                type="text"
                name="classroll"
                class="form-control form-control-sm"
                placeholder="Class Roll"
                value="<?= e($_GET['classroll'] ?? '') ?>">
        </div>

        <!-- YEAR -->
        <div class="col-md-2 mb-2">
            <input
                type="text"
                name="year"
                class="form-control form-control-sm"
                placeholder="Year"
                value="<?= e($_GET['year'] ?? '') ?>">
        </div>

        <!-- GROUP -->
        <div class="col-md-2 mb-2">

            <select name="divition" class="form-control form-control-sm">

                <option value="">Group</option>

                <?php
                $groups = ["Science", "General"];

                foreach ($groups as $g) {
                    $selected = (($_GET['divition'] ?? '') == $g) ? 'selected' : '';
                    echo "<option value='" . e($g) . "' $selected>" . e($g) . "</option>";
                }
                ?>

            </select>

        </div>

        <!-- ACADEMIC YEAR -->
        <div class="col-md-2 mb-2">

            <select name="ac_year" class="form-control form-control-sm">

                <option value="">Academic Year</option>

                <?php
                $academic_years = ["1st Year", "2nd Year"];

                foreach ($academic_years as $a) {
                    $selected = (($_GET['ac_year'] ?? '') == $a) ? 'selected' : '';
                    echo "<option value='" . e($a) . "' $selected>" . e($a) . "</option>";
                }
                ?>

            </select>

        </div>

    </div>

    <div class="text-center mt-2">

        <button type="submit" class="btn btn-primary btn-sm">
            Filter
        </button>

        <a href="index.php?action=student_view" class="btn btn-secondary btn-sm">
            Reset
        </a>

        <br><br>

        <a href="index.php?action=student_view&status=Active"
           class="btn btn-success btn-sm">
            Active List
        </a>

        <a href="index.php?action=student_view&status=Archive"
           class="btn btn-danger btn-sm">
            Archive List
        </a>

    </div>

</form>

<hr>

<!-- ================= STUDENT TABLE ================= -->

<table id="studentTable" class="table table-striped table-bordered">

    <thead>

        <tr>
            <th>Id</th>
            <th>Photo</th>
            <th>Name</th>
            <th>Class</th>
            <th>Academic Year</th>
            <th>Session</th>
            <th>Group</th>
            <th>Section</th>
            <th>Class Roll</th>
            <th>Registration No</th>
            <th>Mobile</th>
            <th>Status</th>

            <!-- PRINT DATA COLUMNS -->
            <th>Fathers Name</th>
            <th>Mother Name</th>
            <th>Address</th>

            <th>Actions</th>
        </tr>

    </thead>

    <tbody>

        <?php while ($row = mysqli_fetch_assoc($result)) {

            $studentid = intval($row['studentid']);
            $photo = $row['photo'];
            $name = $row['name'];
            $ac_year = $row['ac_year'];
            $status = $row['status'];

        ?>

        <tr>

            <!-- ID -->
            <td><?= e($studentid) ?></td>

            <!-- PHOTO -->
            <td>

                <?php if (empty($photo)) { ?>

                    <img height="80" width="80"
                         src="uploads/demo.png"
                         alt="Student">

                <?php } else { ?>

                    <img height="80" width="80"
                         src="<?= e($file_view_area . $photo) ?>"
                         alt="Student">

                <?php } ?>

            </td>

            <!-- NAME -->
            <td><?= e($row['name']) ?></td>

            <!-- CLASS -->
            <td><?= e($row['class']) ?></td>

            <!-- ACADEMIC YEAR -->
            <td><?= e($row['ac_year']) ?></td>

            <!-- SESSION -->
            <td><?= e($row['year']) ?></td>

            <!-- GROUP -->
            <td><?= e($row['divition']) ?></td>

            <!-- SECTION -->
            <td><?= e($row['section']) ?></td>

            <!-- CLASS ROLL -->
            <td><?= e($row['classroll']) ?></td>

            <!-- REGISTRATION -->
            <td><?= e($row['registrationno']) ?></td>

            <!-- MOBILE -->
            <td>
                <a href="tel:<?= e($row['mobile']) ?>">
                    <?= e($row['mobile']) ?>
                </a>
            </td>

            <!-- STATUS -->
            <td><?= e($status) ?></td>

            <!-- FATHERS NAME -->
            <td><?= e($row['fathersname']) ?></td>

            <!-- MOTHER NAME -->
            <td><?= e($row['mothersname']) ?></td>

            <!-- ADDRESS -->
            <td><?= e($row['presentaddress']) ?></td>

            <!-- ACTIONS -->
            <td>

                <div class="btn-group dropright">

                    <button class="btn btn-secondary btn-sm dropdown-toggle"
                            data-toggle="dropdown">
                        Action
                    </button>

                    <div class="dropdown-menu">

                        <a class="dropdown-item"
                           href="index.php?action=student_view_single&id=<?= $studentid ?>">
                            View
                        </a>

                        <?php
                        if (
                            $ac_type == "editor" ||
                            $ac_type == "admin" ||
                            ($ac_type == "data entry" && $uid == $row['uid'])
                        ) {
                        ?>

                            <a class="dropdown-item"
                               href="index.php?action=student_edit&id=<?= $studentid ?>">
                                Edit
                            </a>

                        <?php } ?>

                        <?php if ($ac_type == "admin") { ?>

                            <a class="dropdown-item"
                               href="index.php?action=student_view&delete=<?= $studentid ?>"
                               onclick="return confirm('Delete <?= e($name) ?> ?')">
                                Delete
                            </a>

                            <a class="dropdown-item"
                               href="?action=user_edit&student_id=<?= $studentid ?>"
                               target="_blank">
                                Login Access
                            </a>

                        <?php } ?>

                        <!-- ARCHIVE / RESTORE -->

                        <?php if ($status == "Active") { ?>

                            <a class="dropdown-item text-warning"
                               href="?action=student_view&archive_id=<?= $studentid ?>&do=archive"
                               onclick="return confirm('Archive <?= e($name) ?> ?')">
                                Archive
                            </a>

                        <?php } else { ?>

                            <a class="dropdown-item text-success"
                               href="?action=student_view&archive_id=<?= $studentid ?>&do=active"
                               onclick="return confirm('Restore <?= e($name) ?> ?')">
                                Restore
                            </a>

                        <?php } ?>

                    </div>

                </div>

            </td>

        </tr>

        <?php } ?>

    </tbody>

</table>

<?php
$stmt->close();
?>

<!-- ================= DATATABLES ================= -->

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jQuery-slimScroll/1.3.8/jquery.slimscroll.min.js"></script>

<script>

$(document).ready(function () {

    $('#studentTable').DataTable({

        dom: 'lBfrtip',

        buttons: [

            {
                extend: 'colvis',
                text: 'Columns'
            },

            {
                extend: 'excelHtml5',
                text: 'Excel'
            },

            {
                extend: 'pdfHtml5',
                text: 'PDF'
            },

            /* ================= STUDENT DATA SHEET PRINT ================= */

            {
                extend: 'print',

                text: 'Print',

                title: 'Student Data Sheet',

                exportOptions: {

                    // Only these 9 columns will print
                    // 0  = Student Id No.
                    // 3  = Class
                    // 8  = Roll
                    // 2  = Name
                    // 12 = Fathers Name
                    // 13 = Mother Name
                    // 9  = Registration No.
                    // 10 = Mobile Number
                    // 14 = Address

                    columns: [0, 3, 8, 2, 12, 13, 9, 10, 14]

                },

                customize: function (win) {

                    $(win.document.body).css('font-size', '11px');

                    $(win.document.body).find('h1')
                        .css({
                            'text-align': 'center',
                            'font-size': '20px',
                            'margin-bottom': '20px'
                        });

                    $(win.document.body).find('table')
                        .addClass('compact')
                        .css({
                            'font-size': '11px',
                            'width': '100%',
                            'border-collapse': 'collapse'
                        });

                    $(win.document.body).find('table th, table td')
                        .css({
                            'border': '1px solid #000',
                            'padding': '6px',
                            'text-align': 'left'
                        });

                }

            }

        ],

        pageLength: 10,

        lengthMenu: [
            [10, 25, 50, 100],
            [10, 25, 50, 100]
        ],

        responsive: true

    });

});

</script>
