<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Pokemon Center </li>
					<li class="main">
						<table>
							<th>
								<form name="jump1">
								<select name="pokedex" OnChange="location.href=jump1.pokedex.options[selectedIndex].value">
										Please Select...
								<?php
									$query = mysqli_query($conn,"SELECT * FROM pokedex ORDER BY id ASC");
									while($info = mysqli_fetch_assoc($query)) {
								?>
										<option value="pokedex.php?id=<?php echo $info["id"] ?>"><?php echo $info["name"] ?> - #<?php echo $info['id']; ?></option>
								<?php
									}
								?>
								</select>
								</form>
							</th>
						</table>
							
						<?php
							$pokedex_id = (int)($_GET['id'] ?? 1);
							$slot1 = db_fetch_one($conn, "SELECT * FROM pokedex WHERE id = ?", [$pokedex_id]);
							if (!$slot1) {
								$slot1 = db_fetch_one($conn, "SELECT * FROM pokedex ORDER BY id ASC LIMIT 1");
								$pokedex_id = (int)($slot1['id'] ?? 1);
							}

							// 1 single aggregated query instead of 6 heavy SELECT * queries
							$type_counts_raw = db_fetch_all($conn, "SELECT type, COUNT(*) as c FROM pokemon WHERE pokedex_id = ? GROUP BY type", [$pokedex_id]);
							$counts = [];
							foreach ($type_counts_raw as $tc) {
								$counts[(int)$tc['type']] = (int)$tc['c'];
							}
							$normal = $counts[1] ?? 0;
							$shiny = $counts[2] ?? 0;
							$Yellow = $counts[3] ?? 0;
							$Golden = $counts[4] ?? 0;
							$Orange = $counts[5] ?? 0;
							$Red = $counts[6] ?? 0;

							echo "<table>";
							echo "<tr>";
								echo "<th>";
									echo e($slot1['name'] ?? '');
									echo " - #";
									echo (int)($slot1['id'] ?? 0);
								echo "</th>";
							echo "</tr>";
							echo "</table>";
							echo "<table>";

echo "<tr>";

echo "<th>";

echo "<strong>Stats</strong>";

echo "</th>";

echo "<th>";

echo "<strong>Pokemon</strong>";

echo "</th>";

echo "<th>";

echo "<strong>Stats</strong>";
 
echo "</th>";

echo "</tr>";

echo "<tr>";

echo "<td>";
echo "<strong>Attack:</strong>";

echo $slot1['attack'];
echo "<br>";

echo "<br>";

echo "<strong>Special Attack:</strong>";

echo $slot1['spattack'];

echo "<br>";

echo "<br>";

echo "<strong>HP:</strong>";

echo $slot1['hp'];

echo "</td>";

echo "<td class='into'>";
?>

<img id="imageToSwap" src="images/Pokemon/Normal/<?php echo $slot1["name"]; ?>.png" />

<br/><br/>

<select id="dd" onChange="swapImage()">

<option value=/images/Pokemon/Normal/<?php echo $slot1["name"]; ?>.png>Normal</option>
<option value=/images/Pokemon/Shiny/<?php echo $slot1["name"]; ?>.png>Shiny</option>
<option value=/images/Pokemon/Yellow/<?php echo $slot1["name"]; ?>.png>Yellow</option>
<option value=/images/Pokemon/Golden/<?php echo $slot1["name"]; ?>.gif>Golden</option>
<option value=/images/Pokemon/Orange/<?php echo $slot1["name"]; ?>.png>Orange</option>
<option value=/images/Pokemon/Red/<?php echo $slot1["name"]; ?>.png>Red</option>







</select>

<script type="text/javascript">
function swapImage(){
	var image = document.getElementById("imageToSwap");
	var dropd = document.getElementById("dd");
	image.src = dropd.value;	
};
</script>
<?php

echo "<img src='images/icons/Normal/".($slot1["id"] < 10 ? "00" : Null ).($slot1["id"] < 100 && $slot1["id"] >= 10 ? "0" : Null ).$slot1['id'].".gif'>";

