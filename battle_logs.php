<?php
session_start();
require("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4 && $rank2 != 5) {
	header("location: members.php");
} else {

?> 

<!--Content-->
<div class=content>
<li class="main">
<?php
	if(!isset($_GET['id'])) {
?>
<form name="jump1">
	<select name="logs" OnChange="location.href=jump1.logs.options[selectedIndex].value">
		<option>Please Select...</option>
<?php
		$logs = mysqli_query($conn,"SELECT * FROM users ORDER BY id ASC");
		while($log = mysqli_fetch_array($logs)) {
?>
			<option value="battle_logs.php?id=<?php echo $log["id"] ?>"<?php echo ( $log["id"] == $_GET["id"] ? " selected" : Null ); ?>><?php echo $log["username"] ?></option>
<?php
		}
?>
	</select>
</form>
<?php
	} else {
		$fetch_user = mysqli_query($conn,"SELECT * FROM battle_logs WHERE user_id = {$_GET['id']}");
		$username = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = {$_GET['id']}"));
		echo $username['username'];
		echo "<table>";
		echo "<tr>";
		echo "<th>ID</th>";
		echo "<th>X</th>";
		echo "<th>Y</th>";
		echo "<th>Time</th>";
		echo "</tr>";
		while($looogs = mysqli_fetch_array($fetch_user)) {
			echo "<tr>";
			echo "<td>";
			echo $looogs['user_id'];
			echo "</td>";
			echo "<td>";
			echo $looogs['x'];
			echo "</td>";
			echo "<td>";
			echo $looogs['y'];
			echo "</td>";
			echo "<td>";
			echo $looogs['time'];
			echo "</td>";
		}
		echo "</table>";
	}
?>
<li>


</div>


<!--EndContent-->
</li>

<?php 
include 'include/footer.php';
}
?>