<?php
// আউটপুট বাফারিং চালু: header.php এর আগে, যাতে নিচে header("Location") কাজ করে
ob_start();
include 'header.php';
// header.php থেকে আসছে: $conn, $today, $userid, $ip

// রিডাইরেক্ট ফাংশন (Post/Redirect/Get): রিফ্রেশ দিলে আর ডাটা ডুপ্লিকেট হবে না
function go_to($url)
{
	if (!headers_sent()) {
		header("Location: " . $url);
		exit;
	}
	echo "<script>window.location.href=" . json_encode($url) . ";</script>";
	exit;
}

$done = "";

$edit = array(
	"id" => "",
	"bba_id" => "",
	"serial_no" => "",
	"session" => "",
	"place" => ""
);

// ---------- সফল মেসেজ (রিডাইরেক্টের পর URL থেকে) ----------
$flash = array(
	"created" => "New record created successfully",
	"updated" => "Record updated successfully",
	"deleted" => "Record deleted successfully"
);
if (isset($_GET['msg']) && isset($flash[$_GET['msg']])) {
	$done = "<h4 class='done'>" . $flash[$_GET['msg']] . "</h4>";
}

// ---------- VIEW MODE ----------
$view_mode = isset($_GET['view']) && $_GET['view'] == '1';

// ---------- SEARCH ----------
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// ---------- DELETE ----------
if (isset($_POST['delete'])) {

	$id = (int)$_POST['id'];

	$stmt = mysqli_prepare($conn, "DELETE FROM `best_okalatnama_buyers` WHERE `id` = ?");
	mysqli_stmt_bind_param($stmt, "i", $id);

	if (mysqli_stmt_execute($stmt)) {
		mysqli_stmt_close($stmt);
		// সফল হলে রিডাইরেক্ট: তালিকা ও সার্চ আগের মতোই থাকবে
		go_to("best_okalatnama_buyers.php?view=1&search=" . urlencode($search) . "&msg=deleted");
	} else {
		$done = "<h4 class='done'>Error : " . htmlspecialchars(mysqli_error($conn)) . "</h4>";
	}

	mysqli_stmt_close($stmt);
}

