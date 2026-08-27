<?php 
	include 'include/top_header.php';
	$page = "Daily Gift";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
			<li class='header'><b>Daily Gift</b></li>
<li class='main'>
<table width="100%">
            <tr>
            <td class="into">
            <center>
<center><img src="images/avatars/45.png"><br>Hey There young trainer! Here you can claim your daily Gift,Simply Click the buton below and see what you get! Good Luck!</center>
        <small>(Note: You can claim the daily gift on <strong>1</strong> Account Only.We have Logs.)</small></center>
            
					<?php
						$find = mysqli_query($conn,"SELECT * FROM daily WHERE user = '".$_SESSION['user']."'")or die(mysqli_error($conn));
						$check2 = mysqli_num_rows($find);
						if ($check2 != 1) {
							if (isset($_POST['daily'])) {
								$price = mt_rand(1,3);
								if($price == 1) {
									$a = "minigame points";
									$prize = mt_rand(1,25);
									if($prize == 1) {
										$p = 100000;
									} else {
										$again = mt_rand(1,3);
										if($again == 1) {
											$p = 1000;
										} elseif($again == 2) {
											$p = 1500;
										} elseif($again == 3) {
											$p = 2000;
										}
									}
								} else {
									$a = "money";
									$mon = mt_rand(1,25);
									if($mon == 1) {
										$p == 10000000;
									} else {
										$notagain = mt_rand(1,3);
										if($notagain == 1) {
											$p = 50000;
										} elseif($notagain == 2) {
											$p = 30000;
										} else {
											$p = 25000;
										}
									}
								}
								$add_member = mysqli_query($conn,"INSERT INTO daily (user) VALUES ('".$_SESSION['user']."')")or die(mysqli_error($conn));
								if($a = "money") {
									$_SESSION['money'] += $p;
									mysqli_query($conn,"UPDATE users SET money = '".$_SESSION['money']."' WHERE id = $id")or die(mysqli_error($conn));
									echo "You got $".number_format($p)." ".$a."";
								} else {
									$_SESSION['coins'] += $p;
									mysqli_query($conn,"UPDATE users SET mg_coins = '".$_SESSION['coins']."' WHERE id = $id")or die(mysqli_error($conn));
									echo "You got ".number_format($p)." ".$a."";
								}
							} else {
								echo '
									<form method="post">
										<input type="submit" name="daily" value="Get Gift" class="button">
									</form>
								';
							}      
						} else {
							echo '<img src="police.png" border=0><br />';
							echo "Sorry,You have already received your daily gift for today.";
						}
					?>
				</li>
       </td></tr></table>
            </li>

<?php include 'include/footer.php';?>