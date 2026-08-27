<?php
session_start();
require("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4) {
  header("location: members.php");
} else {
?> 
<li class='header'>Banned Logs</li>

<li class="main">
<?php
if (!isset($_GET["id"])) {
	echo "<table>";
	echo "<th>Username</th>";
	echo "<th>Reason</th>";
	$query = mysqli_query($conn,"SELECT * FROM users WHERE rank = '6'");
	while($banned = mysqli_fetch_array($query)) {
	?>
<tr>
<td>
<?php echo $banned['username']; ?>
</td>
<td>
<?php echo $banned['reason']; ?>
</td>
</tr>
<?php
	}
	echo "</table>";
} 

?>


</li>

<?php 
} 
include 'include/footer.php';?>