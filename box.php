<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Your Box </li>
					<li class="main">
						<?php
							if(isset($_POST['Yes'])) {
								$poke_id = $_SESSION['poke_id'];
								echo "Pokemon have been success fully released in to the wild!";	
								mysqli_query($conn,"DELETE FROM pokemon WHERE id = $poke_id");
							}
							if(isset($_POST['release'])) {
								$poke_id = mysqli_real_escape_string($conn,$_POST['Poke_id']);
								$n = mysqli_query($conn,"SELECT * FROM pokemon WHERE id = '$poke_id' AND owner_id = '$id' AND slot = '7'")or die(mysqli_error($conn));
								$num = mysqli_num_rows($n);
								if($num == 1) {
									$poke = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE id = $poke_id"));
									$dex_poke = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$poke['pokedex_id'].""));
									$type_num = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$poke[	'type'].""));
									echo "Are You sure You want to release:";	
									echo "<table>";
									echo "<td>";
									echo "<img src='images/Pokemon/".$type_num['name']."/".$dex_poke['name'].".png'>";
									echo "<p>".$type_num['name']." ".$dex_poke['name']."</p>";
									echo "<p>Level:".$poke['level']."</p>";
									echo "<p>Exp:".$poke['experience']."</p>"; 
									echo "<p>Gender:".$poke['gender']."</p>";
									echo "</td>";
									echo "</table>";
									echo '<form method="POST">';
									$_SESSION['poke_id'] = $poke_id;
									echo '<input type="submit" name="Yes" value="Yes!" class="button">';
									echo '</form>';
								} else {
									echo "That Pokemon Does not exist or It don't belong to you or it is in your party";
								}
							}
							echo "<table>";
							echo "<tr>";
							echo "<th>Sprite</th>";
							echo "<th>Name</th>";
							echo "<th>Lvl</th>";
							echo "<th>Experience</th>";
							echo "<th>Release</th>";
							$boxed_poke = mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id");
							while ($box = mysqli_fetch_array($boxed_poke)) {
								$n = mysqli_query($conn,"SELECT * FROM types WHERE id = ".$box['type']."");
								$type = mysqli_fetch_array($n);
								$poketype = $type["name"];
								$name = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$box["pokedex_id"]));
								$pokename = $name["name"];
								echo "<tr>";
								echo "<td>";
								echo ('<img src="images/Pokemon/'.$poketype.'/'.$pokename.'.png">');
								echo "</td>";
								echo "<td><a href=pokemon.php?id=".$box['id'].">";
								if($poketype == "Normal") {
									echo $pokename;
								} else {
									echo $poketype;
									echo $pokename;
								}
								echo "</a></td>";	
								echo "<td>";
								echo number_format($box['level']);
								echo "</td>";
								echo "<td>";
								echo number_format($box['experience']);
								echo "</td>";	
								echo "<td>";
								echo '<form method="POST">';
								echo '<input type="hidden" name="Poke_id" value="'.$box['id'].'">';
								echo '<input type="submit" name="release" value="Release Pokemon!" class="button">';
								echo '</form>';
								echo "</td>";
								echo "</tr>";
							}
							echo "</table>";
						?>

					</li>
<?php include 'include/footer.php'; ?>