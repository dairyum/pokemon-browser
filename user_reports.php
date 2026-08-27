<?php
session_start();
require("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4) {
  header("location: members.php");
} else {



?> 

<li class="main">
<?php
if (!isset($_GET["id"])) {
	echo "<table>";
	echo "<th>ID</th>";
	echo "<th>Reported By</th>";
	echo "<th>Time</th>";
	echo "<th>Read</th>";

	$query = mysqli_query($conn,"SELECT * FROM reports");
	while($report = mysqli_fetch_array($query)) {
	?>
<tr>
<td>
<?php echo $report['id']; ?>
</td>
<td>
<?php echo $report['reported_by']; ?>
</td>
<td>
<?php echo $report['time']; ?>
</td>
<td>
<a href="user_reports.php?id=<?php echo $report['id']?>">Click here to read</a>
</td>
</tr>
<?php
	}
	echo "</table>";
} else {
	$as = mysqli_query($conn,"SELECT * FROM reports WHERE id = {$_GET['id']}")or die(mysqli_error($conn));
	$get_report = mysqli_fetch_array($as);
	echo "<table>";
	echo "<tr><td>Reported by: </td><td>".$get_report['reported_by']."</td></tr>";
	echo "<tr><td>Reported user: </td><td>".$get_report['username']."</td></tr>";
	echo "<tr><td>Report: </td><td>".$get_report['report']."</td></tr>";
	echo "</table>";
}
?>


</li>

<?php 
} 
include 'include/footer.php';?>