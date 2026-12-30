<?php
include("connect.php");

$where = [];
include("connect.php");

/* ========= ARCHIVE / RESTORE ========= */
if (isset($_GET['archive_id']) && isset($_GET['do'])) {

    $id = intval($_GET['archive_id']);
    $action = $_GET['do'];

    if ($action == "archive") {
        mysqli_query($conn, "UPDATE students SET status='Archive' WHERE studentid='$id'");
    } elseif ($action == "active") {
        mysqli_query($conn, "UPDATE students SET status='Active' WHERE studentid='$id'");
    }

    // ðŸ”¥ FIXED REDIRECT
    echo "<script>
    window.location.href='index.php?action=student_view&status=Active';
    </script>";
    exit;

}

/* ========= DELETE ========= */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    // আগে ছবির নাম বের করি
    $q = mysqli_query($conn, "SELECT photo FROM students WHERE studentid='$id'");
    $student = mysqli_fetch_assoc($q);

    // রেকর্ড ডিলিট
    mysqli_query($conn, "DELETE FROM students WHERE studentid='$id'");

    // ছবি থাকলে ডিলিট
    if (!empty($student['photo'])) {
        @unlink($file_uploaded_area . $student['photo']);
    }

    echo "<script>
    alert('Student Deleted Successfully');
    window.location.href='index.php?action=student_view';
    </script>";
    exit;
}
/* ================= QUERY BUILDER ================= */

$where = [];
$params = [];
$types  = "";



/* ================= STATUS FILTER (Archive/Active list) ================= */
if (!empty($_GET['status'])) {
    $where[] = "status = ?";
    $params[] = $_GET['status'];
    $types .= "s";
}

/* ================= SEARCH ================= */
if (!empty($_GET['search_text'])) {
    $where[] = "(name LIKE ? OR mobile LIKE ?)";
    $search = "%" . $_GET['search_text'] . "%";
    $params[] = $search;
    $params[] = $search;
    $types .= "ss";
}

/* Class */
if (!empty($_GET['class'])) {
    $where[] = "class = ?";
    $params[] = $_GET['class'];
    $types .= "s";
}

/* Year */
if (!empty($_GET['year'])) {
    $where[] = "year = ?";
    $params[] = $_GET['year'];
    $types .= "s";
}

/* Group */
if (!empty($_GET['divition'])) {
    $where[] = "divition = ?";
    $params[] = $_GET['divition'];
    $types .= "s";
}

/* Class Roll */
if (!empty($_GET['classroll'])) {
    $where[] = "classroll = ?";
    $params[] = $_GET['classroll'];
    $types .= "s";
}

/* Academic Year */
if (!empty($_GET['ac_year'])) {
    $where[] = "ac_year = ?";
    $params[] = $_GET['ac_year'];
    $types .= "s";
}

/* ================= FINAL QUERY ================= */

$sql = "SELECT * FROM students";

if (!empty($where)) {
    $sql .= " WHERE " . implode(" AND ", $where);
}

$sql .= " ORDER BY studentid DESC";

$stmt = $conn->prepare($sql);

if ($stmt === false) {
    die("Prepare failed: " . $conn->error);
}

/* bind */
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!-- ================= UI START ================= -->
<h3 align='center' class='maintitle'>Student View</h3>

<form method="GET" action="">
<input type="hidden" name="action" value="student_view">

<div class="row">

<div class="col-md-2 mb-2">
<input type="text" name="search_text" class="form-control form-control-sm"
placeholder="Name / Mobile"
value="<?= $_GET['search_text'] ?? '' ?>">
</div>

<div class="col-md-2 mb-2">
<select name="class" class="form-control form-control-sm">
<option value="">Class</option>
<option value="Four">Four</option>
<option value="Five">Five</option>
<option value="Six">Six</option>
<option value="Seven">Seven</option>
<option value="Eight">Eight</option>
<option value="Nine">Nine</option>
<option value="Ten">Ten</option>
<option value="Alim">Alim</option>
</select>
</div>

<div class="col-md-2 mb-2">
<input type="text" name="classroll" class="form-control form-control-sm"
placeholder="Class Roll"
value="<?= $_GET['classroll'] ?? '' ?>">
</div>

