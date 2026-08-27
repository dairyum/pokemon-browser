<?php
include('include/top_header.php');
?>
					<li class="header"> Item Shop </li>
					<li class="main">
					<?php
						if(isset($_POST['buy'])) {
							$pokeball = mysqli_real_escape_string($conn,$_POST['Pokeball']);
							$greatball = mysqli_real_escape_string($conn,$_POST['Greatball']);
							if($pokeball != 0) {
								$cost = 100;
							} elseif($gratball != 0) {
								$cost = 1000;
							}
							if($money >= $cost) {
								echo "nub!";
							} else {
								echo "Not enough money!";
							}
						}
						echo '<form action=itemshop.php method=post>';
						echo "<table>";
						echo "<tr>";
						echo "<th>Item image</th>";
						echo "<th> Item Name </th>";
						echo "<th> Price </th>";
						echo "<th> Amount</th>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>";
						echo "<img src=images/items/pokeball.png>";
						echo "</td>";
						echo "<td> PokeBall</td>";
						echo "<td> $100 </td>";
						echo "<td>";
						echo ('<select name="Pokeball">');											                                                                                 					
						echo ('<option value="0">None</option>');
						echo ('<option value="1">1</option>');
						echo ('<option value="10">10</option>');
						echo ('<option value="20">20</option>');
						echo ('</select>');
						echo "</td>";
						echo "</tr>";
						echo "<tr>";
						echo "<td>";
						echo "<img src=images/items/greatball.png>";
						echo "</td>";
						echo "<td> GreatBall </td>";
						echo "<td> $1,000 </td>";
						echo "<td>";
						echo ('<select name="Greatball">');											                                                                                 					
						echo ('<option value="0">None</option>');
						echo ('<option value="1">1</option>');
						echo ('<option value="10">10</option>');
						echo ('<option value="20">20</option>');
						echo ('</select>');
						echo "</td>";
						echo "</tr>";
						
?>
</table>
<input type=submit name=buy value=Purchase>
</form>
	</li>
<?php
include('include/footer.php');
?>