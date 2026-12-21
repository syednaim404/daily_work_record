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
    "id" => "",
    "title" => "",
    "url_title" => "",
    "extra" => "",
    "content" => "",
    "tumbnail" => ""
);

// ---------- SUCCESS MESSAGE ----------
$flash = array(
    "created" => "New post created successfully",
    "updated" => "Post updated successfully",
    "deleted" => "Post deleted successfully"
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
        "DELETE FROM `ckpost` WHERE `id` = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {

        mysqli_stmt_close($stmt);

        go_to("ckpost.php?view=1&msg=deleted");

    } else {

        $done = "<h4 class='done'>Error : " .
            htmlspecialchars(mysqli_stmt_error($stmt)) . "</h4>";

        mysqli_stmt_close($stmt);
    }
}

// ---------- CREATE / UPDATE ----------
if (isset($_POST['submit'])) {

    $id        = (int)$_POST['id'];
    $title     = trim($_POST['title']);
    $url_title = trim($_POST['url_title']);
    $extra     = trim($_POST['extra']);
    $content   = trim($_POST['content']);

    $target_dir = "uploads/";
    $tumbnail = "";
    $new_file_uploaded = false;

    // ---------- GET OLD IMAGE ----------
    if ($id > 0) {

        $old_id = (int)$id;

        $old_res = mysqli_query(
            $conn,
            "SELECT `tumbnail` FROM `ckpost` WHERE `id` = $old_id"
        );

        if ($old_res && mysqli_num_rows($old_res) > 0) {

            $old_data = mysqli_fetch_assoc($old_res);

            $tumbnail = $old_data['tumbnail'];
        }
    }

    // ---------- VALIDATE INPUT ----------
    if ($url_title === "" || $extra === "") {

        $done = "<h4 class='done'>URL Title ও Extra অবশ্যই দিতে হবে</h4>";

    } else {

        // ---------- CHECK FILE ----------
        $file_selected = (
            isset($_FILES['tumbnail']) &&
            $_FILES['tumbnail']['error'] !== UPLOAD_ERR_NO_FILE
        );

        $upload_valid = true;

        // CREATE হলে Image বাধ্যতামূলক
        if ($id <= 0 && !$file_selected) {

            $done = "<h4 class='done'>Please select an image</h4>";
            $upload_valid = false;
        }

        // ---------- FILE VALIDATION ----------
        if ($file_selected && $upload_valid) {

            if ($_FILES['tumbnail']['error'] !== UPLOAD_ERR_OK) {

                $done = "<h4 class='done'>File upload error</h4>";
                $upload_valid = false;

            } else {

                $file_size = $_FILES['tumbnail']['size'];

                $extension = strtolower(
                    pathinfo($_FILES['tumbnail']['name'], PATHINFO_EXTENSION)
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
                elseif (getimagesize($_FILES['tumbnail']['tmp_name']) === false) {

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
                        $_FILES['tumbnail']['tmp_name'],
                        $target_file
                    )) {

                        $done = "<h4 class='done'>File upload failed</h4>";
                        $upload_valid = false;

                    } else {

                        $new_file_uploaded = true;

                        $tumbnail = $target_file;
                    }
                }
            }
        }

        // ---------- SAVE DATA ----------
        if ($upload_valid && $done === "") {

            if ($id > 0) {

                // ---------- UPDATE ----------

                if ($new_file_uploaded) {

                    // UPDATE WITH NEW IMAGE
                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE `ckpost`
                        SET `title`=?,
                            `url_title`=?,
                            `extra`=?,
                            `content`=?,
                            `tumbnail`=?,
                            `updatetime`=?,
                            `upid`=?,
                            `upip`=?
                        WHERE `id`=?"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "ssssssssi",
                        $title,
                        $url_title,
                        $extra,
                        $content,
                        $tumbnail,
                        $today,
                        $userid,
                        $ip,
                        $id
                    );

                } else {

                    // UPDATE WITHOUT CHANGING OLD IMAGE
                    $stmt = mysqli_prepare(
                        $conn,
                        "UPDATE `ckpost`
                        SET `title`=?,
                            `url_title`=?,
                            `extra`=?,
                            `content`=?,
                            `updatetime`=?,
                            `upid`=?,
                            `upip`=?
                        WHERE `id`=?"
                    );

                    mysqli_stmt_bind_param(
                        $stmt,
                        "sssssssi",
                        $title,
                        $url_title,
                        $extra,
                        $content,
                        $today,
                        $userid,
                        $ip,
                        $id
                    );
                }

                $okmsg = "updated";

            } else {

                // ---------- CREATE ----------
                $stmt = mysqli_prepare(
                    $conn,
                    "INSERT INTO `ckpost`
                    (`uid`, `datetime`, `ip`, `title`,
                     `url_title`, `extra`, `content`, `tumbnail`)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
                );

                mysqli_stmt_bind_param(
                    $stmt,
                    "isssssss",
                    $userid,
                    $today,
                    $ip,
                    $title,
                    $url_title,
                    $extra,
                    $content,
                    $tumbnail
                );

                $okmsg = "created";
            }

            // ---------- EXECUTE QUERY ----------
            if ($stmt && mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                go_to("ckpost.php?msg=" . $okmsg);

            } else {

                $done = "<h4 class='done'>Error : " .
                    htmlspecialchars(mysqli_stmt_error($stmt)) . "</h4>";

                mysqli_stmt_close($stmt);

                // Database error হলে নতুন Upload করা Image সরিয়ে ফেলবে
                if ($new_file_uploaded && file_exists($target_file)) {

                    unlink($target_file);
                }
            }
        }
    }

    // ---------- RESTORE FORM DATA ----------
    if ($done !== "") {

        $edit = array(
            "id" => $id ? $id : "",
            "title" => $title,
            "url_title" => $url_title,
            "extra" => $extra,
            "content" => $content,
            "tumbnail" => $tumbnail
        );
    }
}

