<?php
// Output buffering
ob_start();
include 'header.php';

// header.php থেকে আসছে: $conn, $today, $userid, $ip

// ---------- REDIRECT FUNCTION ----------
function go_to($url)
{
    if (!headers_sent()) {
        header("Location: " . $url);
        exit;
    }

    echo "<script>window.location.href=" . json_encode($url) . ";</script>";
    exit;
}

// ---------- DEFAULT DATA ----------
$done = "";

$edit = array(
    "nid" => "",
    "type" => "",
    "date" => "",
    "name" => ""
);

// ---------- SUCCESS MESSAGE ----------
$flash = array(
    "created" => "New notice created successfully",
    "updated" => "Notice updated successfully",
    "deleted" => "Notice deleted successfully"
);

if (isset($_GET['msg']) && isset($flash[$_GET['msg']])) {
    $done = "<h4 class='done'>" . $flash[$_GET['msg']] . "</h4>";
}

// ---------- VIEW MODE ----------
$view_mode = isset($_GET['view']) && $_GET['view'] == '1';

// ---------- DELETE ----------
if (isset($_POST['delete'])) {

    $id = (int)$_POST['id'];

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM `notices` WHERE `nid` = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        go_to("notices.php?view=1&msg=deleted");

    } else {

        $done = "<h4 class='done'>Error : " .
            htmlspecialchars(mysqli_error($conn)) . "</h4>";
    }

    mysqli_stmt_close($stmt);
}

// ---------- CREATE / UPDATE ----------
if (isset($_POST['submit'])) {
    $uploadOk = 1;
$target_dir = "uploads/";

echo $target_file = $target_dir . rand(). basename($_FILES["image"]["name"]);
$imageFileType = strtolower(pathinfo($target_file,PATHINFO_EXTENSION));

// Check if file already exists
if (file_exists($target_file)) {
    $redalert="<h4 class='redalert'>Sorry, file already exists</h4>";
    $uploadOk = 0;
}
// Check file size
if ($_FILES["image"]["size"] > 500000) {
	$redalert="<h4 class='redalert'>Sorry, your file is too large</h4>";
    $uploadOk = 0;
}
// Allow certain file formats
if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
&& $imageFileType != "gif" && $imageFileType != "pdf" ) {
	$redalert="<h4 class='redalert'>Sorry, only pdf JPG, JPEG, PNG & GIF files are allowed</h4>";
    $uploadOk = 0;
}

    $id   = (int)$_POST['nid'];
    $type = trim($_POST['type']);
    $date = trim($_POST['date']);
    $name = trim($_POST['name']);

    if ($type === "" || $date === "" || $name === "") {

        $done = "<h4 class='done'>Type, Date ও Name অবশ্যই দিতে হবে</h4>";

        $edit = array(
            "nid" => $id ? $id : "",
            "type" => $type,
            "date" => $date,
            "name" => $name
        );

    } else {

        if ($id > 0) {

            // UPDATE
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE `notices`
                SET `type`=?, `date`=?, `name`=?, `name`=?,
                `updatetime`=?, `upid`=?, `upip`=?
                WHERE `nid`=?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssi",
                $type,
                $date,
                $name,
                $target_file,
                $today,
                $userid,
                $ip,
                $id
            );

            $okmsg = "updated";

        } else {

            // CREATE
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO `notices`
                (`datetime`, `ip`, `type`, `date`, `name`, `file`)
                VALUES (?, ?, ?, ?, ?,?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ssssss",
                $today,
                $ip,
                $type,
                $date,
                $name,
                $target_file
            );
           $okmsg = "created"; 
            
        }

        if (mysqli_stmt_execute($stmt)) {
            $last_id = mysqli_insert_id($conn);
            
            if ($last_id) 
{
	move_uploaded_file($_FILES["image"]["tmp_name"], $target_file);
    
	
} 

            mysqli_stmt_close($stmt);

            go_to("notices.php?msg=" . $okmsg);

        } else {

            $done = "<h4 class='done'>Error : " .
                htmlspecialchars(mysqli_error($conn)) . "</h4>";

            $edit = array(
                "nid" => $id ? $id : "",
                "type" => $type,
                "date" => $date,
                "name" => $name
            );
        }

        mysqli_stmt_close($stmt);
    }
}

