
<?php
include 'header.php';
// header.php থেকে আসছে: $conn, $today, $userid, $ip

$done = "";

$edit = array(
    "id" => "",
    "bba_id" => "",
    "designation" => "",
    "serial_no" => "",
    "session" => ""
);

// ---------- VIEW MODE ----------
$view_mode = isset($_GET['view']) && $_GET['view'] == '1';

// ---------- DELETE ----------
if (isset($_POST['delete'])) {

    $id = (int)$_POST['id'];

    $stmt = mysqli_prepare($conn, "DELETE FROM `committee` WHERE `id` = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $done = "<h4 class='done'>Record deleted successfully</h4>";
    } else {
        $done = "<h4 class='done'>Error : " . htmlspecialchars(mysqli_error($conn)) . "</h4>";
    }

    mysqli_stmt_close($stmt);
}

// ---------- CREATE / UPDATE ----------
if (isset($_POST['submit'])) {

    $id          = (int)$_POST['id'];
    $bba_id      = trim($_POST['bba_id']);
    $designation = trim($_POST['designation']);
    $serial_no   = (int)$_POST['serial_no'];
    $session     = trim($_POST['session']);

    if ($bba_id === "" || $designation === "" || $session === "") {

        $done = "<h4 class='done'>BBA ID, Designation ও Session অবশ্যই দিতে হবে</h4>";

        $edit = array(
            "id" => $id ? $id : "",
            "bba_id" => $bba_id,
            "designation" => $designation,
            "serial_no" => $serial_no,
            "session" => $session
        );

    } else {

        if ($id > 0) {

            // UPDATE
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE `committee`
                SET `bba_id`=?, `designation`=?, `serial_no`=?,
                `session`=?, `updated_at`=?, `updated_by`=?, `updated_ip`=?
                WHERE `id`=?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssissssi",
                $bba_id,
                $designation,
                $serial_no,
                $session,
                $today,
                $userid,
                $ip,
                $id
            );

            $msg = "Record updated successfully";

        } else {

            // CREATE
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO `committee`
                (`bba_id`, `designation`, `serial_no`, `session`,
                `created_at`, `created_by`, `created_ip`)
                VALUES (?,?,?,?,?,?,?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssissss",
                $bba_id,
                $designation,
                $serial_no,
                $session,
                $today,
                $userid,
                $ip
            );

            $msg = "New record created successfully";
        }

        if (mysqli_stmt_execute($stmt)) {

            $done = "<h4 class='done'>" . $msg . "</h4>";

        } else {

            $done = "<h4 class='done'>Error : " . htmlspecialchars(mysqli_error($conn)) . "</h4>";

            $edit = array(
                "id" => $id ? $id : "",
                "bba_id" => $bba_id,
                "designation" => $designation,
                "serial_no" => $serial_no,
                "session" => $session
            );
        }

        mysqli_stmt_close($stmt);
    }
}

// ---------- EDIT ----------
if (isset($_GET['edit'])) {

    $eid = (int)$_GET['edit'];

    $eres = mysqli_query(
        $conn,
        "SELECT `id`, `bba_id`, `designation`, `serial_no`, `session`
        FROM `committee` WHERE `id` = $eid"
    );

    if ($eres && mysqli_num_rows($eres) > 0) {
        $edit = mysqli_fetch_assoc($eres);
    }

    $view_mode = false;
}

// ---------- SEARCH ----------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// ---------- READ ----------
if ($view_mode) {

    $sql = "SELECT * FROM `committee`";

    if ($search !== "") {

        $sql .= " WHERE `session` LIKE '%" .
            mysqli_real_escape_string($conn, $search) .
            "%' OR `bba_id` LIKE '%" .
            mysqli_real_escape_string($conn, $search) .
            "%'";
    }

    $sql .= " ORDER BY `session` DESC, `serial_no` ASC";

    $listres = mysqli_query($conn, $sql);
}

?>

