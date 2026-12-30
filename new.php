<?php
// include('header.php');
if (!isset($uid)) {
	header('location: error_500.php');
	exit;
}

$type     = isset($_GET['type']) ? $_GET['type'] : '';
$class    = isset($_GET['class']) ? $_GET['class'] : '';
$divition = isset($_GET['divition']) ? $_GET['divition'] : '';
$year     = isset($_GET['year']) ? $_GET['year'] : '';
$section  = isset($_GET['section']) ? $_GET['section'] : '';

if (!function_exists('e')) {
	function e($v)
	{
		return htmlspecialchars((string) $v, ENT_QUOTES);
	}
}
?>
<style>
	.att-wrap { max-width: 800px; margin: 0 auto; padding: 0 10px; }
	.att-info { margin-bottom: 15px; }
	.att-info > div { margin-bottom: 8px; font-size: 16px; }
	.att-table td, .att-table th { vertical-align: middle !important; }
	.att-table td.att-name { white-space: normal; word-break: break-word; }
	.att-check { width: 24px; height: 24px; cursor: pointer; }
	.att-check-label { display: block; margin: 0; padding: 6px; text-align: center; cursor: pointer; }
	.att-btn { width: 100%; margin-bottom: 20px; }
	@media (min-width: 576px) { .att-btn { width: auto; min-width: 200px; } }
</style>

<div class="att-wrap">
	<h3 class="text-center">Regular Attendance</h3>

