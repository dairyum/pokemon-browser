<?php 
	include 'include/top_header.php';
	$page = "Settings";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Settings </li>
					<li class="main">
						<strong>Change Password</strong> <br>
						<?php 
							if(isset($_POST['update'])) {
								$password = sha1(md5($_POST['new_password']));
								$old_pass = sha1(md5($_POST['old_password']));
								$old = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
								if($old_pass == $old['password']) {
									$update = mysqli_query($conn,"UPDATE users SET password = '$password' WHERE id = $id");
									echo "Your password was updated!<br>";
								} else {
									echo "Old password does not match";
								}
							} else {
								echo "Here you can change the password on your account.";
							}
						?>
						<table>
							<tr>
								<form action="<?php $_SERVER['PHP_SELF']; ?>" method=post>
								<td>Old Password:</td>
								<td><input type="password" name="old_password" maxlength="40"></td>
							</tr>
							<tr>
								<td>New Password</td>
								<td><input type="password" name="new_password" maxlength="40"></td>
							</tr>
						</table>
								<input type=submit name=update value=Change class=button></center>
						<br/> -------------------------------------------------------- <br>
						<br><strong>Change Avatar</strong></br>
						<?php 
							if(isset($_POST['change'])) {
								$update = mysqli_query($conn,"UPDATE users SET avatar = '{$_POST['avatar']}' WHERE id = $id");
								echo "Your avatar has been changed updated!<br>";
							} else {
								echo "Here you can change the avatar of your account.";
							}
						?>
						<script type="text/javascript">
							function swapAvatar() {
								var image = document.getElementById("avatarSwap");
								var dropd = document.getElementById("avatar");
								image.src = 'images/avatars/'+dropd.value+'.png';			
							} ;
						</script>
						<table>
							<tr>
								<form action="<?php $_SERVER['PHP_SELF']; ?>" method=post>
								<td>Avatar :</td>
								<td>
									<select name="avatar" id="avatar" onChange="swapAvatar()">
									<?php include 'include/avatar.php'; ?>

</select>
<br/>
<img id="avatarSwap" src="images/avatars/0.png">
</select>
</td>
</table>
<input type=submit name=change value=Change class=button>
</form>
<br>
--------------------------------------------------------
<br>
<br><strong>Change Signature</strong></br>
<script type="text/javascript"> 
	function formatText(tag) {
		var Field = document.getElementById('mytextarea');
		var val = Field.value;
		var selected_txt = val.substring(Field.selectionStart, Field.selectionEnd);
		var before_txt = val.substring(0, Field.selectionStart);
		var after_txt = val.substring(Field.selectionEnd, val.length);
		Field.value += '[' + tag + ']' + '[/' + tag + ']';
	}
</script> 
<?php
if(isset($_POST["sign"])) {
  $signature = $_POST['signature'];
  $update = mysqli_query($conn,"UPDATE users SET signature = '{$signature}' WHERE id = '$id' ")or die(mysqli_error($conn));
  echo "You have updated your signature!";
} else {
 echo "Here you can change your Signature which will be displayed onto your profile.";
}
?><br><?php include 'include/smilies.php'; ?>
<table>
<tr>
<td>
<form method="post">
<textarea id="mytextarea" name="signature" rows="5" cols="35">
<?php echo $get_info['signature']; ?>
</textarea>
</td>
</tr>
</table>
<input type="submit" name="sign" value="Change Signature" class="button">
</form>
<br>

</td>

</li>
<?php include 'include/footer.php'; ?>