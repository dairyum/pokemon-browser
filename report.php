<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
 <li class="main">   
<?php
if(isset($_POST['Report'])) {
$query = mysqli_query($conn,"SELECT * FROM users WHERE username = '{$_POST['username']}'")or die(mysqli_error($conn));
$count = mysqli_num_rows($query);
if($count == 0) {
echo "That user does not exist in our database. Please report an existing username";
?>
<table>
<tr>
<td>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Username:
</td>
<td>
<input type='text' name='username'>
</td>

</tr>

<td>
Reason:
</td>
<td>
<textarea name="report" rows="5" cols="35"></textarea>
</td>
</tr>
</table>


<input type="submit" name="Report" value="Report">
<?php

} else {
mysqli_query($conn,"INSERT INTO reports (username, reported_by, report) VALUES ('{$_POST['username']}', '$user', '{$_POST['report']}')")or die(mysqli_error($conn));
echo "You have reported successfully!";
}

} else {

?>
<table>
<tr>
<td>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
Username:
</td>
<td>
<input type='text' name='username'>
</td>
</tr>
<td>
Reason:
</td>
<td>

<textarea name="report" rows="5" cols="35"></textarea>
</td>
</tr>
</table>


<input type="submit" name="Report" value="Report" class="button">

<?php

}

?>


</li>

<?php include('include/footer.php');
?>	