echo "<br><br>";
if($slot1['type2'] == '') {
	echo "<img src='images/types/".$slot1['type1'].".gif'>";
} else {
	echo "<img src='images/types/".$slot1['type1'].".gif'>";
	echo " ";
	echo "<img src='images/types/".$slot1['type2'].".gif'>";
}
echo "</td>";

echo "<td>";

echo "<strong>Defence:</strong>";

echo $slot1['def'];

echo "<br>";

echo "<br>";

echo "<strong>Special Defense:</strong>";

echo $slot1['spdef'];

echo "<br>";

echo "<br>";

echo "<strong>Speed:</strong>";

echo $slot1['speed'];

echo "</td>";

echo "<tr/>";

echo "</table>";

echo "<table>";

echo "<tr>";

echo "<th>";

echo "<strong>Evolution:</strong>";

echo "</th>";

echo "</tr>";
?>
<?php
$rawr = mysqli_query($conn,"SELECT * FROM evolution WHERE pid = {$slot1["id"]}");
if($rawr != true)
{
echo "<tr><td class=into>";
echo "This pokemon does not have any evolutions";
echo "</td></tr>";
}
else
{
while($ass = mysqli_fetch_assoc($rawr))
{
echo "<tr><td>";
echo "<table><tr><td>";
echo "<img src=images/Pokemon/Normal/";
echo $ass["name"];
echo ".png>";
echo "</td><td>Level</td><td>";
echo "<img src=images/Pokemon/Normal/";
echo $ass["ename"];
echo ".png>";
echo "</td></tr><tr>";
echo "<td>".$ass["name"]."</td><td>{$ass["elevel"]}</td><td>".$ass["ename"]."";
echo "</td></tr></table>";
echo "</td></tr>";
}
}
?>
<?php
echo "</table>";
$normal = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$pokedex_id' AND type = '1' AND owner_id = '$id'"));
$shiny = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$pokedex_id' AND type = '2' AND owner_id = '$id'"));
$Yellow = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$pokedex_id' AND type = '5' AND owner_id = '$id'"));
$Golden = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$pokedex_id' AND type = '4' AND owner_id = '$id'"));
$Orange = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$pokedex_id' AND type = '3' AND owner_id = '$id'"));
$Red = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$pokedex_id' AND type = '6' AND owner_id = '$id'"));
echo "<table>";
echo "<tr>";
echo "<th>";
echo "<b>Normal</b>";
echo "</th><th>";
echo "<b>Shiny</b>";
echo "</th><th>";
echo "<b>Red</b>";
echo "</th><th>";
echo "<b>Golden</b>";
echo "</th><th>";
echo "<b>Orange</b>";
echo "</th></tr>";
echo "<b>Yellow</b>";
echo "</th></tr>";
echo "<tr><td>";
if($normal == 0) {
	echo "<img src='images/items/empty-pokeball.png'>";
} else {
	echo "<img src='images/items/pokeball.png'>";
}
echo "</td>";
echo "<td>";
if($shiny == 0) {
	echo "<img src='images/items/empty-pokeball.png'>";
} else {
	echo "<img src='images/items/pokeball.png'>";
}
echo "</td>";
echo "<td>";
if($Red == 0) {
	echo "<img src='images/items/empty-pokeball.png'>";
} else {
	echo "<img src='images/items/pokeball.png'>";
}
echo "</td>";
echo "<td>";
if($Golden == 0) {
	echo "<img src='images/items/empty-pokeball.png'>";
} else {
	echo "<img src='images/items/pokeball.png'>";
}
echo "</td>";
echo "<td>";
if($Orange == 0) {
	echo "<img src='images/items/empty-pokeball.png'>";
} else {
	echo "<img src='images/items/pokeball.png'>";
}
echo "</td>";
echo "</tr>";
?>
</table>
</li>
<?php include 'include/footer.php'; ?>