<div class="col-md-2 mb-2">
<input type="text" name="year" class="form-control form-control-sm"
placeholder="Year"
value="<?= $_GET['year'] ?? '' ?>">
</div>

<div class="col-md-2 mb-2">
<select name="divition" class="form-control form-control-sm">
<option value="">Group</option>
<option value="Science">Science</option>
<option value="General">General</option>
</select>
</div>

<div class="col-md-2 mb-2">
<select name="ac_year" class="form-control form-control-sm">
<option value="">Academic Year</option>
<option value="1st Year">1st Year</option>
<option value="2nd Year">2nd Year</option>
</select>
</div>

</div>

<div class="text-center mt-2">
<button class="btn btn-primary btn-sm">Filter</button>
<a href="index.php?action=student_view" class="btn btn-secondary btn-sm">Reset</a> <br>
<a href="index.php?action=student_view&status=Active" class="btn btn-success btn-sm">Active List</a>

<a href="index.php?action=student_view&status=Archive" class="btn btn-danger btn-sm">Archive List</a>
</div>

</form>

<hr>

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
<th>Actions</th>
</tr>
</thead>
<tbody>

<?php
while ($row = mysqli_fetch_array($result)) {

	$studentid = $row["studentid"];
	$photo = $row['photo'];
	$name = $row['name'];
	$class = $row['class'];
	$year = $row['year'];
	$section = $row['section'];
	$divition = $row['divition'];
	$ac_year = $row['ac_year'];
	$classroll = $row['classroll'];
	$registrationno = $row['registrationno'];
	$mobile = $row['mobile'];
	$status = $row['status'];


	echo "<tr>";

	echo "<td>$studentid</td>";

	// PHOTO
	if ($photo == "") {
		echo "<td><img height='80' width='80' src='uploads/demo.png'></td>";
	} else {
		$photo_exist = $file_view_area . $photo;
		echo "<td><img height='80' width='80' src='{$photo_exist}'></td>";
	}

	echo "
	<td>$name</td>
	<td>$class</td>
	<td>$ac_year</td>
	<td>$year</td>
	<td>$divition</td>
	<td>$section</td>
	<td>$classroll</td>
	<td>$registrationno</td>
	<td><a href='tel:$mobile'>$mobile</a></td>
	<td>$status</td>
	";

	// ACTION
	echo "<td>
	<div class='btn-group dropright'>
	<button class='btn btn-secondary btn-sm dropdown-toggle' data-toggle='dropdown'>Action</button>
	<div class='dropdown-menu'>";

	echo "<a class='dropdown-item' href='index.php?action=student_view_single&id=$studentid'>View</a>";

	if ($ac_type == "editor" || $ac_type == "admin" || ($ac_type == "data entry" && $uid == $row['uid'])) {
		echo "<a class='dropdown-item' href='index.php?action=student_edit&id=$studentid'>Edit</a>";
	}

	if ($ac_type == "admin") {
		echo "<a class='dropdown-item' href='index.php?action=student_view&delete=$studentid' onclick=\"return confirm('Delete $name ?')\">Delete</a>";
		echo "<a class='dropdown-item' href='?action=user_edit&student_id=$studentid' target='_blank'>Login Access</a>";
	}
// ðŸ”¥ ARCHIVE BUTTON
if ($row['status'] == "Active") {
    echo "<a class='dropdown-item text-warning'
    href='?action=student_view&archive_id=$studentid&do=archive'
    onclick=\"return confirm('Archive $name ?')\">Archive</a>";
} else {
    echo "<a class='dropdown-item text-success'
    href='?action=student_view&archive_id=$studentid&do=active'
    onclick=\"return confirm('Restore $name ?')\">Restore</a>";
}
	echo "</div></div></td>";

	echo "</tr>";
}
?>

</tbody>
</table>
<!-- CSS -->
<!-- jQuery -->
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

        dom: 'lBfrtip',   // ðŸ”¥ FIX: Show entries + buttons

        buttons: [
            { extend: 'colvis', text: 'Columns' },
            { extend: 'excelHtml5', text: 'Excel' },
            { extend: 'pdfHtml5', text: 'PDF' },
            {
                extend: 'print',
                text: 'Print',
                exportOptions: {
                    columns: ':visible'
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
