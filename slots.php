<?php 
	include 'include/top_header.php';
	$page = "Slot Machine";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Slot Machine </li>
					<li class="main">
     <table>
 
    
    <tr><td class="into"><img src="images/avatars/155.png"><br>
<?php
	$cap = mt_rand(75,100);
	if(($_SESSION['slots_cap'] ?? 0) >= $cap) {
		if(isset($_POST['nub'])) {
			include("captcha/securimage.php");
			$img = new Securimage();
			$valid = $img->check($_POST['code']);
			if($valid == true) {
				echo "<p>You entered the correct code.</p>";
				echo '
					<form method="POST" action="slots.php">
					<input type="submit" name="slots" value="Pull Liver" class="button">
					</form>
				';
				unset($_SESSION['slots_cap']);
			} else {
				echo "<p>Sorry, the code you entered was invalid.</p>";
				echo '
					<form method="POST">
					<img src="captcha/securimage_show.php?sid=<?php echo md5(uniqid(time())); ?>">
					<p><input type="text" name="code" /></p>
					<input name="nub" type="submit" value="Submit"  class="button">
					</form>
				';
			}
		} else {
			echo '<p> Please enter the code below to search again! </p>';
			echo '
				<form method="POST">
				<img src="captcha/securimage_show.php?sid=<?php echo md5(uniqid(time())); ?>">
				<p><input type="text" name="code" /></p>
				<input name="nub" type="submit" value="Submit" class="button">
				</form>
			';
		}
	} else {
		if(isset($_POST['slots'])) {
			$_SESSION['slots_cap'] = ($_SESSION['slots_cap'] ?? 0) + 1;
			$s1 = mt_rand(1,3);
			if($s1 == 1) {
				$img1 = 'Bulbasaur';
			} elseif($s1 == 2) {
			$img1 = 'Charmander';
			} else {
				$img1 = 'Squirtle';
			}
			$s2 = mt_rand(1,3);
			if($s2 == 1) {
				$img2 = 'Bulbasaur';
			} elseif($s2 == 2) {
				$img2 = 'Charmander';
			} else {
				$img2 = 'Squirtle';
			}
			$s3 = mt_rand(1,3);
			if($s3 == 1) {
				$img3 = 'Bulbasaur';
			} elseif($s3 == 2) {
				$img3 = 'Charmander';
			} else {
				$img3 = 'Squirtle';
			}
			if($s1 == $s2 && $s2 == $s3 && $s3 == $s1) {
				echo "<table><td><img src='images/Pokemon/Normal/".$img1.".png'></td><td><img src='images/Pokemon/Normal/".$img2.".png'></td><td><img src='images/Pokemon/Normal/".$img3.".png'></td></table>";
				$mg = mt_rand(5,25);
				$_SESSION['coins'] += $mg;
				mysqli_query($conn,"UPDATE users SET mg_coins = '{$_SESSION['coins']}' WHERE id = $id")or die(mysqli_error($conn));
				echo "You have won ".$mg." points!";
			} else {
				echo "<table><td><img src='images/Pokemon/Normal/".$img1.".png'></td><td><img src='images/Pokemon/Normal/".$img2.".png'></td><td><img src='images/Pokemon/Normal/".$img3.".png'></td></table>";
				echo "You have lost!";
			}
		}
?>
<form method="POST" action="slots.php">
<input type="submit" name="slots" value="Pull Liver" class="button">
</form>
<?php
}
?>
</td></tr></table>

					</li>
<?php include 'include/footer.php'; ?>