// ---------- EDIT PAGE DATA VIEW ----------
if (isset($_GET['edit'])) {

    $eid = (int)$_GET['edit'];

    // mysqli_stmt_get_result() (mysqlnd লাগে) বাদ দিয়ে সাধারণ query ব্যবহার করা হয়েছে
    $eres = mysqli_query(
        $conn,
        "SELECT `id`, `title`, `url_title`,
                `extra`, `content`, `tumbnail`
         FROM `ckpost`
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

    $sql = "SELECT `id`, `title`, `url_title`,
                   `extra`, `content`, `tumbnail`
            FROM `ckpost`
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

    .content-clamp {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        line-height: 1.5;
        max-height: 3em;
        text-align: left;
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
        <?php echo $view_mode ? 'Post List' : 'Posts'; ?>
    </h2>

    <?php echo $done; ?>

    <?php if (!$view_mode) { ?>

        <!-- CREATE / UPDATE FORM -->

        <div class="row">

            <div class="PI">

                <form action="ckpost.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <input type="hidden" name="id"
                        value="<?php echo htmlspecialchars($edit['id']); ?>">

                    <div class="frm">

                        <label>Title :</label>

                        <input type="text" name="title"
                            value="<?php echo htmlspecialchars($edit['title']); ?>"><br>

                        <label>URL Title :</label>

                        <input type="text" name="url_title"
                            value="<?php echo htmlspecialchars($edit['url_title']); ?>"
                            required><br>

                        <label>Name :</label>

                        <input type="text" name="extra"
                            value="<?php echo htmlspecialchars($edit['extra']); ?>"
                            required><br>

                        <label>Content :</label>

                        <textarea name="content" rows="5"><?php
                            echo htmlspecialchars($edit['content']);
                        ?></textarea><br>

                        <label>Thumbnail :</label>

                        <input type="file"
                            name="tumbnail"
                            accept=".jpg,.jpeg,.png,.gif"
                            <?php echo empty($edit['id']) ? 'required' : ''; ?>><br>

                        <?php if (!empty($edit['tumbnail'])) { ?>

                            <p>
                                Current Image:

                                <a href="<?php echo htmlspecialchars($edit['tumbnail']); ?>"
                                    target="_blank">
                                    View Image
                                </a>
                            </p>

                            <img src="<?php echo htmlspecialchars($edit['tumbnail']); ?>"
                                alt="Current Thumbnail"
                                style="width:100px; height:80px; object-fit:cover;">

                        <?php } ?>

                    </div>

                    <input type="submit" name="submit"
                        value="<?php echo $edit['id'] ? 'Update' : 'Submit'; ?>">

                    <?php if ($edit['id']) { ?>

                        <a href="ckpost.php" class="action-btn">
                            Cancel
                        </a>

                    <?php } ?>

                    <a href="ckpost.php?view=1"
                        target="_blank"
                        class="action-btn">
                        View
                    </a>

                </form>

            </div>

        </div>

    <?php } else { ?>

        <!-- POST LIST -->

        <div class="row notice-list">

            <table border="1" cellpadding="6" cellspacing="0"
                class="notice-table">

                <thead>

                    <tr>

                        <th>#</th>

                        <th>Title</th>

                        <th>URL Title</th>

                        <th>Name</th>

                        <th>Content</th>

                        <th>Thumbnail</th>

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
                                    <?php echo htmlspecialchars($r['title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['url_title']); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($r['extra']); ?>
                                </td>

                                <td>
                                    <div class="content-clamp"
                                        title="<?php echo htmlspecialchars($r['content']); ?>">
                                        <?php echo htmlspecialchars($r['content']); ?>
                                    </div>
                                </td>

                                <td>

                                    <?php if (!empty($r['tumbnail'])) { ?>

                                        <a href="<?php echo htmlspecialchars($r['tumbnail']); ?>"
                                            target="_blank">

                                            <img src="<?php echo htmlspecialchars($r['tumbnail']); ?>"
                                                alt="Thumbnail"
                                                class="thumbnail-img">

                                        </a>

                                    <?php } else { ?>

                                        No Image

                                    <?php } ?>

                                </td>

                                <td>

                                    <div class="action-group">

                                        <a href="ckpost.php?edit=<?php echo (int)$r['id']; ?>"
                                            class="action-btn">
                                            Edit
                                        </a>

                                        <form action="ckpost.php?view=1"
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
                                কোনো Post নেই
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