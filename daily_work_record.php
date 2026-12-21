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

// ---------- DELETE OLD FILE FROM DISK (শুধু uploads/ ফোল্ডারের ভেতরের ফাইল) ----------
function remove_file($path)
{
    if ($path !== "" && strpos($path, "uploads/") === 0 && strpos($path, "..") === false) {
        if (is_file($path)) {
            @unlink($path);
        }
    }
}

// ---------- DEFAULT DATA ----------
$done = "";

$edit = array(
    "id" => "",
    "title" => "",
    "album" => "",
    "category" => "",
    "alt" => "",
    "file" => ""
);

// ---------- SUCCESS MESSAGE ----------
$flash = array(
    "created" => "New photo added successfully",
    "updated" => "Photo updated successfully",
    "deleted" => "Photo deleted successfully"
);

if (isset($_GET['msg']) && isset($flash[$_GET['msg']])) {
    $done = "<h4 class='done'>" . $flash[$_GET['msg']] . "</h4>";
}

// ---------- VIEW MODE ----------
$view_mode = isset($_GET['view']) && $_GET['view'] == '1';

// ---------- DELETE ----------
if (isset($_POST['delete'])) {

    $id = (int)$_POST['id'];

    // পুরোনো ফাইলের path আগে নিয়ে রাখি
    $del_file = "";

    $del_res = mysqli_query(
        $conn,
        "SELECT `file` FROM `gallery` WHERE `id` = $id"
    );

    if ($del_res && mysqli_num_rows($del_res) > 0) {

        $del_data = mysqli_fetch_assoc($del_res);

        $del_file = $del_data['file'];
    }

    $stmt = mysqli_prepare(
        $conn,
        "DELETE FROM `gallery` WHERE `id` = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        remove_file($del_file);

        go_to("gallery.php?view=1&msg=deleted");

    } else {

        $done = "<h4 class='done'>Error : " .
            htmlspecialchars(mysqli_stmt_error($stmt)) . "</h4>";

        mysqli_stmt_close($stmt);
    }
}

