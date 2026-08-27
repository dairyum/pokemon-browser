<?php
include ("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4) {
  header("location: members.php");
} else {

?> 

<li class='header'>Ban User</li>
<li class='main'>
<a href="banned_logs.php">[Banned Logs]</a> &nbsp <a href="banned_appeals.php">[Banned Appeals]</a>
<table><tr><td>

<?php

$click = $_POST["click"];

$pok = mysqli_real_escape_string($conn,$_POST["userid"]);

$res = mysqli_real_escape_string($conn,$_POST["reason"]);

if(isset($click))

{
$my = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $pok"));
if($my['rank'] == 2 && $my['rank'] == 3 && $my['rank'] == 4)
{
echo "You cannot ban staff.";
}
else
{
$update = mysqli_query($conn,"UPDATE users SET rank = '6' WHERE id = '$pok'");

$update2 = mysqli_query($conn,"UPDATE users SET title = 'Banned' WHERE id = '$pok'");

$update4 = mysqli_query($conn,"UPDATE users SET reason = '$res' WHERE id = '$pok'");


echo "They have been banned.";
}
}

else

{

?>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

<input name="userid" value="Userid" size="40" maxlength="100">

<br>

<textarea name="reason" rows="5" cols="35">

Reason for ban

</textarea>

<br><br>

<input type="submit" name="click" value="Ban" class="button">

<?php

}

?>

</td></tr></table>


</td>




<?php include 'include/footer.php';
}
?>