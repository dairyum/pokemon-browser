<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Staff List </li>
					<li class="main">
						<?php
							echo "<table>";
							echo "<tr>";
							echo "<th>Avatar</th>";
							echo "<th>Username</th>";
							echo "<th>Status</th>";
							echo "</tr>";
							$rank = mysqli_query($conn,"SELECT * FROM users WHERE rank != '1' AND rank != '5' AND rank != '6' ORDER BY rank DESC")or die(mysqli_error($conn));
							while($post = mysqli_fetch_array($rank)) {
								echo "<tr>";
								echo "<td>";
								echo '<img src="images/avatars/'.$post['avatar'].'.png">';
								echo "</td>";
								echo '<td><a href="profile.php?id='.$post['id'].'">';
								if($post['rank'] == 4) {
									$colour = "red";
								} elseif($post['rank'] == 3) {
									$colour = "blue";
								} elseif($post['rank'] == 2) {
									$colour = "pink";
								}
								echo '<b style="color:'.$colour.'">';
								echo $post['username'];
								echo "</b>";
								echo "</a>";
								echo "<p>( ".$post['rankpost']." )</p></td>";
								echo "<td>";
								$af = time();
								$secondsago = $af-$post["last_active"];
								if($secondsago <= 600) {
									echo "<font style='color:green;'>Online</font>";
								} else {
									echo "<font style='color:red;'>Offline</font>";
								}
								echo "</td>";
								echo "</tr>";
							}
							echo "</table>";
						?>
					</li>
<?php include 'include/footer.php'; ?>