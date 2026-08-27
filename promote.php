<?php
include ("include/top_header.php");
if($rank2 != 4) {
  echo '<li class="main"> Ha , you dont have that power noob :P</li>';
} else {

?> 

<li class='header'>Promote/Demote Staff</li>
<li class='main'>


<table>

<tr><td>Make sure when demoting a staff member (Admins),You have atleast 2 reasons why with proof (if needed be).
</td></tr></table>
<tr><td>
<?php
$click = $_POST["click"];
$pok = mysqli_real_escape_string($conn,$_POST["userid"]);
$rank3 = mysqli_real_escape_string($conn,$_POST["rank"]);
if(isset($click)) {
$update = mysqli_query($conn,"UPDATE users SET rank = '$rank3' WHERE id = '$pok'");
echo 'you have updated the rank';
}
?>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<input name="userid" value="User ID" size="40" maxlength="100"><br>
<input name="rank" value="Rank" size="40" maxlength="100"> <br>
<input type="submit" name="click" value="Update" class="button">
<br /><br />
</td></tr></table>

<?php
}
include("include/footer.php");


?>