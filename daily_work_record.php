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

// ---------- IMAGE UPLOAD HELPER ----------
// রিটার্ন: array(new_path_or_empty, error_message_or_empty)
function upload_image($field, $target_dir)
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return array("", "");
    }

    if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
        return array("", "File upload error (" . $field . ")");
    }

    $extension = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    $allowed   = array('jpg', 'jpeg', 'png', 'gif', 'webp', 'ico');

    if ($_FILES[$field]['size'] > 3 * 1024 * 1024) {
        return array("", "Sorry, your file is too large (" . $field . ")");
    }

    if (!in_array($extension, $allowed)) {
        return array("", "Only JPG, JPEG, PNG, GIF, WEBP & ICO files are allowed (" . $field . ")");
    }

    if (getimagesize($_FILES[$field]['tmp_name']) === false) {
        return array("", "Invalid image file (" . $field . ")");
    }

    if (!is_dir($target_dir) || !is_writable($target_dir)) {
        return array("", "Upload directory is not available or writable");
    }

    $target_file = $target_dir . uniqid(true) . '.' . $extension;

    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $target_file)) {
        return array("", "File upload failed (" . $field . ")");
    }

    return array($target_file, "");
}

// ---------- DEFAULT DATA ----------
$done = "";

$edit = array(
    "id" => "",
    "logo" => "",
    "favicon" => "",
    "name" => "",
    "name_bn" => "",
    "weburl" => "",
    "email" => "",
    "address" => "",
    "fbpage" => "",
    "title" => "",
    "description" => "",
    "keyword" => "",
    "phone" => "",
    "map_address" => "",
    "front_video" => ""
);

// ---------- SUCCESS MESSAGE ----------
$flash = array(
    "updated" => "Basic data updated successfully"
);

if (isset($_GET['msg']) && isset($flash[$_GET['msg']])) {
    $done = "<h4 class='done'>" . $flash[$_GET['msg']] . "</h4>";
}

// ---------- MODE ----------
// ডিফল্টভাবে View mode; Edit এ ক্লিক করলে বা Update error হলে Edit mode
$edit_mode = false;

// ---------- UPDATE (শুধু আগে থেকে থাকা data) ----------
if (isset($_POST['submit'])) {

    $id          = (int)$_POST['id'];
    $name        = trim($_POST['name']);
    $name_bn     = trim($_POST['name_bn']);
    $weburl      = trim($_POST['weburl']);
    $email       = trim($_POST['email']);
    $address     = trim($_POST['address']);
    $fbpage      = trim($_POST['fbpage']);
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $keyword     = trim($_POST['keyword']);
    $phone       = trim($_POST['phone']);
    $map_address = trim($_POST['map_address']);
    $front_video = trim($_POST['front_video']);

    $target_dir = "uploads/";
    $logo = "";
    $favicon = "";
    $old_logo = "";
    $old_favicon = "";
    $new_logo = "";
    $new_favicon = "";
    $upload_error = "";

    // ---------- GET OLD DATA ----------
    $old_res = mysqli_query(
        $conn,
        "SELECT `logo`, `favicon` FROM `basicdata` WHERE `id` = $id"
    );

    if ($id > 0 && $old_res && mysqli_num_rows($old_res) > 0) {

        $old_data = mysqli_fetch_assoc($old_res);

        $old_logo    = (string)$old_data['logo'];
        $old_favicon = (string)$old_data['favicon'];

        $logo    = $old_logo;
        $favicon = $old_favicon;

        // ---------- FILE UPLOAD ----------
        list($new_logo, $upload_error) = upload_image('logo', $target_dir);

        if ($upload_error === "") {
            list($new_favicon, $upload_error) = upload_image('favicon', $target_dir);
        }

        if ($upload_error !== "") {

            // একটা upload হয়ে আরেকটা fail করলে, সফল ফাইলটা মুছে ফেলি
            if ($new_logo !== "") {
                remove_file($new_logo);
            }

            $done = "<h4 class='done'>" . htmlspecialchars($upload_error) . "</h4>";

        } else {

            if ($new_logo !== "") {
                $logo = $new_logo;
            }

            if ($new_favicon !== "") {
                $favicon = $new_favicon;
            }

            // ---------- SAVE DATA ----------
            $stmt = mysqli_prepare(
                $conn,
                "UPDATE `basicdata`
                SET `logo`=?,
                    `favicon`=?,
                    `name`=?,
                    `name_bn`=?,
                    `weburl`=?,
                    `email`=?,
                    `address`=?,
                    `fbpage`=?,
                    `title`=?,
                    `description`=?,
                    `keyword`=?,
                    `phone`=?,
                    `map_address`=?,
                    `front_video`=?
                WHERE `id`=?"
            );

            if ($stmt) {

                mysqli_stmt_bind_param(
                    $stmt,
                    "ssssssssssssssi",
                    $logo,
                    $favicon,
                    $name,
                    $name_bn,
                    $weburl,
                    $email,
                    $address,
                    $fbpage,
                    $title,
                    $description,
                    $keyword,
                    $phone,
                    $map_address,
                    $front_video,
                    $id
                );
            }

            if ($stmt && mysqli_stmt_execute($stmt)) {

                mysqli_stmt_close($stmt);

                // নতুন ফাইল দিয়ে Update হলে পুরোনো ফাইল মুছে ফেলবে
                if ($new_logo !== "" && $old_logo !== "") {
                    remove_file($old_logo);
                }

                if ($new_favicon !== "" && $old_favicon !== "") {
                    remove_file($old_favicon);
                }

                go_to("basicdata.php?msg=updated");

            } else {

                $err = $stmt ? mysqli_stmt_error($stmt) : mysqli_error($conn);

                $done = "<h4 class='done'>Error : " . htmlspecialchars($err) . "</h4>";

                if ($stmt) {
                    mysqli_stmt_close($stmt);
                }

                // Database error হলে নতুন Upload করা File সরিয়ে ফেলবে
                if ($new_logo !== "") {
                    remove_file($new_logo);
                    $logo = $old_logo;
                }

                if ($new_favicon !== "") {
                    remove_file($new_favicon);
                    $favicon = $old_favicon;
                }
            }
        }

    } else {

        $done = "<h4 class='done'>Data not found</h4>";
    }

    // ---------- RESTORE FORM DATA ----------
    if ($done !== "" && $id > 0 && $old_res && mysqli_num_rows($old_res) > 0) {

        $edit_mode = true;

        $edit = array(
            "id" => $id,
            "logo" => $logo,
            "favicon" => $favicon,
            "name" => $name,
            "name_bn" => $name_bn,
            "weburl" => $weburl,
            "email" => $email,
            "address" => $address,
            "fbpage" => $fbpage,
            "title" => $title,
            "description" => $description,
            "keyword" => $keyword,
            "phone" => $phone,
            "map_address" => $map_address,
            "front_video" => $front_video
        );
    }
}