// ---------- CREATE / UPDATE ----------
if (isset($_POST['submit'])) {

    $id       = (int)$_POST['id'];
    $title    = trim($_POST['title']);
    $album    = trim($_POST['album']);
    $category = trim($_POST['category']);
    $alt      = trim($_POST['alt']);

    $target_dir = "uploads/";
    $file = "";
    $old_file = "";
    $new_file_uploaded = false;

    // ---------- GET OLD FILE ----------
    if ($id > 0) {

        $old_res = mysqli_query(
            $conn,
            "SELECT `file` FROM `gallery` WHERE `id` = $id"
        );

        if ($old_res && mysqli_num_rows($old_res) > 0) {

            $old_data = mysqli_fetch_assoc($old_res);

            $file = $old_data['file'];

            $old_file = $old_data['file'];
        }
    }

    // ---------- CHECK FILE ----------
    $file_selected = (
        isset($_FILES['file']) &&
        $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE
    );

    $upload_valid = true;

    // CREATE হলে File বাধ্যতামূলক (শুধু এটাই required)
    if ($id <= 0 && !$file_selected) {

        $done = "<h4 class='done'>Please select an image</h4>";
        $upload_valid = false;
    }

    // ---------- FILE VALIDATION ----------
    if ($file_selected && $upload_valid) {

        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {

            $done = "<h4 class='done'>File upload error</h4>";
            $upload_valid = false;

        } else {

            $file_size = $_FILES['file']['size'];

            $extension = strtolower(
                pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION)
            );

            $allowed_extensions = array(
                'jpg',
                'jpeg',
                'png',
                'gif'
            );

            // File size check
            if ($file_size > 3 * 1024 * 1024) {

                $done = "<h4 class='done'>Sorry, your file is too large</h4>";
                $upload_valid = false;

            }

            // File format check
            elseif (!in_array($extension, $allowed_extensions)) {

                $done = "<h4 class='done'>Only JPG, JPEG, PNG & GIF files are allowed</h4>";
                $upload_valid = false;

            }

            // Actual image check
            elseif (getimagesize($_FILES['file']['tmp_name']) === false) {

                $done = "<h4 class='done'>Invalid image file</h4>";
                $upload_valid = false;

            }

            // Upload directory check
            elseif (!is_dir($target_dir) || !is_writable($target_dir)) {

                $done = "<h4 class='done'>Upload directory is not available or writable</h4>";
                $upload_valid = false;

            }

            // Generate unique filename
            if ($upload_valid) {

                $new_name = uniqid(true) . '.' . $extension;

                $target_file = $target_dir . $new_name;

                if (!move_uploaded_file(
                    $_FILES['file']['tmp_name'],
                    $target_file
                )) {

                    $done = "<h4 class='done'>File upload failed</h4>";
                    $upload_valid = false;

                } else {

                    $new_file_uploaded = true;

                    $file = $target_file;
                }
            }
        }
    }

    // ---------- SAVE DATA ----------
    if ($upload_valid && $done === "") {

        if ($id > 0) {

            // ---------- UPDATE ----------

            if ($new_file_uploaded) {

                // UPDATE WITH NEW FILE
                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE `gallery`
                    SET `title`=?,
                        `album`=?,
                        `category`=?,
                        `alt`=?,
                        `file`=?
                    WHERE `id`=?"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "sssssi",
                    $title,
                    $album,
                    $category,
                    $alt,
                    $file,
                    $id
                );

            } else {

                // UPDATE WITHOUT CHANGING OLD FILE
                $stmt = mysqli_prepare(
                    $conn,
                    "UPDATE `gallery`
                    SET `title`=?,
                        `album`=?,
                        `category`=?,
                        `alt`=?
                    WHERE `id`=?"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssi",
                    $title,
                    $album,
                    $category,
                    $alt,
                    $id
                );
            }

            $okmsg = "updated";

        } else {

            // ---------- CREATE ----------
            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO `gallery`
                (`title`, `album`, `category`, `alt`, `file`)
                VALUES (?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "sssss",
                $title,
                $album,
                $category,
                $alt,
                $file
            );

            $okmsg = "created";
        }

        // ---------- EXECUTE QUERY ----------
        if ($stmt && mysqli_stmt_execute($stmt)) {

            mysqli_stmt_close($stmt);

            // নতুন ফাইল দিয়ে Update হলে পুরোনো ফাইল মুছে ফেলবে
            if ($new_file_uploaded && $old_file !== "") {

                remove_file($old_file);
            }

            go_to("gallery.php?msg=" . $okmsg);

        } else {

            $done = "<h4 class='done'>Error : " .
                htmlspecialchars(mysqli_stmt_error($stmt)) . "</h4>";

            mysqli_stmt_close($stmt);

            // Database error হলে নতুন Upload করা File সরিয়ে ফেলবে
            if ($new_file_uploaded && file_exists($target_file)) {

                unlink($target_file);

                $file = $old_file;
            }
        }
    }

    // ---------- RESTORE FORM DATA ----------
    if ($done !== "") {

        $edit = array(
            "id" => $id ? $id : "",
            "title" => $title,
            "album" => $album,
            "category" => $category,
            "alt" => $alt,
            "file" => $file
        );
    }
}

// ---------- EDIT PAGE DATA VIEW ----------
if (isset($_GET['edit'])) {

    $eid = (int)$_GET['edit'];

    $eres = mysqli_query(
        $conn,
        "SELECT `id`, `title`, `album`,
                `category`, `alt`, `file`
         FROM `gallery`
         WHERE `id` = $eid"
    );

    if ($eres && mysqli_num_rows($eres) > 0) {

        $edit = mysqli_fetch_assoc($eres);
    }

    $view_mode = false;
}

// ---------- READ ----------
$listres = false;

