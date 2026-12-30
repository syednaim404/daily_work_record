
<?php
// include('header.php');

if (!isset($uid)) {
    header('location: error_500.php');
    exit;
}

$type     = $_GET['type'] ?? '';
$class    = $_GET['class'] ?? '';
$divition = $_GET['divition'] ?? '';
$year     = $_GET['year'] ?? '';
$section  = $_GET['section'] ?? '';

$type = trim($type);
$class = trim($class);
$divition = trim($divition);
$year = trim($year);
$section = trim($section);

// $date, $conn, $uid, $ip and insert_data()
// are expected from your existing application.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $present = $_POST['present'] ?? [];

    if ($type == 'Student' && isset($_POST['stdsub'])) {

        $studentid = $_POST['studentid'] ?? [];
        $classroll = $_POST['classroll'] ?? [];
        $names = $_POST['name'] ?? [];

        $count = count($studentid);
        $p = 0;

        $check = mysqli_query($conn, "
            SELECT * FROM attendance_detail
            WHERE datetime='$date'
            AND class='$class'
            AND section='$section'
            AND year='$year'
        ");

        if (mysqli_num_rows($check) == 0) {

            for ($i = 0; $i < $count; $i++) {

                if (isset($present[$i]) && $present[$i] == 'P') {

                    $p++;

                    $sid = mysqli_real_escape_string($conn, $studentid[$i]);
                    $name = mysqli_real_escape_string($conn, $names[$i]);
                    $roll = mysqli_real_escape_string($conn, $classroll[$i]);

                    mysqli_query($conn, "
                        INSERT INTO attendance_detail
                        (uid, datetime, ip, studentid, name, class, year,
                        divition, section, classroll, present)
                        VALUES
                        ('$uid','$date','$ip','$sid','$name','$class',
                        '$year','$divition','$section','$roll','P')
                    ");
                }
            }

            $absent = $count - $p;

            $array = [
                "uid" => $uid,
                "datetime" => $date,
                "type" => "Student",
                "class" => $class,
                "section" => $section,
                "division" => $divition,
                "year" => $year,
                "total" => $count,
                "present" => $p,
                "absent" => $absent
            ];

            insert_data($conn, $array, "attendance");

            if ($success) {
                echo "<script>
                    window.location.href='index.php?action=atend-preview&"
                    . http_build_query([
                        'datetime' => $date,
                        'type' => 'Student',
                        'class' => $class,
                        'section' => $section,
                        'division' => $divition
                    ]) . "';
                </script>";
                exit;
            }

        } else {
            $error = "Already Inserted";
        }
    }


    // TEACHER ATTENDANCE

    if ($type == 'Teacher' && isset($_POST['teacsub'])) {

        $ids = $_POST['teacherid'] ?? [];
        $count = count($ids);
        $p = 0;

        $check = mysqli_query($conn, "
            SELECT * FROM attendance
            WHERE datetime='$date'
            AND type='Teacher'
            AND class=''
            AND section=''
            AND division='$divition'
        ");

        if (mysqli_num_rows($check) == 0) {

            foreach ($ids as $i => $sid) {

                if (isset($present[$i]) && $present[$i] == 'P') {

                    $p++;

                    $sid = mysqli_real_escape_string($conn, $sid);

                    mysqli_query($conn, "
                        INSERT INTO st_attendance
                        (uid, datetime, ip, type, sid, present)
                        VALUES
                        ('$uid','$date','$ip','Teacher','$sid','P')
                    ");
                }
            }

            $absent = $count - $p;

            $array = [
                "uid" => $uid,
                "datetime" => $date,
                "type" => "Teacher",
                "class" => "",
                "ip" => $ip,
                "section" => "",
                "division" => $divition,
                "total" => $count,
                "present" => $p,
                "absent" => $absent
            ];

            insert_data($conn, $array, "attendance");

            if ($success) {
                echo "<script>
                    window.location.href='index.php?action=atend-preview&"
                    . http_build_query([
                        'datetime' => $date,
                        'type' => 'Teacher',
                        'class' => '',
                        'section' => '',
                        'division' => $divition
                    ]) . "';
                </script>";
                exit;
            }

        } else {
            $error = "Already Inserted";
        }
    }


    // STAFF ATTENDANCE

    if ($type == 'Staff' && isset($_POST['submit'])) {

        $ids = $_POST['staffid'] ?? [];
        $count = count($ids);
        $p = 0;

        $check = mysqli_query($conn, "
            SELECT * FROM attendance
            WHERE datetime='$date'
            AND type='Staff'
            AND class=''
            AND section=''
            AND division='$divition'
        ");

        if (mysqli_num_rows($check) == 0) {

            foreach ($ids as $i => $sid) {

                if (isset($present[$i]) && $present[$i] == 'P') {

                    $p++;

                    $sid = mysqli_real_escape_string($conn, $sid);

                    mysqli_query($conn, "
                        INSERT INTO st_attendance
                        (uid, datetime, ip, type, sid, present)
                        VALUES
                        ('$uid','$date','$ip','Staff','$sid','P')
                    ");
                }
            }

            $absent = $count - $p;

            $array = [
                "uid" => $uid,
                "datetime" => $date,
                "type" => "Staff",
                "class" => "",
                "ip" => $ip,
                "section" => "",
                "division" => $divition,
                "total" => $count,
                "present" => $p,
                "absent" => $absent
            ];

            insert_data($conn, $array, "attendance");

            if ($success) {
                echo "<script>
                    window.location.href='index.php?action=atend-preview&"
                    . http_build_query([
                        'datetime' => $date,
                        'type' => 'Staff',
                        'class' => '',
                        'section' => '',
                        'division' => $divition
                    ]) . "';
                </script>";
                exit;
            }

        } else {
            $error = "Already Inserted";
        }
    }
}
?>

<style>
.attendance-wrapper {
    max-width: 1100px;
    margin: 20px auto;
    padding: 15px;
}

.attendance-heading {
    text-align: center;
    font-weight: 700;
    margin-bottom: 25px;
    color: #343a40;
}

.attendance-info {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
}

.attendance-info .info-item {
    margin-bottom: 8px;
    font-size: 15px;
}

.attendance-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.attendance-table th {
    background: #212529;
    color: #fff;
    padding: 13px;
    text-align: center;
}

.attendance-table td {
    padding: 12px;
    vertical-align: middle;
    border-bottom: 1px solid #dee2e6;
}

.attendance-table tbody tr:hover {
    background: #f8f9fa;
}

.attendance-table .student-name {
    font-weight: 600;
}

.present-checkbox {
    width: 22px;
    height: 22px;
    cursor: pointer;
    accent-color: #198754;
}

.present-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-weight: 600;
    color: #198754;
}

.attendance-submit {
    width: 100%;
    padding: 12px;
    font-size: 17px;
    font-weight: 600;
    border-radius: 8px;
    margin-top: 20px;
}

/* Mobile Responsive */

@media(max-width: 767px) {

    .attendance-wrapper {
        padding: 10px;
        margin: 10px auto;
    }

    .attendance-heading {
        font-size: 22px;
        margin-bottom: 18px;
    }

    .attendance-info {
        padding: 12px;
    }

    .attendance-table thead {
        display: none;
    }

    .attendance-table,
    .attendance-table tbody,
    .attendance-table tr,
    .attendance-table td {
        display: block;
        width: 100%;
    }

    .attendance-table tr {
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 10px;
        margin-bottom: 12px;
        padding: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .attendance-table td {
        border: none;
        padding: 7px 5px;
        text-align: left;
    }

    .attendance-table td:first-child {
        font-size: 15px;
        font-weight: 600;
    }

    .attendance-table td:last-child {
        border-top: 1px solid #eee;
        margin-top: 5px;
        padding-top: 12px;
    }

    .present-checkbox {
        width: 25px;
        height: 25px;
    }

    .attendance-submit {
        position: sticky;
        bottom: 10px;
        z-index: 10;
        box-shadow: 0 3px 10px rgba(0,0,0,0.15);
    }
}
</style>

<div class="container-fluid attendance-wrapper">

    <h3 class="attendance-heading">
        <i class="fas fa-clipboard-check"></i>
        Regular Attendance
    </h3>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger text-center">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php } ?>

    <?php if ($type == 'Student') { ?>

        <div class="attendance-info">
            <div class="row">

                <div class="col-6 col-md-3 info-item">
                    <strong>Class:</strong>
                    <?php echo htmlspecialchars($class); ?>
                </div>

                <div class="col-6 col-md-3 info-item">
                    <strong>Group:</strong>
                    <?php echo htmlspecialchars($divition); ?>
                </div>

                <div class="col-6 col-md-3 info-item">
                    <strong>Section:</strong>
                    <?php echo htmlspecialchars($section); ?>
                </div>

                <div class="col-6 col-md-3 info-item">
                    <strong>Year:</strong>
                    <?php echo htmlspecialchars($year); ?>
                </div>

                <div class="col-12 info-item">
                    <strong>Date:</strong>
                    <?php echo htmlspecialchars($date); ?>
                </div>

            </div>
        </div>

        <?php
        $sql = mysqli_query($conn, "
            SELECT * FROM attendance_detail
            WHERE datetime='$date'
            AND class='$class'
            AND section='$section'
            AND year='$year'
        ");

        if (mysqli_num_rows($sql) >= 1) {
        ?>

            <div class="alert alert-danger text-center">
                Already Inserted
            </div>

        <?php } else {

            $query = "
                SELECT * FROM students
                WHERE class='$class'
                AND year='$year'
                AND divition='$divition'
                AND section='$section'
                AND online_power='on'
            ";

            $data = mysqli_query($conn, $query);
            $count = mysqli_num_rows($data);
        ?>

            <form method="post" action="">

                <div class="table-responsive">
                    <table class="table attendance-table">

                        <thead>
                            <tr>
                                <th width="15%">Roll</th>
                                <th>Name</th>
                                <th width="20%">Present</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php
                            $i = 0;

                            while ($result = mysqli_fetch_assoc($data)) {
                            ?>

                                <tr>

                                    <td>
                                        <input type="hidden"
                                            name="studentid[]"
                                            value="<?php echo htmlspecialchars($result['studentid']); ?>">

                                        <input type="hidden"
                                            name="classroll[]"
                                            value="<?php echo htmlspecialchars($result['classroll']); ?>">

                                        <input type="hidden"
                                            name="name[]"
                                            value="<?php echo htmlspecialchars($result['name']); ?>">

                                        <span class="text-muted d-md-none">Roll: </span>
                                        <?php echo htmlspecialchars($result['classroll']); ?>
                                    </td>

                                    <td class="student-name">
                                        <?php echo htmlspecialchars($result['name']); ?>
                                    </td>

                                    <td>
                                        <label class="present-label">
                                            <input type="checkbox"
                                                class="present-checkbox"
                                                name="present[<?php echo $i; ?>]"
                                                value="P">
                                            Present
                                        </label>
                                    </td>

                                </tr>

                            <?php
                                $i++;
                            }
                            ?>

                        </tbody>

                    </table>
                </div>

                <?php if ($count > 0) { ?>
                    <button type="submit" name="stdsub"
                        class="btn btn-success attendance-submit">
                        <i class="fas fa-save"></i>
                        Submit Attendance
                    </button>
                <?php } else { ?>
                    <div class="alert alert-warning text-center">
                        No Student Found!
                    </div>
                <?php } ?>

            </form>

        <?php } ?>

    <?php } ?>


    <?php if ($type == 'Teacher') { ?>

        <div class="attendance-info">
            <strong>Type:</strong> Teacher
            <span class="mx-3"></span>
            <strong>Date:</strong> <?php echo htmlspecialchars($date); ?>
        </div>

        <form method="post" action="">

            <?php
            $data = mysqli_query($conn, "
                SELECT * FROM teachers
                WHERE online_power='on'
            ");

            $count = mysqli_num_rows($data);
            ?>

            <div class="table-responsive">
                <table class="table attendance-table">

                    <thead>
                        <tr>
                            <th width="20%">Teacher ID</th>
                            <th>Name</th>
                            <th width="20%">Present</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $i = 0;
                        while ($result = mysqli_fetch_assoc($data)) {
                        ?>

                            <tr>
                                <td>
                                    <input type="hidden"
                                        name="teacherid[]"
                                        value="<?php echo htmlspecialchars($result['teacherid']); ?>">

                                    <span class="text-muted d-md-none">Teacher ID: </span>
                                    <?php echo htmlspecialchars($result['teacherid']); ?>
                                </td>

                                <td class="student-name">
                                    <?php echo htmlspecialchars($result['name']); ?>
                                </td>

                                <td>
                                    <label class="present-label">
                                        <input type="checkbox"
                                            class="present-checkbox"
                                            name="present[<?php echo $i; ?>]"
                                            value="P">
                                        Present
                                    </label>
                                </td>
                            </tr>

                        <?php
                            $i++;
                        }
                        ?>

                    </tbody>
                </table>
            </div>

            <?php if ($count > 0) { ?>
                <button type="submit" name="teacsub"
                    class="btn btn-success attendance-submit">
                    <i class="fas fa-save"></i>
                    Submit Attendance
                </button>
            <?php } ?>

        </form>

    <?php } ?>


    <?php if ($type == 'Staff') { ?>

        <div class="attendance-info">
            <strong>Type:</strong> Staff
            <span class="mx-3"></span>
            <strong>Date:</strong> <?php echo htmlspecialchars($date); ?>
        </div>

        <form method="post" action="">

            <?php
            $data = mysqli_query($conn, "
                SELECT * FROM staffs
                WHERE online_power='on'
            ");

            $count = mysqli_num_rows($data);
            ?>

            <div class="table-responsive">
                <table class="table attendance-table">

                    <thead>
                        <tr>
                            <th width="20%">Staff ID</th>
                            <th>Name</th>
                            <th width="20%">Present</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php
                        $i = 0;
                        while ($result = mysqli_fetch_assoc($data)) {
                        ?>

                            <tr>
                                <td>
                                    <input type="hidden"
                                        name="staffid[]"
                                        value="<?php echo htmlspecialchars($result['staffid']); ?>">

                                    <span class="text-muted d-md-none">Staff ID: </span>
                                    <?php echo htmlspecialchars($result['staffid']); ?>
                                </td>

                                <td class="student-name">
                                    <?php echo htmlspecialchars($result['name']); ?>
                                </td>

                                <td>
                                    <label class="present-label">
                                        <input type="checkbox"
                                            class="present-checkbox"
                                            name="present[<?php echo $i; ?>]"
                                            value="P">
                                        Present
                                    </label>
                                </td>
                            </tr>

                        <?php
                            $i++;
                        }
                        ?>

                    </tbody>
                </table>
            </div>

            <?php if ($count > 0) { ?>
                <button type="submit" name="submit"
                    class="btn btn-success attendance-submit">
                    <i class="fas fa-save"></i>
                    Submit Attendance
                </button>
            <?php } ?>

        </form>

    <?php } ?>

</div>