<style>

    .action-btn {
        display: inline-block;
        padding: 6px 14px;
        background: #333;
        color: #fff;
        text-decoration: none;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 14px;
    }

    .action-btn:hover {
        background: #555;
        color: #fff;
    }

    .action-group {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 5px;
    }

    .action-group form {
        margin: 0;
    }

    /* Search Input and Button */
    .search-box {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-box input[type="text"] {
        width: 250px;
        padding: 7px 10px;
        margin: 0;
    }

    .search-box input[type="submit"] {
        margin: 0;
    }

</style>


<section class="sec">

    <h2 style="width:348px; margin-left:36%;">
        <?php echo $view_mode ? 'Committee List' : 'Committee'; ?>
    </h2>

    <?php echo $done; ?>


    <?php if (!$view_mode) { ?>

        <!-- CREATE / UPDATE FORM -->

        <div class="row">

            <div class="PI">

                <form action="committee.php" method="POST">

                    <input type="hidden" name="id"
                        value="<?php echo htmlspecialchars($edit['id']); ?>">

                    <div class="frm">

                        <label>BBA ID :</label>

                        <input type="text" name="bba_id"
                            value="<?php echo htmlspecialchars($edit['bba_id']); ?>"
                            required><br>


                        <label>Designation :</label>

                        <input type="text" name="designation"
                            value="<?php echo htmlspecialchars($edit['designation']); ?>"
                            required><br>


                        <label>Serial No :</label>

                        <input type="number" name="serial_no" min="0"
                            value="<?php echo htmlspecialchars($edit['serial_no']); ?>"><br>


                        <label>Session :</label>

                        <input type="text" name="session"
                            placeholder="যেমন: 2025-2026"
                            value="<?php echo htmlspecialchars($edit['session']); ?>"
                            required><br>

                    </div>


                    <input type="submit" name="submit"
                        value="<?php echo $edit['id'] ? 'Update' : 'Submit'; ?>">

                    <a href="committee.php?view=1"
                        target="_blank"
                        class="action-btn">
                        View
                    </a>

                    <?php if ($edit['id']) { ?>

                        <a href="committee.php" class="action-btn">
                            Cancel
                        </a>

                    <?php } ?>

                </form>

            </div>

        </div>


    <?php } else { ?>


        <!-- SEARCH SECTION -->

        <div class="row">

            <form action="committee.php" method="GET" class="search-box">

                <input type="hidden" name="view" value="1">

                <input type="text"
                    name="search"
                    placeholder="Search by Session or BBA ID"
                    value="<?php echo htmlspecialchars($search); ?>">

                <input type="submit" value="Search">

                <a href="committee.php?view=1" class="action-btn">
                    Reset
                </a>

            </form>

        </div>


        <!-- COMMITTEE LIST -->

        <div class="row" style="margin-top:25px; overflow-x:auto;">

            <table border="1" cellpadding="6" cellspacing="0"
                style="width:100%; border-collapse:collapse; text-align:center;">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>BBA ID</th>
                        <th>Designation</th>
                        <th>Serial No</th>
                        <th>Session</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $sl = 0;

                    if ($listres && mysqli_num_rows($listres) > 0) {

                        while ($r = mysqli_fetch_assoc($listres)) {

                            $sl++;

                    ?>

                            <tr>

                                <td><?php echo $sl; ?></td>

                                <td>
                                    <?php echo htmlspecialchars($r['bba_id']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['designation']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['serial_no']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['session']); ?>
                                </td>

                                <td>

                                    <div class="action-group">

                                        <a href="committee.php?edit=<?php echo (int)$r['id']; ?>"
                                            class="action-btn">
                                            Edit
                                        </a>

                                        <form action="committee.php?view=1&search=<?php echo urlencode($search); ?>"
                                            method="POST"
                                            onsubmit="return confirm('সত্যিই ডিলিট করতে চান?');">

                                            <input type="hidden" name="id"
                                                value="<?php echo (int)$r['id']; ?>">

                                            <input type="submit" name="delete"
                                                value="Delete"
                                                class="action-btn">

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php

                        }

                    } else {

                        ?>

                        <tr>
                            <td colspan="6">কোনো রেকর্ড নেই</td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</section>


<?php
include 'footer.php';
?>
