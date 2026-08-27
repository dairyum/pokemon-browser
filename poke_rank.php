<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Pokemon Ranking </li>
					<li class="main">
						<?php
							if (isset($_GET["type"])) { 
								$type  = $_GET["type"]; 
							} else { 
								$type = 1; 
							}
							echo "[<a href='poke_rank.php?type=1'>Normal</a>]";
							echo "[<a href='poke_rank.php?type=2'>Shiny</a>]";
							echo "[<a href='poke_rank.php?type=3'>Ancient</a>]";
							echo "[<a href='poke_rank.php?type=4'>Golden</a>]";
							echo "[<a href='poke_rank.php?type=5'>Rainbow</a>]";
							$rank = 0;
							echo "<table>";
							echo "<tr>";
							echo "<th>Rank</th>";
							echo "<th>Trainer</th>";
							echo "<th>Pokemon</th>";
							echo "<th>Experience</th>";
							echo "<th>Level</th>";
							echo "</tr>";
							if(!isset($_GET['type'])) {
								$done = mysqli_query($conn,"SELECT * FROM pokemon ORDER BY experience DESC LIMIT 10")or die(mysqli_error($conn));
							} else {					 
								$done = mysqli_query($conn,"SELECT * FROM pokemon WHERE type = {$type} ORDER BY experience DESC LIMIT 10")or die(mysqli_error($conn));
							}
							while($row = mysqli_fetch_array($done)) {
								$rank++;
								$owner = mysqli_fetch_assoc(mysqli_query($conn,"SELECT username FROM users WHERE id = ".$row['owner_id']));
								$poke_type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id = ".$row['type']));
								$type = $poke_type['name'];
								$poke_name = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$row['pokedex_id'].""));

								$poke_id = $row["pokedex_id"];
								if($row["pokedex_id"] < 100) $poke_id = "0".$poke_id;
								if($row["pokedex_id"] < 10) $poke_id = "0".$poke_id;
								echo "<tr>";
								echo "<td>";
								echo $rank;
								echo "</td>";
								echo "<td>";
								echo '<a href="profile.php?id='.$row['owner_id'].'">';
								echo $owner['username'];
								echo "</td>";
								echo "<td>";
								if($row['type'] != 2) {
									echo '<img src="images/icons/Normal/'.$poke_id.'.gif">';
								} else {
									echo '<img src="images/icons/Normal/'.$poke_id.'.gif">';
								}
								if($type == "Normal") {
									$type = '';
								} else {
									$type = $type;
								}
								echo "<br><a href='pokemon.php?id=".$row['id']."' target='_blank'>".$type."".$poke_name['name']."</a>";	
								echo "</td>";
								echo "<td>";
								echo number_format($row['experience']);
								echo "</td>";
								echo "<td>";
								echo number_format($row['level']);
								echo "</td>";
								echo "</tr>";
							}
							echo "</table>";
						?>


					</li>
<?php include 'include/footer.php'; ?>