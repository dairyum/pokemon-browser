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
								$colour = match ((int)$post['rank']) {
									4 => "#f87171",
									3 => "#60a5fa",
									2 => "#f472b6",
									5 => "#fbbf24",
									default => "#e2e8f0",
								};
								echo '<b style="color:'.$colour.'">';
								echo e($post['username']);
								echo "</b>";
								echo "</a>";
								echo "<p style='color: var(--text-muted); font-size: 12px; margin: 4px 0 0;'>( ".e($post['rankpost'])." )</p></td>";
								echo "<td>";
								$af = time();
								$secondsago = $af - (int)$post["last_active"];
								if ($secondsago <= 600) {
									echo "<span style='color: #34d399; font-weight: 700;'><i class='fa-solid fa-circle' style='font-size: 8px; margin-right: 4px;'></i>Online</span>";
								} else {
									echo "<span style='color: #94a3b8;'><i class='fa-regular fa-circle' style='font-size: 8px; margin-right: 4px;'></i>Offline</span>";
								}
								echo "</td>";
								echo "</tr>";
							}
							echo "</table>";
						?>
					</li>
<?php include 'include/footer.php'; ?>