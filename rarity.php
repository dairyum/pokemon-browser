<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
<li class="header">Rarity List</li>
<li class="main">
		 <table width="100%"><tr><td class="header"><b>Pokemon Rarity<br></b></td></tr>
<br />
 
<tr><td class="into"><p><img src="images/avatars/9.png"></p>
		<p>Welcome to the Rarity List! This will tell you about how many of each Pokemon is in the game and what types there are.<br>
		------
		<p><strong>*</strong>Click on a Pokemon Name below.</p>

    <form name="jump1">
    <select name="id" id="pokemon" OnChange="location.href=jump1.pokemon.options[selectedIndex].value">
    <option value=rarity.php>None</option>
    >
    <?php
    $ta = mysqli_query($conn,"SELECT * FROM pokedex ORDER BY id ASC");
    while($choices = mysqli_fetch_assoc($ta)) {
    echo "  <option value=rarity.php?id=";
    echo $choices['id'];
    echo ">";
    echo $choices['name'];
    echo "</option>";
    }
    ?>
    </select>
    </form>
</td></tr></table>
</center> 
    <?php
    if(isset($_GET['id'])) {
   	 $tail = mysqli_real_escape_string($conn,$_GET['id']);
    } else {
    	$tail = 1;
    }
    if(is_numeric($tail)){
    $check1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail"));
    $check2 = mysqli_fetch_array(mysqli_query($conn,"SELECT name FROM pokedex WHERE id = $tail"));
    echo "You have chosen to look at the rarity of ";
    echo $check2['name'];
    echo "<br>";
    echo "There are a total of ";
    echo $check1;
    echo " in the game currently<br><br>";
    echo "<table>";
    echo "<tr>";
    echo "<th>".$check2['name']."</th>";
    echo "</tr>";
    echo '<td><img src="images/Pokemon/Normal/'.$check2['name'].'.png" />';
    echo "<table>";
    echo "<tr>";
    echo "<th>Male</th><th>Female</th><th>Genderless</th><th>(?)</th><th>Total</th>";
    echo "</tr>";
    $a1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail AND type=1"));
    $ma1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '1' AND gender = 'Male'"));
    $fa1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '1' AND gender = 'Female'"));
    $ga1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '1' AND gender = 'Genderless'"));
    $ua1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '1' AND gender = '(?)'"));
    echo "<td>".$ma1."</td><td>".$fa1."</td><td>".$ga1."</td><td>".$ua1."</td><td>".$a1."</td>";
    echo "</tr>";
    echo "</table>";
    echo "</tr>";
    echo "<tr>";
    echo "<th>Shiny".$check2['name']."</th>";
    echo "</tr>";
    echo '<td><img src="images/Pokemon/Shiny/'.$check2['name'].'.png" />';
    echo "<table>";
    echo "<tr>";
    echo "<th>Male</th><th>Female</th><th>Genderless</th><th>(?)</th><th>Total</th>";
    echo "</tr>";
    $a2 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail AND type = 2"));
    $ma2 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '2' AND gender = 'Male'"));
    $fa2 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '2' AND gender = 'Female'"));
    $ga2 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '2' AND gender = 'Genderless'"));
    $ua2 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '2' AND gender = '(?)'"));
    echo "<td>".$ma2."</td><td>".$fa2."</td><td>".$ga2."</td><td>".$ua2."</td><td>".$a2."</td>";
    echo "</tr>";
    echo "</table>";
    echo "</tr>";
    echo "<tr>";
    echo "<th>Orange".$check2['name']."</th>";
    echo "</tr>";
    echo '<td><img src="images/Pokemon/Orange/'.$check2['name'].'.png" />';
    echo "<table>";
    echo "<tr>";
    echo "<th>Male</th><th>Female</th><th>Genderless</th><th>(?)</th><th>Total</th>";
    echo "</tr>";
    $a3 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail AND type = 3"));
    $ma3 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '3' AND gender = 'Male'"));
    $fa3 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '3' AND gender = 'Female'"));
    $ga3 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '3' AND gender = 'Genderless'"));
    $ua3 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '3' AND gender = '(?)'"));
    echo "<td>".$ma3."</td><td>".$fa3."</td><td>".$ga3."</td><td>".$ua3."</td><td>".$a3."</td>";
    echo "</tr>";
    echo "</table>";
    echo "</tr>";
    echo "<tr>";
    echo "<th>Golden".$check2['name']."</th>";
    echo "</tr>";
    echo '<td><img src="images/Pokemon/Golden/'.$check2['name'].'.gif" />';
    echo "<table>";
    echo "<tr>";
    echo "<th>Male</th><th>Female</th><th>Genderless</th><th>(?)</th><th>Total</th>";
    echo "</tr>";
    $a4 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail AND type = 4"));
    $ma4 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '4' AND gender = 'Male'"));
    $fa4 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '4' AND gender = 'Female'"));
    $ga4 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '4' AND gender = 'Genderless'"));
    $ua4 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '4' AND gender = '(?)'"));
    echo "<td>".$ma4."</td><td>".$fa4."</td><td>".$ga4."</td><td>".$ua4."</td><td>".$a4."</td>";
    echo "</tr>";
    echo "</table>";
    echo "</tr>";
    echo "<tr>";
    echo "<th>Yellow".$check2['name']."</th>";
    echo "</tr>";
    echo '<td><img src="images/Pokemon/Yellow/'.$check2['name'].'.png" />';
    echo "<table>";
    echo "<tr>";
    echo "<th>Male</th><th>Female</th><th>Genderless</th><th>(?)</th><th>Total</th>";
    echo "</tr>";
    $a5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail AND type = 5"));
    $ma5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = 'Male'"));
    $fa5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = 'Female'"));
    $ga5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = 'Genderless'"));
    $ua5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = '(?)'"));
    echo "<td>".$ma5."</td><td>".$fa5."</td><td>".$ga5."</td><td>".$ua5."</td><td>".$a5."</td>";
    echo "</tr>";
    echo "</table>";
    echo "</tr>";
	echo "<tr>";
    echo "<th>Red".$check2['name']."</th>";
    echo "</tr>";
    echo '<td><img src="images/Pokemon/Red/'.$check2['name'].'.png" />';
    echo "<table>";
    echo "<tr>";
    echo "<th>Male</th><th>Female</th><th>Genderless</th><th>(?)</th><th>Total</th>";
    echo "</tr>";
    $a5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = $tail AND type = 5"));
    $ma5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = 'Male'"));
    $fa5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = 'Female'"));
    $ga5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = 'Genderless'"));
    $ua5 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE pokedex_id = '$tail' AND type = '5' AND gender = '(?)'"));
    echo "<td>".$ma5."</td><td>".$fa5."</td><td>".$ga5."</td><td>".$ua5."</td><td>".$a5."</td>";
    echo "</tr>";
    echo "</table>";
    echo "</tr>";
    } else {
    	echo "It is not a number!";
    }
    ?>
    </table></table>
</li>

    <?php include 'include/footer.php'; ?>