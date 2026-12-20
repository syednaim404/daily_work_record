
<?php
// include('header.php');
if (!isset($uid)) {
	header('location: error_500.php');
}

if (isset($_GET['delete'])) {
	$id = $_GET['mdid'];
	$table = "tbl_mrkdis";
	deletedata($table, $id);
}

?>
<div class='container-fluid printarea' id='printableArea'>
	<div class='row'>
		<div class='col-md-12'>
			<h3>
				<center>Subjectwise Marks All Class</center>
			</h3>
			<?php
			//$data = single_condition_select("attendance", "type","$type");
			$data = get_posts("tbl_mrkdis");
			echo "<div class='table-responsive'>
 <table class='datatable table table-striped table-bordered'>
<thead>
<tr>
<td>Class</td>
<td>Exam Policy</td>
<td>Divition</td>
<td>Session/Year</td>
<td>Subject Name</td>
<td>Sub. Total</td>
<td>Sub. Pass</td>
<td>Ob. Total</td>
<td>Ob. Pass</td>
<td>Prac. Total</td>
<td>Prac. Pass</td>
<td>Class Test</td>
<td>Class Test Pass</td>
<td>SBA</td>
<td>Total</td>
<td>Pass</td>";
			if ($ac_type == 'teacher') {
			} else {
				echo "<td>Action</td>";
			}
			echo "</tr>
</thead>";
			while ($row = mysqli_fetch_array($data['query'])) {
				$id = $row['id'];
				$class =	$row['class'];
				$exam_policy =	$row['exam_policy'];
				$divition =	$row['divition'];
				$year =	$row['year'];
				$sub =	$row['sub_name'];
				$subt =	$row['sub_total'];
				$subp =	$row['sub_pass'];
				$obt =	$row['ob_total'];
				$obp =	$row['ob_pass'];
				$pract =	$row['prac_total'];
				$pracp =	$row['prac_pass'];
				$vivap =	$row['viva_pass'];
				$vivat =	$row['viva_total'];
				$sba =	$row['sba'];
				$total =	$row['total'];
				$pass =	$row['pass'];
				echo "
<tr>
	<td>$class</td>
	<td>$exam_policy</td>
<td>$divition</td>
<td>$year</td>
<td>$sub</td>
<td>$subt</td>
<td>$obt</td>
<td>$obp</td>
<td>$pract</td>
<td>$pracp</td>
<td>$vivat</td>
<td>$vivap</td>
<td>$sba</td>
<td>$total</td>
<td>$pass</td>";
				if ($ac_type == 'teacher') {
				} else {
					echo "<td>
						<a href='index.php?action=marks_entry&edit=1&class=$class&divition=$divition&year=$year&sub_name=$sub' class='btn btn-success btn-sm'>Edit</a>
						<a href='index.php?action=marks_entry_view&delete=1&mdid=$id' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a>
					</td>";
				}
				echo "</tr>";
			}
			echo "</table></div>";
			?>
		</div>
	</div>
</div>
<br>
<div style='text-align:center;'><input type="button" onclick="printDiv('printableArea')" value="print" /></div><br>
<script>
	$(document).ready(function() {

		var table = $(".datatable").DataTable({
            pageLength : 10,
			// "order": [
			// 	[1, "asc"]
			// ],
			columnDefs: [{ type: 'natural', targets: '_all'}],
			order: [
				[0, 'desc']
			]			
		});


		
	});
</script>
<?php
// include('footer.php');
?>