// ---------- EDIT page data view ----------
if (isset($_GET['edit'])) {

    $eid = (int)$_GET['edit'];

    $eres = mysqli_query(
        $conn,
        "SELECT `nid`, `type`, `date`, `name`
        FROM `notices` WHERE `nid` = $eid"
    );

    if ($eres && mysqli_num_rows($eres) > 0) {
        $edit = mysqli_fetch_assoc($eres);
    }

    $view_mode = false;
}

// ---------- READ ----------
$listres = false;

if ($view_mode) {

    $sql = "SELECT `nid`, `type`, `date`, `name`
            FROM `notices`
            ORDER BY `nid` DESC";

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
        flex-wrap: wrap;
    }

    .action-group form {
        margin: 0;
    }

    .notice-table {
        width: 100%;
        border-collapse: collapse;
        text-align: center;
        table-layout: fixed;
    }

    .notice-table th,
    .notice-table td {
        padding: 8px;
        overflow-wrap: anywhere;
        vertical-align: middle;
    }

    .notice-table th:last-child {
        width: 190px;
    }

    .notice-table td:last-child {
        width: 190px;
    }

    .notice-list {
        width: 100%;
        max-width: 100%;
        margin: 25px auto 0;
    }

    .notice-list table {
        margin: 0 auto;
    }

    @media (max-width: 600px) {
        .notice-table th,
        .notice-table td {
            padding: 5px;
            font-size: 12px;
        }

        .notice-table th:last-child,
        .notice-table td:last-child {
            width: 125px;
        }

        .action-btn {
            padding: 5px 8px;
            font-size: 12px;
        }
    }
</style>

<section class="sec">

    <h2 style="width:348px; margin-left:36%;">
        <?php echo $view_mode ? 'Notice List' : 'Notices'; ?>
    </h2>

    <?php echo $done; ?>

    <?php if (!$view_mode) { ?>

        <!-- CREATE / UPDATE FORM -->

        <div class="row">

            <div class="PI">

                <form action="notices.php" method="POST" enctype="multipart/form-data">

                    <input type="hidden" name="nid"
                        value="<?php echo htmlspecialchars($edit['nid']); ?>">

                    <div class="frm">

                        <label>Type :</label>

                        <input type="text" name="type"
                            value="<?php echo htmlspecialchars($edit['type']); ?>"
                            required><br>

                        <label>Date :</label>

                        <input type="date" name="date"
                            value="<?php echo htmlspecialchars($edit['date']); ?>"
                            required><br>

                        <label>Name :</label>

                        <input type="text" name="name"
                            value="<?php echo htmlspecialchars($edit['name']); ?>"
                            required><br>
                            
                        <label>File :</label>

                        <input type="file" name="image"
                            required><br>    

                    </div>

                    <input type="submit" name="submit"
                        value="<?php echo $edit['nid'] ? 'Update' : 'Submit'; ?>">

                    <?php if ($edit['nid']) { ?>

                        <a href="notices.php" class="action-btn">
                            Cancel
                        </a>

                    <?php } ?>

                    <a href="notices.php?view=1"
                        target="_blank"
                        class="action-btn">
                        View
                    </a>

                </form>

            </div>

        </div>

    <?php } else { ?>

        <!-- NOTICE LIST -->

        <div class="row notice-list">

            <table border="1" cellpadding="6" cellspacing="0"
                class="notice-table">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Date</th>
                        <th>Name</th>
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
                                    <?php echo htmlspecialchars($r['type']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['date']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['name']); ?>
                                </td>

                                <td>

                                    <div class="action-group">

                                        <a href="notices.php?edit=<?php echo htmlspecialchars($r['nid']); ?>"
                                            class="action-btn">
                                            Edit
                                        </a>

                                        <form action="notices.php?view=1"
                                            method="POST"
                                            onsubmit="return confirm('সত্যিই ডিলিট করতে চান?');">

                                            <input type="hidden" name="id"
                                                value="<?php echo htmlspecialchars($r['nid']); ?>">

                                            <input type="submit" name="delete"
                                                value="Delete"
                                                class="action-btn"
                                                style="background:#dc3545; color:#fff;">

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php

                        }

                    } else {

                        ?>

                        <tr>
                            <td colspan="5">কোনো Notice নেই</td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    <?php } ?>

</section>

<?php
include 'footer.php';
ob_end_flush();
?>
