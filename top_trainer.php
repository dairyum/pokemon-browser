<?php 
	include 'include/top_header.php';
	$page = "Rankings";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Top Trainer Ranking </li>
					<li class="main">
						<?php
							if (isset($_GET["type"])) { 
								$type  = $_GET["type"]; 
							} else { 
								$type = 1; 
							}
							echo "[<a href='top_trainer.php?id=1'>Trainer Exp</a>]";
							echo "[<a href='top_trainer.php?id=2'>Money</a>]";
							echo "[<a href='top_trainer.php?id=3'>Coins</a>]";
							$rank = 0;
							echo "<table>";
							echo "<tr>";
							echo "<th>Rank</th>";
							echo "<th>Trainer</th>";
							echo "<th>Avatar</th>";
							echo "<th>";
							if(!isset($_GET['id'])) {
								$r = "Trainer Exp";
							} elseif($_GET['id'] == 1) {
								$r = "Trainer Exp";
							} elseif($_GET['id'] == 2) {
								$r = "Money";
							} elseif($_GET['id'] == 3) {
								$r = "Coins";
							}
							echo $r;
							echo "</th>";
							echo "</tr>";
							if(!isset($_GET['id'])) {
								$done = mysqli_query($conn,"SELECT * FROM users ORDER BY experience DESC LIMIT 10")or die(mysqli_error($conn));
							} elseif($_GET['id'] == 1) {					 
								$done = mysqli_query($conn,"SELECT * FROM users ORDER BY experience DESC LIMIT 10")or die(mysqli_error($conn));
							} elseif($_GET['id'] == 2) {					 
								$done = mysqli_query($conn,"SELECT * FROM users ORDER BY money DESC LIMIT 10")or die(mysqli_error($conn));
							} elseif($_GET['id'] == 3) {					 
								$done = mysqli_query($conn,"SELECT * FROM users ORDER BY mg_coins DESC LIMIT 10")or die(mysqli_error($conn));
							}
							while($row = mysqli_fetch_array($done)) {
								$rank++;
								echo "<tr>";
								echo "<td>";
								echo $rank;
								echo "</td>";
								echo "<td>";
								echo '<a href="profile.php?id='.$row['id'].'">';
								echo $row['username'];
								echo "</td>";
								echo "<td>";
								echo '<img src="images/avatars/'.$row['avatar'].'.png">';	
								echo "</td>";
								echo "<td>";
								if(!isset($_GET['id'])) {
									$e = $row['experience'];
								} elseif($_GET['id'] == 1) {
									$e = $row['experience'];
								} elseif($_GET['id'] == 2) {
									$e = $row['money'];
								} elseif($_GET['id'] == 3) {
									$e = $row['mg_coins'];
								}
								echo number_format($e);
								echo "</td>";
								echo "</tr>";
							}
							echo "</table>";
						?>


					</li>
<?php include 'include/footer.php'; ?>