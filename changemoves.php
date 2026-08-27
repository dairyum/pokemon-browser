<?php include 'include/top_header.php'; ?>
<li class="header">Change Moves</li>
<li class="main">
	<table>
		<tr>
			<td>
				<img src="images/avatars/256.png"><br>
				Here you may switch your pokemon moves,You may equip the strongest moves and head into battle! <br>
				<small>(Notice: This only equips to the pokemon in roster 1.)</small>
				<br>
			</td>
		</tr>
	</table>

<?php
	if(isset($_POST['change'])) {
		$old_move = mysqli_real_escape_string($conn,$_POST['move']);
		$new_move = mysqli_real_escape_string($conn,$_POST['bm']);
		$cost = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = $new_move"));
		$move_cost = $cost['pp'];
		if($money < $move_cost) {
			echo "You Don't have enought money to buy the move";
		} else {
		if($old_move == 1) {
			mysqli_query($conn,"UPDATE users SET money = money - $move_cost WHERE id = $id");
			mysqli_query($conn,"UPDATE pokemon SET move_slot_1 = $new_move WHERE owner_id = $id AND slot = 1");
		} elseif($old_move == 2) {
			mysqli_query($conn,"UPDATE users SET money = money - $move_cost WHERE id = $id");
			mysqli_query($conn,"UPDATE pokemon SET move_slot_2 = $new_move WHERE owner_id = $id AND slot = 1");
		} elseif($old_move == 3) {
			mysqli_query($conn,"UPDATE users SET money = money - $move_cost WHERE id = $id");
			mysqli_query($conn,"UPDATE pokemon SET move_slot_3 = $new_move WHERE owner_id = $id AND slot = 1");
		} elseif($old_move == 4) {
			mysqli_query($conn,"UPDATE users SET money = money - $move_cost WHERE id = $id");
			mysqli_query($conn,"UPDATE pokemon SET move_slot_4 = $new_move WHERE owner_id = $id AND slot = 1");
		}
		echo "Move have been change successfully";
		echo "<p>You now have $".$money."!</p>";
		}
	} else {
	}
	$get_poke = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1"));
	$type = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = {$get_poke['type']}"));
	$dex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = {$get_poke['pokedex_id']}"));
	$move1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$get_poke['move_slot_1']}"));
	$move2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$get_poke['move_slot_2']}"));
	$move3 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$get_poke['move_slot_3']}"));
	$move4 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$get_poke['move_slot_4']}"));
?>
	<table>
	<tr>
		<td rowspan = 4 style='width: 300px;'>
			<img src="images/Pokemon/<?php echo $type['name']; ?>/<?php echo $dex['name']; ?>.png">
<?php if($type['name'] == "Normal") { $tt = ''; } else { $tt = $type['name']; } ?>
			<p><a href='pokemon.php?id=<?php echo $get_poke['id']; ?>'><?php echo $tt; ?><?php echo $dex['name']; ?></a></p>
<p>
<?php
$poke_type = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '".$get_poke['pokedex_id']."'"));
if($poke_type['type2'] == '') {
	echo "<img src='images/types/".$poke_type['type1'].".gif'>";
} else {
	echo "<img src='images/types/".$poke_type['type1'].".gif'>";
	echo " ";
	echo "<img src='images/types/".$poke_type['type2'].".gif'>";
}
?>
</p>
			<p><b>Level :</b> <?php echo $get_poke['level']; ?></p>
		</td>
		<form action="<?php $_SERVER['PHP_SELF']; ?>" method=post>
			<td style='text-align: left;'><input type="radio" name="move" value="1"><?php echo $move1['name']; ?></td>
			</tr><tr>
			<td style='text-align: left;'><input type="radio" name="move" value="2"><?php echo $move2['name']; ?></td>
			</tr><tr>
			<td style='text-align: left;'><input type="radio" name="move" value="3"><?php echo $move3['name']; ?></td>
			</tr><tr>
			<td style='text-align: left;'><input type="radio" name="move" value="4"><?php echo $move4['name']; ?></td>
			</tr>
		</table>
		<table>
			<tr>
				<th></th>
				<th>Move Name</th>
				<th>Type</th>
				<th>Power</th>
				<th>Cost</th>
			</tr>
		<?php
			$query = mysqli_query($conn,"SELECT * FROM moves ORDER BY power ASC");
			while($move = mysqli_fetch_array($query)) {
				echo "<tr>";
				echo "<td>";
				echo '<input type="radio" name="bm" value="'.$move['id'].'">';
				echo "</td>";
				echo "<td>";
				echo $move['name'];
				echo "</td>";
				echo "<td>";
				echo "<img src='images/types/".$move['type'].".gif'>";
				echo "</td>";
				echo "<td>";
				echo $move['power'];
				echo "</td>";
				echo "<td>";
				echo number_format($move['pp']);
				echo "</td>";
				echo "</tr>";
			}
		?>
		</table>
		
		
		
					<input type=submit name=change value=Change class=button>
		</form>
</li>


<?php include 'include/footer.php'; ?>