// ---------- EDIT PAGE DATA ----------
if (isset($_GET['edit']) && !isset($_POST['submit'])) {

    $eid = (int)$_GET['edit'];

    $eres = mysqli_query(
        $conn,
        "SELECT `id`, `logo`, `favicon`, `name`, `name_bn`, `weburl`,
                `email`, `address`, `fbpage`, `title`, `description`,
                `keyword`, `phone`, `map_address`, `front_video`
         FROM `basicdata`
         WHERE `id` = $eid"
    );

    if ($eres && mysqli_num_rows($eres) > 0) {

        $edit = mysqli_fetch_assoc($eres);

        $edit_mode = true;
    }
}

$view_mode = !$edit_mode;

// ---------- READ ----------
$listres = false;

if ($view_mode) {

    $sql = "SELECT `id`, `logo`, `favicon`, `name`, `name_bn`, `weburl`,
                   `email`, `address`, `fbpage`, `title`, `description`,
                   `keyword`, `phone`, `map_address`, `front_video`
            FROM `basicdata`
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

    .table-scroll {
        width: 100%;
        overflow-x: auto;
    }

    .notice-table {
        width: 100%;
        min-width: 1500px;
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

    .notice-table th:first-child,
    .notice-table td:first-child {
        width: 45px;
    }

    .notice-table th:last-child,
    .notice-table td:last-child {
        width: 100px;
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
        object-fit: contain;
        border-radius: 4px;
    }

    .frm textarea {
        width: 100%;
        min-height: 80px;
    }

    @media (max-width: 600px) {

        .notice-table th,
        .notice-table td {
            padding: 5px;
            font-size: 12px;
        }

        .action-btn {
            padding: 5px 8px;
            font-size: 12px;
        }
    }

</style>

<section class="sec">

    <h2 style="width:348px; margin-left:36%;">
        <?php echo $view_mode ? 'Basic Data' : 'Edit Basic Data'; ?>
    </h2>

    <?php echo $done; ?>

    <?php if (!$view_mode) { ?>

        <!-- UPDATE FORM -->

        <div class="row">

            <div class="PI">

                <form action="basicdata.php"
                    method="POST"
                    enctype="multipart/form-data">

                    <input type="hidden" name="id"
                        value="<?php echo (int)$edit['id']; ?>">

                    <div class="frm">

                        <label>Logo :</label>

                        <input type="file" name="logo"
                            accept=".jpg,.jpeg,.png,.gif,.webp"><br>

                        <?php if (!empty($edit['logo'])) { ?>

                            <p>
                                Current Logo:
                                <a href="<?php echo htmlspecialchars($edit['logo']); ?>"
                                    target="_blank">View Image</a>
                            </p>

                            <img src="<?php echo htmlspecialchars($edit['logo']); ?>"
                                alt="logo"
                                style="width:100px; height:80px; object-fit:contain;"><br>

                        <?php } ?>

                        <label>Favicon :</label>

                        <input type="file" name="favicon"
                            accept=".jpg,.jpeg,.png,.gif,.webp,.ico"><br>

                        <?php if (!empty($edit['favicon'])) { ?>

                            <p>
                                Current Favicon:
                                <a href="<?php echo htmlspecialchars($edit['favicon']); ?>"
                                    target="_blank">View Image</a>
                            </p>

                            <img src="<?php echo htmlspecialchars($edit['favicon']); ?>"
                                alt="favicon"
                                style="width:50px; height:50px; object-fit:contain;"><br>

                        <?php } ?>

                        <label>Name :</label>

                        <input type="text" name="name"
                            value="<?php echo htmlspecialchars($edit['name']); ?>"><br>

                        <label>Name (Bangla) :</label>

                        <input type="text" name="name_bn"
                            value="<?php echo htmlspecialchars($edit['name_bn']); ?>"><br>

                        <label>Web URL :</label>

                        <input type="text" name="weburl"
                            value="<?php echo htmlspecialchars($edit['weburl']); ?>"><br>

                        <label>Email :</label>

                        <input type="text" name="email"
                            value="<?php echo htmlspecialchars($edit['email']); ?>"><br>

                        <label>Address :</label>

                        <input type="text" name="address"
                            value="<?php echo htmlspecialchars($edit['address']); ?>"><br>

                        <label>Facebook Page :</label>

                        <input type="text" name="fbpage"
                            value="<?php echo htmlspecialchars($edit['fbpage']); ?>"><br>

                        <label>Title :</label>

                        <input type="text" name="title"
                            value="<?php echo htmlspecialchars($edit['title']); ?>"><br>

                        <label>Description :</label>

                        <textarea name="description"><?php echo htmlspecialchars($edit['description']); ?></textarea><br>

                        <label>Keyword :</label>

                        <input type="text" name="keyword"
                            value="<?php echo htmlspecialchars($edit['keyword']); ?>"><br>

                        <label>Phone :</label>

                        <input type="text" name="phone"
                            value="<?php echo htmlspecialchars($edit['phone']); ?>"><br>

                        <label>Map Address :</label>

                        <input type="text" name="map_address"
                            value="<?php echo htmlspecialchars($edit['map_address']); ?>"><br>

                        <label>Front Video :</label>

                        <input type="text" name="front_video"
                            value="<?php echo htmlspecialchars($edit['front_video']); ?>"><br>

                    </div>

                    <input type="submit" name="submit" value="Update">

                    <a href="basicdata.php" class="action-btn">
                        Cancel
                    </a>

                </form>

            </div>

        </div>

    <?php } else { ?>

        <!-- BASIC DATA LIST -->

        <div class="row notice-list">

            <div class="table-scroll">

            <table border="1" cellpadding="6" cellspacing="0"
                class="notice-table">

                <thead>

                    <tr>
                        <th>#</th>
                        <th>Logo</th>
                        <th>Favicon</th>
                        <th>Name</th>
                        <th>Name (BN)</th>
                        <th>Web URL</th>
                        <th>Email</th>
                        <th>Address</th>
                        <th>FB Page</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Keyword</th>
                        <th>Phone</th>
                        <th>Map Address</th>
                        <th>Front Video</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php

                    $sl = 0;

                    if ($listres && mysqli_num_rows($listres) > 0) {

                        while ($r = mysqli_fetch_assoc($listres)) {

                            $sl++;

                            $text_cols = array(
                                'name', 'name_bn', 'weburl', 'email', 'address',
                                'fbpage', 'title', 'description', 'keyword',
                                'phone', 'map_address', 'front_video'
                            );

                    ?>

                            <tr>

                                <td><?php echo $sl; ?></td>

                                <td>
                                    <?php if (!empty($r['logo'])) { ?>
                                        <a href="<?php echo htmlspecialchars($r['logo']); ?>" target="_blank">
                                            <img src="<?php echo htmlspecialchars($r['logo']); ?>"
                                                alt="logo" class="thumbnail-img">
                                        </a>
                                    <?php } else { ?>
                                        No Image
                                    <?php } ?>
                                </td>

                                <td>
                                    <?php if (!empty($r['favicon'])) { ?>
                                        <a href="<?php echo htmlspecialchars($r['favicon']); ?>" target="_blank">
                                            <img src="<?php echo htmlspecialchars($r['favicon']); ?>"
                                                alt="favicon" class="thumbnail-img">
                                        </a>
                                    <?php } else { ?>
                                        No Image
                                    <?php } ?>
                                </td>

                                <?php foreach ($text_cols as $col) { ?>

                                    <td>
                                        <div class="text-clamp"
                                            title="<?php echo htmlspecialchars((string)$r[$col]); ?>">
                                            <?php echo htmlspecialchars((string)$r[$col]); ?>
                                        </div>
                                    </td>

                                <?php } ?>

                                <td>
                                    <div class="action-group">
                                        <a href="basicdata.php?edit=<?php echo (int)$r['id']; ?>"
                                            class="action-btn">
                                            Edit
                                        </a>
                                    </div>
                                </td>

                            </tr>

                        <?php

                        }

                    } else {

                        ?>

                        <tr>
                            <td colspan="16">
                                কোনো Data নেই
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

            </div>

        </div>

    <?php } ?>

</section>

<?php
include 'footer.php';
ob_end_flush();
?>