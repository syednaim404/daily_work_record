<?php
// include('header.php');
if (!isset($uid)) {
	header('location: error_500.php');
}
?>
<?php
$type = $_GET['type'];
$class = $_GET['class'];
$divition = $_GET['divition'];
$year = $_GET['year'];
$section = $_GET['section'];

?>
<br>
<h3 style="text-align:center;">Regular Attendance</h3>
<?php
if ($type == "Student") { ?>

	<form class="atan">
		<label style="width:80px;">
			<h4>Class :</h4>
		</label>
		<label style="width:100px;">
			<h4><?php echo $class; ?></h4>
		</label>
		<label style="width:80px;">
			<h4>Group :</h4>
		</label>
		<label style="width:100px;">
			<h4><?php echo $divition; ?></h4>
		</label>
		<label style="width:80px;">
			<h4>Section :</h4>
		</label>
		<label style="width:100px;">
			<h4><?php echo $section; ?></h4>
		</label>
		<label style="width:150px;">
			<h4>Session/Year :</h4>
		</label>
		<label style="width:90px;">
			<h4><?php echo $year; ?></h4>
		</label>
		<label style="width:80px;">
			<h4>Date:</h4>
		</label>
		<label style="width:150px;">
			<h4><?php echo $date; ?></h4>
		</label>
	</form>
	<br>
	<?php
	$sql = mysqli_query($conn, "SELECT * FROM attendance_detail where datetime='$date' AND class='$class' AND section='$section' AND year='$year'");
	$qcount = mysqli_num_rows($sql);
	if ($qcount >= 1) {
		print "<div align='center' class='alert alert-danger' style='width:40%; font-size:20px; margin:0 auto;'>Already Inserted</div>";
		echo "<br>";
	} else {
	?>
		<form method="post" action="">
			<table align="center">
				<tr>
					<th style="width:5%">Student ID</th>
					<th style="width:5%">Roll</th>
					<th style="width:20%">Name</th>
					<th style="width:5%">Present</th>
				</tr>
				<style>
					.inpu {
						width: 270px;
					}
				</style>
				<?php
				$query = "select * from students where class = '$class' and year= '$year' and divition='$divition' and section='$section' and online_power='on'";
				$data = mysqli_query($conn, $query);
				$count = mysqli_num_rows($data);
				while ($result = mysqli_fetch_array($data)) {
				?>
					<tr>
						<th style="width:5%"><input type="text" name="studentid[]" readonly value="<?php echo $result['studentid']; ?>" /></th>
						<th style="width:5%"><input type="text" name="classroll[]" readonly value="<?php echo $result['classroll']; ?>" /></th>
						<th style="width:20%"><input type="text" class="inpu" name="name[]" readonly value="<?php echo $result['name']; ?>" /></th>
						<th style="width:5%"><input style="width:50px;" type="checkbox" value="P" name="present[]" /></th>
					</tr>
				<?php
				}
				?>
				<?php
				if (isset($_POST['stdsub'])) {
					$studentid = $_POST['studentid'];
					$classroll = $_POST['classroll'];
					$name = $_POST['name'];
					$present = $_POST['present'];
					$itemcount = count($_POST['studentid']);
					// $sql = mysqli_query($conn, "SELECT * FROM attendance_detail where datetime='$date' AND type='Student' AND class='$class' AND section='$section' AND division='$divition'");
					$sql = mysqli_query($conn, "SELECT * FROM attendance_detail where datetime='$date' AND class='$class' AND section='$section' AND divition='$divition'");
					$qcount = mysqli_num_rows($sql);
					if ($qcount >= 1) {
						print "<div align='center' class='alert alert-danger' style='width:40%; font-size:20px; margin:0 auto;'>Already Inserted</div>";
					} else {
						$p = 0; //for total present count
						for ($i = 0; $i < $itemcount; $i++) {
							if ($present[$i] == "P") {
								$p++;
								$query1 = "INSERT INTO attendance_detail (uid, datetime, ip, studentid, name, class, year,	divition, section, classroll, present) VALUES('$uid', '$date', '$ip', '" . $studentid[$i] . "', '" . $name[$i] . "', '$class', '$year', '$divition', '$section', '" . $classroll[$i] . "','" . $present[$i] . "')";
								$insert_data = mysqli_query($conn, $query1);
							}
						}

						$absent = $count - $p;
						$section = "A";
						$type = "Student";
						$array  = array(

							"uid" =>	"$uid",
							"datetime" => "$date",
							"type" => "$type",
							"class" => "$class",
							"section" => "$section",
							"division" => "$divition",
							"year" => "$year",
							"total" => "$count",
							"present" => "$p",
							"absent" => "$absent",

						);
						$table_name = "attendance";
						insert_data($conn, $array, $table_name);
						if ($success) {
							echo "<script>window.location.href = 'index.php?action=atend-preview&datetime=$date&&type=$type&&class=$class&&section=$section&&division=$divition';</script>";
						}
					}
				}
				?>
				<tr>
					<td></td>
					<td><input type="submit" name="stdsub"></td>
				</tr>
			</table>
		</form>
		<br>
<?php }
} ?>
<?php
if ($type == "Teacher") { ?>

	<form class="atan">
		<label style="width:150px;">
			<h4>Type :</h4>
		</label>
		<label style="width:90px;">
			<h4><?php echo $type; ?></h4>
		</label>
		<label style="width:80px;">
			<h4>Date:</h4>
		</label>
		<label style="width:150px;">
			<h4><?php echo $date; ?></h4>
		</label>
	</form>
	<br>

	<form method="post" action="">
		<table align="center">
			<tr>
				<th style="width:5%">Teacher ID</th>
				<th style="width:20%">Name</th>
				<th style="width:5%">Present</th>
			</tr>

			<?php
			$query = "select * from teachers where online_power='on'";
			$data = mysqli_query($conn, $query);
			$count = mysqli_num_rows($data);
			while ($result = mysqli_fetch_array($data)) {
			?>
				<tr>
					<th style="width:5%"><input type="text" name="teacherid[]" readonly value="<?php echo $result['teacherid']; ?>" /></th>
					<th style="width:20%"><input type="text" readonly value="<?php echo $result['name']; ?>" /></th>
					<th style="width:5%"><input style="width:50px;" type="checkbox" value="P" name="present[]" /></th>
				</tr>
			<?php
			}
			?>
			<?php
			if (isset($_POST['teacsub'])) {
				$sid = $_POST['teacherid'];
				$type = $type;
				$class = "";
				$section = "";
				$division = "";
				$present = $_POST['present'];
				$itemcount = count($_POST['teacherid']);
				$sql = mysqli_query($conn, "SELECT * FROM attendance where datetime='$date' AND type='$type' AND class='$class' AND section='$section' AND division='$divition'");
				$qcount = mysqli_num_rows($sql);
				if ($qcount >= 1) {
					print "<div align='center' class='alert alert-danger' style='width:40%; font-size:20px; margin:0 auto;'>Already Inserted</div>";
				} else {
					$p = 0; //for total present count
					for ($i = 0; $i < $itemcount; $i++) {
						if ($present[$i] == "P") {
							$p++;
							$query1 = "INSERT INTO st_attendance (uid, datetime, ip, type, sid, present) VALUES('$uid', '$date', '$ip', '$type', '" . $sid[$i] . "', '" . $present[$i] . "')";
							$insert_data = mysqli_query($conn, $query1);
						}
						/* if($insert_data){
			echo "<span>Data Inserted Successfully.</span>";
		}else{
			echo "<span>Data Not Inserted.</span>";
		} */
					}
					/* if($insert_data){
			echo "<span>Data Inserted Successfully.</span>";
		}else{
			echo "<span>Data Not Inserted.</span>";
		} */
					$absent = $count - $p;
					$array  = array(

						"uid" =>	"$uid",
						"datetime" => "$date",
						"type" => "$type",
						"class" => "$class",
						"ip" => "$ip",
						"section" => "$section",
						"division" => "$divition",
						"total" => "$count",
						"present" => "$p",
						"absent" => "$absent",

					);
					$table_name = "attendance";
					insert_data($conn, $array, $table_name);
					if ($success) {
						echo "<script>window.location.href = 'index.php?action=atend-preview&datetime=$date&&type=$type&&class=$class&&section=$section&&division=$divition';</script>";
					}
				}
			}
			?>
			<tr>
				<td></td>
				<td><input type="submit" name="teacsub"></td>
			</tr>
		</table>
	</form>
	<br>
<?php } ?>
<?php
if ($type == "Staff") { ?>

	<form class="atan">
		<label style="width:150px;">
			<h4>Type :</h4>
		</label>
		<label style="width:90px;">
			<h4><?php echo $type; ?></h4>
		</label>
		<label style="width:80px;">
			<h4>Date:</h4>
		</label>
		<label style="width:150px;">
			<h4><?php echo $date; ?></h4>
		</label>
	</form>
	<br>

	<form method="post" action="">
		<table align="center">
			<tr>
				<th style="width:10%">Staff ID</th>
				<th style="width:20%">Name</th>
				<th style="width:5%">Present</th>
			</tr>

			<?php
			$query = "select * from staffs where online_power='on'";
			$data = mysqli_query($conn, $query);
			$count = mysqli_num_rows($data);
			while ($result = mysqli_fetch_array($data)) {
			?>
				<tr>
					<th style="width:8%"><input type="text" name="staffid[]" readonly value="<?php echo $result['staffid']; ?>" /></th>
					<th style="width:5%"><input type="text" readonly value="<?php echo $result['name']; ?>" /></th>
					<th style="width:5%"><input style="width:50px;" type="checkbox" value="P" name="present[]" /></th>
				</tr>
			<?php
			}
			?>
			<?php
			if (isset($_POST['submit'])) {
				$sid = $_POST['staffid'];
				$type = $type;
				$class = "";
				$section = "";
				$division = "";
				$present = $_POST['present'];
				//print_r($present);
				$itemcount = count($_POST['staffid']);
				$sql = mysqli_query($conn, "SELECT * FROM attendance where datetime='$date' AND type='$type' AND class='$class' AND section='$section' AND division='$divition'");
				$qcount = mysqli_num_rows($sql);
				if ($qcount >= 1) {
					print "<div align='center' class='alert alert-danger' style='width:40%; font-size:20px; margin:0 auto;'>Already Inserted</div>";
				} else {
					$p = 0; //for total present count
					for ($i = 0; $i < $itemcount; $i++) {
						if ($present[$i] == "P") {
							$p++;
							$query1 = "INSERT INTO st_attendance (uid, datetime, ip, type, sid, present) VALUES('$uid', '$date', '$ip', '$type', '" . $sid[$i] . "', '" . $present[$i] . "')";
							$insert_data = mysqli_query($conn, $query1);
						}
						/* if($insert_data){
			echo "<span>Data Inserted Successfully.</span>";
		}else{
			echo "<span>Data Not Inserted.</span>";
		} */
					}
					/* if($insert_data){
			echo "<span>Data Inserted Successfully.</span>";
		}else{
			echo "<span>Data Not Inserted.</span>";
		} */
					$absent = $count - $p;
					$array  = array(

						"uid" =>	"$uid",
						"datetime" => "$date",
						"type" => "$type",
						"class" => "$class",
						"ip" => "$ip",
						"section" => "$section",
						"division" => "$divition",
						"total" => "$count",
						"present" => "$p",
						"absent" => "$absent",

					);
					$table_name = "attendance";
					insert_data($conn, $array, $table_name);
					if ($success) {
						echo "<script>window.location.href ='index.php?action=atend-preview&datetime=$date&&type=$type&&class=$class&&section=$section&&division=$divition';</script>";
					}
				}
			}
			?>
			<tr>
				<td></td>
				<td><input type="submit" name="submit"></td>
			</tr>
		</table>
	</form>
	<br>
<?php } ?>
<script>
	function showGroup() {
		var selectBox = document.getElementById('select');
		var userInput = selectBox.options[selectBox.selectedIndex].value;
		if (userInput == 'HSC' || userInput == 'Ten') {
			document.getElementById('group').style.visibility = 'visible';
		} else {
			document.getElementById('group').style.visibility = 'hidden';
		}
	}
</script>
<?php //include'footer.php'; 
?>