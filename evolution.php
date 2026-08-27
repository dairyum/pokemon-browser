<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
<li class='header'>Evolution</li>
<li class="main">
     <table>
 
    
    <tr><td class="into"><img src="images/avatars/3.png"><br>
Welcome to the Evolution Center,Here you may evolve your pokemon depending on level,Some pokemon require happiness and to obtain happiness continue to train them!

    <br>
    </td></tr></table>

<br>
<br>


<?php
	if(isset($_POST['evolve'])) {
		$fetch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = '$id' AND slot = '1'"));
		$num = mysqli_query($conn,"SELECT * FROM evolution WHERE pid = '{$fetch['pokedex_id']}'");
		$evolution = mysqli_fetch_array($num);
		$num1 = mysqli_num_rows($num);
		if($num1 == 1) {
			if($fetch['level'] >= $evolution['elevel'] AND $fetch['hapiness'] >= $evolution['happiness'] AND $fetch['item'] == $evolution['item']) {
				$update = mysqli_query($conn,"UPDATE pokemon SET pokedex_id = {$_GET['id']} WHERE owner_id = $id AND slot = 1");
				$pokee = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = '$id' AND slot = '1'"));
				$type11 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = {$pokee['type']}"));
				$Type = $type11['name'];
				$pokedex = $_GET['id'];
				$level = $pokee['level'];
				include ('include/stats.php');
				$name = mysqli_query($conn,"UPDATE pokemon SET nickname = {$_GET['name']} WHERE owner_id = $id AND slot = 1");
				$uattack = mysqli_query($conn,"UPDATE pokemon SET attack = $attack WHERE owner_id = $id AND slot = 1");
				$udefense = mysqli_query($conn,"UPDATE pokemon SET defense = $defence WHERE owner_id = $id AND slot = 1");
				$uhp = mysqli_query($conn,"UPDATE pokemon SET hp = $hp WHERE owner_id = $id AND slot = 1");
				$uspdefence = mysqli_query($conn,"UPDATE pokemon SET spdeffense = $SpDefence WHERE owner_id = $id AND slot = 1");
				$uspattack = mysqli_query($conn,"UPDATE pokemon SET spattack = $SpAttack WHERE owner_id = $id AND slot = 1");
				$uspeed = mysqli_query($conn,"UPDATE pokemon SET speed = $speed WHERE owner_id = $id AND slot = 1");
				echo "Your pokemon has evolved into {$_GET['name']}";
			} else {
				echo "You did not reach the requirment to evolve you'r pokemon!";
			}
		} else {
			echo "You pokemon cannot evolve!";
		}
	}
	$fetch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = '$id' AND slot = '1'"));
	$dex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '".$fetch['pokedex_id']."'"));
	$fetch_type = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = '".$fetch['type']."'"));
	$move1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$fetch['move_slot_1']}"));
	$move2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$fetch['move_slot_2']}"));
	$move3 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$fetch['move_slot_3']}"));
	$move4 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = {$fetch['move_slot_4']}"));
	$slot_item = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM items WHERE id = ".$fetch['item'].""));
	if($fetch_type['name'] = "Normal") {
		$type = '';
	} else {
		$type = $fetch_type['name'];
	}
	echo "<table>";
	echo "<tr>";
	echo "<th colspan= 4>".$type."".$dex['name']."</th>";
	echo "</tr><tr>";
	echo "<td rowspan='3'>";
	echo "<p><img src='images/Pokemon/".$fetch_type['name']."/".$dex['name'].".png'></p>";
	if($dex['type2'] == '') {
		echo "<img src='images/types/".$dex['type1'].".gif'>";
	} else {
		echo "<img src='images/types/".$dex['type1'].".gif'>";
		echo " ";
		echo "<img src='images/types/".$dex['type2'].".gif'>";
	}
	echo "</td>";
	echo "<td> <b>Level: </b>".$fetch['level']."</td>";
	echo "</tr><tr>";
	echo "<td> <b>Hapiness: </b>".$fetch['hapiness']."</td>";
	echo "</tr><tr>";
	echo "<td> <b>Item: </b>".$slot_item['name']."</td>";
	echo "</tr>";
	echo "</table>";
	$num = mysqli_query($conn,"SELECT * FROM evolution WHERE pid = '{$fetch['pokedex_id']}'")or die(mysqli_error($conn));
	$total = mysqli_num_rows($num);
	if($total == 0) {
		echo "This pokemon has no evolution";
	} else {
		while($evolution = mysqli_fetch_array($num)) {
			$evolvedex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$evolution['epid'].""));
			$eitem = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM items WHERE id = ".$fetch['item'].""));
			echo "<table style='margin-top: 10px;'>";
			echo "<tr>";
			echo "<th colspan=3>Evolves to ".$type."".$evolution['ename']."</th>";
			echo "</tr>";
			echo "</tr>";
			echo "</table>";
			echo "<table>";	
			echo "<tr>";
			echo "<td rowspan='4' colspan=3>";
			echo "<p><img src='images/Pokemon/".$fetch_type['name']."/".$evolvedex['name'].".png'></p>";
			if($evolvedex['type2'] == '') {
				echo "<img src='images/types/".$evolvedex['type1'].".gif'>";
			} else {
				echo "<img src='images/types/".$evolvedex['type1'].".gif'>";
				echo " ";
				echo "<img src='images/types/".$evolvedex['type2'].".gif'>";
			}
			echo "</td>";
			echo "<th>Requirements</th>";
			echo "</tr><tr>";
			echo "<td colspan=2> <b>Level: </b>".$evolution['elevel']."</td>";
			echo "</tr><tr>";
			if($evolution['happiness'] == 0) {
				$happ = "None";
			} else {
				$happ = $evolution['happiness'];
			}
			echo "<td colspan=2> <b>Hapiness: </b>".$happ."</td>";
			echo "</tr><tr>";
			echo "<td colspan=2> <b>Item: </b>".$eitem['name']."</td>";
			echo "</tr><tr>";
			echo "</tr>";
			echo "</table>";
			if($fetch['level'] >= $evolution['elevel'] AND $fetch['hapiness'] >= $evolution['happiness'] AND $fetch['item'] == $evolution['item']) {
				echo '
					<form action="evolution.php?id='.$evolution['epid'].'&name='.$evolution['ename'].'" method="post">
					<input type="submit" value="Evolve" name="evolve" class="button">
					</form>
				';
			} else {
				echo "Requirement not reached!";
			}
		}
	}
?>


<?php include('include/footer.php');
?>	