if ($view_mode) {

    $sql = "SELECT `id`, `title`, `album`,
                   `category`, `alt`, `file`
            FROM `gallery`
            ORDER BY `id` DESC";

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
        width: 150px;
    }

    .notice-table td:last-child {
        width: 150px;
    }

    .notice-list {
        width: 100%;
        max-width: 100%;
        margin: 25px auto 0;
    }

    .notice-list table {
        margin: 0 auto;
    }

    .text-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.5;
        max-height: 3em;
        white-space: normal;
    }

    .thumbnail-img {
        width: 70px;
        height: 60px;
        object-fit: cover;
        border-radius: 4px;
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
        <?php echo $view_mode ? 'Gallery List' : 'Gallery'; ?>
    </h2>

    <?php echo $done; ?>

    <?php if (!$view_mode) { ?>

        <!-- CREATE / UPDATE FORM -->

        <div class="row">

            <div class="PI">

                <form action="gallery.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <input type="hidden" name="id"
                        value="<?php echo htmlspecialchars($edit['id']); ?>">

                    <div class="frm">

                        <label>Title :</label>

                        <input type="text" name="title"
                            value="<?php echo htmlspecialchars($edit['title']); ?>"><br>

                        <label>Album :</label>

                        <input type="text" name="album"
                            value="<?php echo htmlspecialchars($edit['album']); ?>"><br>

                        <label>Category :</label>

                        <input type="text" name="category"
                            value="<?php echo htmlspecialchars($edit['category']); ?>"><br>

                        <label>Alt :</label>

                        <input type="text" name="alt"
                            value="<?php echo htmlspecialchars($edit['alt']); ?>"><br>

                        <label>File :</label>

                        <input type="file"
                            name="file"
                            accept=".jpg,.jpeg,.png,.gif"
                            <?php echo empty($edit['id']) ? 'required' : ''; ?>><br>

                        <?php if (!empty($edit['file'])) { ?>

                            <p>
                                Current Image:

                                <a href="<?php echo htmlspecialchars($edit['file']); ?>"
                                    target="_blank">
                                    View Image
                                </a>
                            </p>

                            <img src="<?php echo htmlspecialchars($edit['file']); ?>"
                                alt="<?php echo htmlspecialchars($edit['alt']); ?>"
                                style="width:100px; height:80px; object-fit:cover;">

                        <?php } ?>

                    </div>

                    <input type="submit" name="submit"
                        value="<?php echo $edit['id'] ? 'Update' : 'Submit'; ?>">

                    <?php if ($edit['id']) { ?>

                        <a href="gallery.php" class="action-btn">
                            Cancel
                        </a>

                    <?php } ?>

                    <a href="gallery.php?view=1"
                        target="_blank"
                        class="action-btn">
                        View
                    </a>

                </form>

            </div>

        </div>

    <?php } else { ?>

        <!-- GALLERY LIST -->

        <div class="row notice-list">

            <table border="1" cellpadding="6" cellspacing="0"
                class="notice-table">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Title</th>

                        <th>Album</th>

                        <th>Category</th>

                        <th>Alt</th>

                        <th>File</th>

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

                                <td>
                                    <?php echo $sl; ?>
                                </td>

                                <td>
                                    <div class="text-clamp"
                                        title="<?php echo htmlspecialchars($r['title']); ?>">
                                        <?php echo htmlspecialchars($r['title']); ?>
                                    </div>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['album']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['category']); ?>
                                </td>

                                <td>
                                    <div class="text-clamp"
                                        title="<?php echo htmlspecialchars($r['alt']); ?>">
                                        <?php echo htmlspecialchars($r['alt']); ?>
                                    </div>
                                </td>

                                <td>

                                    <?php if (!empty($r['file'])) { ?>

                                        <a href="<?php echo htmlspecialchars($r['file']); ?>"
                                            target="_blank">

                                            <img src="<?php echo htmlspecialchars($r['file']); ?>"
                                                alt="<?php echo htmlspecialchars($r['alt']); ?>"
                                                class="thumbnail-img">

                                        </a>

                                    <?php } else { ?>

                                        No Image

                                    <?php } ?>

                                </td>

                                <td>

                                    <div class="action-group">

                                        <a href="gallery.php?edit=<?php echo (int)$r['id']; ?>"
                                            class="action-btn">
                                            Edit
                                        </a>

                                        <form action="gallery.php?view=1"
                                            method="POST"
                                            onsubmit="return confirm('সত্যিই ডিলিট করতে চান?');">

                                            <input type="hidden" name="id"
                                                value="<?php echo (int)$r['id']; ?>">

                                            <input type="submit" name="delete"
                                                value="Delete"
                                                class="action-btn"
                                                style="background:#dc3545; color:#fff; width:70px">

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        <?php

                        }

                    } else {

                        ?>

                        <tr>

                            <td colspan="7">
                                কোনো Photo নেই
                            </td>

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