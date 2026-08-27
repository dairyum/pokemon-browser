<?php
session_start();
require("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4 && $rank2 != 5) {
  header("location: members.php");
} else {

?>
<li class='header'>Ban Appeals</li>
<li class="main">

<table>
<tr>
<th style='width:150px;'>Username:</th>
<th>Appeal</th>
</tr>
<?php 
$get = "SELECT * FROM bana ORDER BY id";
$done = mysqli_query($conn,$get);
while($rows = mysqli_fetch_array($done))
{
echo "<tr><td>";
echo $rows['user'];
echo "</font></a>";
echo "</td><td class=into>";
echo $rows['appeal'];
echo "</td></tr>";
}
?>
</table>
</td>
</td></tr></table>
</li>

<?php 
include 'include/footer.php';
}
?>