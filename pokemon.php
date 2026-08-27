<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Pokemon Phantom </li>
					<li class="main">
						<?php
							if(isset($_GET['id'])) {
								$dexid = $_GET['id'];
								$poke_stats = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE id = $dexid"));
								$dex_name = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$poke_stats['pokedex_id']));
								$typename = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$poke_stats['type']));
								$owner = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = ".$poke_stats['owner_id'].""));
								$original_owner = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = ".$poke_stats['original_owner'].""));
								if($typename['name'] == "Normal") {
									$type = '';
								} else {
									$type = $typename['name'];
								}
								echo "<table>";
								echo "<tr>";
								echo "<th colspan='2'>";
								echo "Statistics of ".$type."".$dex_name['name']." - #".$poke_stats['id']."";
								echo "</th>";
								echo "</tr>";
								echo "</tr>";
								echo "<td colspan='2'>";
								echo '<img src="images/Pokemon/'.$typename['name'].'/'.$dex_name['name'].'.png">';
								echo "<p>[<a href='pokedex.php?id=".$dex_name['id']."'>Pokedex</a>] || [<a href='rarity.php?id=".$dex_name['id']."'>Rarity</a>]</p>";
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>Owner:</th>";
								echo "<td>";
								echo "<a href='profile.php?id=".$poke_stats['owner_id']."'>".$owner['username']."</a>";
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>Original Owner:</th>";
								echo "<td>";
								echo "<a href='profile.php?id=".$poke_stats['original_owner']."'>".$original_owner['username']."</a>";
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>Level:</th>";
								echo "<td>";
								echo $poke_stats['level'];
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>Exp:</th>";
								echo "<td>";
								echo number_format($poke_stats['experience']);
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>Gender:</th>";
								echo "<td>";
								echo $poke_stats['gender'];
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th>Type:</th>";
								echo "<td>";
								if($dex_name['type2'] == '') {
									echo "<img src='images/types/".$dex_name['type1'].".gif'>";
								} else {
									echo "<img src='images/types/".$dex_name['type1'].".gif'>";
									echo " ";
									echo "<img src='images/types/".$dex_name['type2'].".gif'>";
								}
								echo "</td>";
								echo "</tr>";
								echo "<th colspan=2>";
								echo "Battle Stats";
								echo "</th>";
								echo "</tr>";
								echo "<tr>";
								echo "<td>";
								echo 'HP: '.$poke_stats['hp'].'';
								echo "</td>";
								echo "<td>";
								echo 'Attack: '.$poke_stats['attack'].'';
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td>";
								echo 'Defense: '.$poke_stats['defense'].'';
								echo "</td>";
								echo "<td>";
								echo 'Sp.Atk: '.$poke_stats['spattack'].'';
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<td>";
								echo 'Sp.Def: '.$poke_stats['spdeffense'].'';
								echo "</td>";
								echo "<td>";
								echo 'Speed: '.$poke_stats['speed'].'';
								echo "</td>";
								echo "</tr>";
								echo "<tr>";
								echo "<th colspan='2'> Moves </th>";
								$move1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$poke_stats['move_slot_1']}"));
								$move2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$poke_stats['move_slot_2']}"));
								$move3 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$poke_stats['move_slot_3']}"));
								$move4 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$poke_stats['move_slot_4']}"));
								echo "</tr>";
								echo "<td>";
								echo $move1['name'];
								echo "</td>";
								echo "<td>";
								echo $move2['name'];
								echo "</td>";
								echo "</tr>";
								echo "<td>";
								echo $move3['name'];
								echo "</td>";
								echo "<td>";
								echo $move4['name'];
								echo "</td>";
								echo "</tr>";


								
								echo "</table>";
								
							}
						?>
					</li>
<?php include 'include/footer.php'; ?>