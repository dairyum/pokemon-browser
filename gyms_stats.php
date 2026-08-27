<?php
include 'include/db.php';
											$Type = 1;
											$level = $_GET['level'];
											$dex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '".$_GET['id']."'"));
											$pokedex = $dex['id'];
											$owner_id = $now['id'];
											include 'include/stats.php';
											echo $dex['name'];
											echo "<br>Attack:";
											echo $attack;
											echo "<br>Def:";
											echo $defence;
											echo "<br>HP:";
											echo $hp;
											echo "<br>Sp.A:";
											echo $SpAttack;
											echo "<br>Sp.D:";
											echo $SpDefence;
											echo "<br>Speed:";
											echo $speed;
											echo "<br>";
?>