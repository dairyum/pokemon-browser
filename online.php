<?php 
	include 'include/top_header.php';
	$page = "Online List";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Online List </li>
					<li class="main">
						<?php if($rank2 != 4 && $rank2 != 3) {
							echo "<table>";
							echo "<tr>";
							echo "<th>ID</th>";
							echo "<th>Username</th>";
							echo "<th>Last Seen</th>";
							echo "<th>Page</th>";
							echo "</tr>"; 
														$result = mysqli_query($conn,"SELECT * FROM `users` ORDER BY `last_active` DESC");
							while($ro = mysqli_fetch_array($result)) {
								$af = time();
								$secondsago = $af-$ro["last_active"];
								if($secondsago <= 600) {
									if($ro['rank'] == 4) {
										$colour = 'red';
									} elseif($ro['rank'] == 3) {
										$colour = 'blue';
									} elseif($ro['rank'] == 2) {
										$colour = 'pink';
									} elseif($ro['rank'] == 5) {
										$colour = 'gold';
									} elseif($ro['rank'] == 1) {
										$colour = 'black';
									}
									echo "<tr>";
									echo "<td>";
									echo $ro['id'];
									echo "</td>";
									echo "<td>";
									echo "<a href=profile.php?id=".$ro['id'].">";
									echo '<b style="color:'.$colour.'">';
									echo $ro['username'];
									echo "</b>";
									echo "</a>";
									echo "</td>";
									echo "<td>";
									if($secondsago >= 60) {
										$last_active = round($secondsago/60);
										echo $last_active;
										echo " minute(s) ago!";
									} else {
										echo $secondsago;
										echo " second(s) ago!";
									}
									if($rank2 !=4 && $rank2 !=3) {
									echo "</td>";
									echo "<td>";
									echo $ro['page'];
									echo "</td>";
									echo "</tr>";
									}
									else {
									echo "</td>";
									echo "<td>";
									echo $ro['page'];
									echo "</td>";
									echo "</tr>"; 

								}
							}
						}
						} else {
							echo "<table>";
							echo "<tr>";
							echo "<th>ID</th>";
							echo "<th>Username</th>";
							echo "<th>Last Seen</th>";
							echo "<th>Page</th>";
							echo "<th>IP Address</th>";
							$result = mysqli_query($conn,"SELECT * FROM `users` ORDER BY `last_active` DESC");
							while($ro = mysqli_fetch_array($result)) {
								$af = time();
								$secondsago = $af-$ro["last_active"];
								if($secondsago <= 600) {
									if($ro['rank'] == 4) {
										$colour = 'red';
									} elseif($ro['rank'] == 3) {
										$colour = 'blue';
									} elseif($ro['rank'] == 2) {
										$colour = 'pink';
									} elseif($ro['rank'] == 5) {
										$colour = 'gold';
									} elseif($ro['rank'] == 1) {
										$colour = 'black';
									}
									echo "<tr>";
									echo "<td>";
									echo $ro['id'];
									echo "</td>";
									echo "<td>";
									echo "<a href=profile.php?id=".$ro['id'].">";
									echo '<b style="color:'.$colour.'">';
									echo $ro['username'];
									echo "</b>";
									echo "</a>";
									echo "</td>";
									echo "<td>";
									if($secondsago >= 60) {
										$last_active = round($secondsago/60);
										echo $last_active;
										echo " minute(s) ago!";
									} else {
										echo $secondsago;
										echo " second(s) ago!";
									}
									if($rank2 !=4 && $rank2 !=3) {
									echo "</td>";
									echo "<td>";
									echo $ro['page'];
									echo "</td>";
									echo "</tr>";
									}
									else {
									echo "</td>";
									echo "<td>";
									echo $ro['page'];
									echo "</td>";
									echo "<td>";
									echo $ro['ip'];
									echo "</td>";
									echo "</tr>"; 

								}
							}
						}
						}
							echo "</table>";
						?>
			
					</li>
<?php include 'include/footer.php'; ?>