<?php if ($type == "Student") { ?>

	<div class="row att-info">
		<div class="col-xs-6 col-6 col-sm-4"><strong>Class:</strong> <?php echo e($class); ?></div>
		<div class="col-xs-6 col-6 col-sm-4"><strong>Group:</strong> <?php echo e($divition); ?></div>
		<div class="col-xs-6 col-6 col-sm-4"><strong>Section:</strong> <?php echo e($section); ?></div>
		<div class="col-xs-6 col-6 col-sm-4"><strong>Session/Year:</strong> <?php echo e($year); ?></div>
		<div class="col-xs-6 col-6 col-sm-4"><strong>Date:</strong> <?php echo e($date); ?></div>
	</div>

	<?php
	$sql = mysqli_query($conn, "SELECT * FROM attendance_detail where datetime='$date' AND class='$class' AND section='$section' AND year='$year'");
	$qcount = mysqli_num_rows($sql);
	if ($qcount >= 1) {
		echo "<div class='alert alert-danger text-center'>Already Inserted</div>";
	} else {
		$query = "select * from students where class = '$class' and year= '$year' and divition='$divition' and section='$section' and online_power='on'";
		$data = mysqli_query($conn, $query);
		$count = mysqli_num_rows($data);

		if (isset($_POST['stdsub'])) {
			$studentid = $_POST['studentid'];
			$classroll = $_POST['classroll'];
			$name = $_POST['name'];
			$present = isset($_POST['present']) ? $_POST['present'] : array();
			$itemcount = count($studentid);
			$sql = mysqli_query($conn, "SELECT * FROM attendance_detail where datetime='$date' AND class='$class' AND section='$section' AND divition='$divition'");
			if (mysqli_num_rows($sql) >= 1) {
				echo "<div class='alert alert-danger text-center'>Already Inserted</div>";
			} else {
				$p = 0; //for total present count
				for ($i = 0; $i < $itemcount; $i++) {
					if (isset($present[$i]) && $present[$i] == "P") {
						$p++;
						$sname = mysqli_real_escape_string($conn, $name[$i]);
						$query1 = "INSERT INTO attendance_detail (uid, datetime, ip, studentid, name, class, year, divition, section, classroll, present) VALUES('$uid', '$date', '$ip', '" . $studentid[$i] . "', '" . $sname . "', '$class', '$year', '$divition', '$section', '" . $classroll[$i] . "','P')";
						mysqli_query($conn, $query1);
					}
				}

				$absent = $count - $p;
				$array = array(
					"uid" => "$uid",
					"datetime" => "$date",
					"type" => "Student",
					"class" => "$class",
					"section" => "$section",
					"division" => "$divition",
					"year" => "$year",
					"total" => "$count",
					"present" => "$p",
					"absent" => "$absent",
				);
				insert_data($conn, $array, "attendance");
				if ($success) {
					echo "<script>window.location.href = 'index.php?action=atend-preview&datetime=$date&&type=$type&&class=$class&&section=$section&&division=$divition';</script>";
				}
			}
		}
		?>
		<form method="post" action="">
			<div class="table-responsive">
				<table class="table table-bordered table-striped att-table">
					<thead>
						<tr>
							<th>Roll</th>
							<th>Name</th>
							<th class="text-center">Present</th>
						</tr>
					</thead>
					<tbody>
					<?php
					$i = 0;
					while ($result = mysqli_fetch_array($data)) {
					?>
						<tr>
							<td>
								<?php echo e($result['classroll']); ?>
								<input type="hidden" name="studentid[<?php echo $i; ?>]" value="<?php echo e($result['studentid']); ?>">
								<input type="hidden" name="classroll[<?php echo $i; ?>]" value="<?php echo e($result['classroll']); ?>">
								<input type="hidden" name="name[<?php echo $i; ?>]" value="<?php echo e($result['name']); ?>">
							</td>
							<td class="att-name"><?php echo e($result['name']); ?></td>
							<td>
								<label class="att-check-label">
									<input type="checkbox" class="att-check" name="present[<?php echo $i; ?>]" value="P">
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
			<div class="text-center">
				<button type="submit" name="stdsub" class="btn btn-primary btn-lg att-btn">Submit</button>
			</div>
		</form>
	<?php } ?>
<?php } ?>

<?php
if ($type == "Teacher" || $type == "Staff") {
	// Teacher ও Staff-এর কোড একই, শুধু টেবিল, ID কলাম আর বাটনের নাম আলাদা
	$isTeacher = ($type == "Teacher");
	$table  = $isTeacher ? "teachers" : "staffs";
	$idcol  = $isTeacher ? "teacherid" : "staffid";
	$button = $isTeacher ? "teacsub" : "submit";

	$query = "select * from $table where online_power='on'";
	$data = mysqli_query($conn, $query);
	$count = mysqli_num_rows($data);

	if (isset($_POST[$button])) {
		$sid = $_POST[$idcol];
		$present = isset($_POST['present']) ? $_POST['present'] : array();
		$itemcount = count($sid);
		$sql = mysqli_query($conn, "SELECT * FROM attendance where datetime='$date' AND type='$type' AND class='' AND section='' AND division='$divition'");
		if (mysqli_num_rows($sql) >= 1) {
			echo "<div class='alert alert-danger text-center'>Already Inserted</div>";
		} else {
			$p = 0; //for total present count
			for ($i = 0; $i < $itemcount; $i++) {
				if (isset($present[$i]) && $present[$i] == "P") {
					$p++;
					$query1 = "INSERT INTO st_attendance (uid, datetime, ip, type, sid, present) VALUES('$uid', '$date', '$ip', '$type', '" . $sid[$i] . "', 'P')";
					mysqli_query($conn, $query1);
				}
			}
			$absent = $count - $p;
			$array = array(
				"uid" => "$uid",
				"datetime" => "$date",
				"type" => "$type",
				"class" => "",
				"ip" => "$ip",
				"section" => "",
				"division" => "$divition",
				"total" => "$count",
				"present" => "$p",
				"absent" => "$absent",
			);
			insert_data($conn, $array, "attendance");
			if ($success) {
				echo "<script>window.location.href = 'index.php?action=atend-preview&datetime=$date&&type=$type&&class=&&section=&&division=$divition';</script>";
			}
		}
	}
	?>
	<div class="row att-info">
		<div class="col-xs-6 col-6"><strong>Type:</strong> <?php echo e($type); ?></div>
		<div class="col-xs-6 col-6"><strong>Date:</strong> <?php echo e($date); ?></div>
	</div>

	<form method="post" action="">
		<div class="table-responsive">
			<table class="table table-bordered table-striped att-table">
				<thead>
					<tr>
						<th><?php echo $isTeacher ? "Teacher ID" : "Staff ID"; ?></th>
						<th>Name</th>
						<th class="text-center">Present</th>
					</tr>
				</thead>
				<tbody>
				<?php
				$i = 0;
				while ($result = mysqli_fetch_array($data)) {
				?>
					<tr>
						<td>
							<?php echo e($result[$idcol]); ?>
							<input type="hidden" name="<?php echo $idcol; ?>[<?php echo $i; ?>]" value="<?php echo e($result[$idcol]); ?>">
						</td>
						<td class="att-name"><?php echo e($result['name']); ?></td>
						<td>
							<label class="att-check-label">
								<input type="checkbox" class="att-check" name="present[<?php echo $i; ?>]" value="P">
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
		<div class="text-center">
			<button type="submit" name="<?php echo $button; ?>" class="btn btn-primary btn-lg att-btn">Submit</button>
		</div>
	</form>
<?php } ?>
</div>
<?php //include'footer.php'; 
?>