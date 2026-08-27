<?php
require("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4 && $rank2 != 5) {
  header("location: members.php");
} else {

?> 
<li class="main">
<!--Content-->

<div class=content>
<table><tr><td class="into"><b>UnBan someone</b></td></tr></table>
<table><tr><td class="into">
<?php
$click = $_POST["click"];
$pok = mysqli_real_escape_string($conn,$_POST["userid"]);
if(isset($click)) {
$update = mysqli_query($conn,"UPDATE users SET rank = '1' WHERE id = '$pok'");
$update2 = mysqli_query($conn,"UPDATE users SET title = 'Member' WHERE id = '$pok'");
echo "They have been unbanned";
} else {
?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<table>
<tr>
<td>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<select name="userid">

<?php

$query = mysqli_query($conn,"SELECT * FROM users WHERE rank = 6");

while($id = mysqli_fetch_assoc($query))

{
?>

     <option value="<?php echo $id["id"] ?>"><?php echo "#".$id['id']." - "; ?><?php echo $id["username"] ?></option>

<?php

}

?>
</td>
</tr>
<tr><td class=into><br><br>
<input type="submit" name="click" value="Unban">
</td</tr>
<?php
}
?></td></tr></table>
</table>
</td>

<li>

<!--EndContent-->
<?php 
include 'include/footer.php';
}
?>