// ---------- CREATE / UPDATE ----------
if (isset($_POST['submit'])) {

	$id        = (int)$_POST['id'];
	$bba_id    = trim($_POST['bba_id']);
	$serial_no = (int)$_POST['serial_no'];
	$session   = trim($_POST['session']);
	$place     = trim($_POST['place']);

	if ($bba_id === "" || $session === "" || $place === "") {

		$done = "<h4 class='done'>BBA ID, Session ও Place অবশ্যই দিতে হবে</h4>";

		$edit = array(
			"id" => $id ? $id : "",
			"bba_id" => $bba_id,
			"serial_no" => $serial_no,
			"session" => $session,
			"place" => $place
		);
	} else {

		if ($id > 0) {

			// UPDATE
			$stmt = mysqli_prepare(
				$conn,
				"UPDATE `best_okalatnama_buyers`
                SET `bba_id`=?, `serial_no`=?, `session`=?, `place`=?,
                `updated_at`=?, `updated_by`=?, `updated_ip`=?
                WHERE `id`=?"
			);

			mysqli_stmt_bind_param(
				$stmt,
				"sisssssi",
				$bba_id,
				$serial_no,
				$session,
				$place,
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
				"INSERT INTO `best_okalatnama_buyers`
                (`bba_id`, `serial_no`, `session`, `place`,
                `created_at`, `created_by`, `created_ip`)
                VALUES (?,?,?,?,?,?,?)"
			);

			mysqli_stmt_bind_param(
				$stmt,
				"sisssss",
				$bba_id,
				$serial_no,
				$session,
				$place,
				$today,
				$userid,
				$ip
			);

			$okmsg = "created";
		}

		if (mysqli_stmt_execute($stmt)) {

			mysqli_stmt_close($stmt);
			// সফল হলে রিডাইরেক্ট: নতুন খালি ফর্ম, রিফ্রেশ দিলে আর সাবমিট হবে না
			go_to("best_okalatnama_buyers.php?msg=" . $okmsg);
		} else {

			$done = "<h4 class='done'>Error : " . htmlspecialchars(mysqli_error($conn)) . "</h4>";

			$edit = array(
				"id" => $id ? $id : "",
				"bba_id" => $bba_id,
				"serial_no" => $serial_no,
				"session" => $session,
				"place" => $place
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
		"SELECT `id`, `bba_id`, `serial_no`, `session`, `place`
        FROM `best_okalatnama_buyers` WHERE `id` = $eid"
	);

	if ($eres && mysqli_num_rows($eres) > 0) {
		$edit = mysqli_fetch_assoc($eres);
	}

	$view_mode = false;
}

// ---------- READ ----------
$listres = false;
if ($view_mode) {

	$sql = "SELECT * FROM `best_okalatnama_buyers`";

	if ($search !== "") {

		$s = mysqli_real_escape_string($conn, $search);

		$sql .= " WHERE `session` LIKE '%" . $s . "%'" .
			" OR `bba_id` LIKE '%" . $s . "%'" .
			" OR `place` LIKE '%" . $s . "%'";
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
		<?php echo $view_mode ? 'Best Okalatnama Buyers' : 'Best Okalatnama Buyers'; ?>
	</h2>

	<?php echo $done; ?>


	<?php if (!$view_mode) { ?>

		<!-- CREATE / UPDATE FORM -->

		<div class="row">

			<div class="PI">

				<form action="best_okalatnama_buyers.php" method="POST">

					<input type="hidden" name="id"
						value="<?php echo htmlspecialchars($edit['id']); ?>">

					<div class="frm">

						<label>BBA ID :</label>

						<input type="text" name="bba_id"
							value="<?php echo htmlspecialchars($edit['bba_id']); ?>"
							required><br>


						<label>Serial No :</label>

						<input type="number" name="serial_no" min="0"
							value="<?php echo htmlspecialchars($edit['serial_no']); ?>"><br>


						<label>Session :</label>

						<input type="text" name="session"
							placeholder="যেমন: 2025-2026"
							value="<?php echo htmlspecialchars($edit['session']); ?>"
							required><br>


						<label>Place :</label>

						<input type="text" name="place"
							value="<?php echo htmlspecialchars($edit['place']); ?>"
							required><br>

					</div>


					<input type="submit" name="submit"
						value="<?php echo $edit['id'] ? 'Update' : 'Submit'; ?>">

					<?php if ($edit['id']) { ?>

						<a href="best_okalatnama_buyers.php" class="action-btn">
							Cancel
						</a>

					<?php } ?>

					<a href="best_okalatnama_buyers.php?view=1"
						target="_blank"
						class="action-btn">
						View
					</a>

				</form>

			</div>

		</div>


	<?php } else { ?>


		<!-- SEARCH SECTION -->

		<div class="row" style="display:flex; justify-content:center; width:100%;">

			<form action="best_okalatnama_buyers.php" method="GET" class="search-box"
				style="display:flex; justify-content:center; align-items:center; gap:8px; flex-wrap:wrap; margin:0 auto;">

				<input type="hidden" name="view" value="1">

				<input type="text"
					name="search"
					placeholder="Search by Session, BBA ID or Place"
					style="width:250px; max-width:100%; margin:0;"
					value="<?php echo htmlspecialchars($search); ?>">

				<input type="submit" value="Search" style="margin:0; width: 100px;">

			</form>

		</div>


		<!-- LIST -->

		<div class="row" style="margin-top:25px; overflow-x:auto;">

			<table border="1" cellpadding="6" cellspacing="0"
				style="width:100%; border-collapse:collapse; text-align:center;">

				<thead>

					<tr>
						<th>#</th>
						<th>BBA ID</th>
						<th>Serial No</th>
						<th>Session</th>
						<th>Place</th>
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
									<?php echo htmlspecialchars($r['serial_no']); ?>
								</td>

								<td>
									<?php echo htmlspecialchars($r['session']); ?>
								</td>

								<td>
									<?php echo htmlspecialchars($r['place']); ?>
								</td>

								<td>

									<div class="action-group">

										<a href="best_okalatnama_buyers.php?edit=<?php echo (int)$r['id']; ?>"
											class="action-btn">
											Edit
										</a>

										<form action="best_okalatnama_buyers.php?view=1&search=<?php echo urlencode($search); ?>"
											method="POST"
											onsubmit="return confirm('সত্যিই ডিলিট করতে চান?');">

											<input type="hidden" name="id"
												value="<?php echo (int)$r['id']; ?>">

											<input type="submit" name="delete"
												value="Delete"
												class="action-btn"
												style="background:#dc3545; color:#fff; width: 100px">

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
ob_end_flush();
?>
