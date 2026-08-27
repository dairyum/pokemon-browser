<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
<li class="header"> Your Box </li>
<li class="main">
 <table width="100%"><tr><td class="header"><b>Sell Pokemon<br></b></td></tr>
<br />
 
<tr><td class="into"> <img src = images/avatars/99.png /> <br> This is the place where you cans sell your pokemon onto the market where all the local trainers can purchase! Simply choose your pokemon and put your price! If you wish to see your pokemon in the market Click <a href="http://pprpg.com/buy.php"><bold>Here</bold></a> <br> -
<tr><td class="into"> 

</td></tr></table>

					
								<?php
									if(isset($_POST["Sell"])) {
									$pok = $_POST["id"];
									$price = $_POST["price"];
									$rod = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE id = $pok"));
									if ($rod['owner_id'] != $id) {
										echo "This pokemon does not belonge to you";
									} else {
										if($price >= 20000000000001) {
											echo "The max selling price is $2,000,000,000,000.<br/>";
										} else {
											echo "You have sold ".$rod['nickname']." for $".number_format($price).".<br/>";	
											mysqli_query($conn,"UPDATE pokemon SET status = 3 AND price = $price WHERE id = $pok");
											if($_POST["private"] == "") {
												$private = $_POST["private"];
												mysqli_query($conn,"UPDATE pokemon SET status = 3 AND price = $price AND private = $private WHERE id = $pok");
											} else {
												$private = $_POST["private"];
												mysqli_query($conn,"UPDATE pokemon SET private = $private WHERE id = $pok");	
											}
												mysqli_query($conn,"UPDATE pokemon SET status= 3 WHERE id = $pok");
												mysqli_query($conn,"UPDATE pokemon SET price = $price WHERE id = $pok");
											}
										}
									}
									echo '<table><tr>';
									echo '<form action="" method="post">';
									echo "Pokemon Name:";
									echo '<select name="id" id="pokemon">';
									$query = mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 7 AND status = '1'");
									while($info = mysqli_fetch_assoc($query)) {
										$dexname = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = {$info['pokedex_id']}"));
										echo '<option value="'.$info['id'].'">';
										if($info['type'] == 1) {
											$name = $dexname['name'];
										} else {
											$type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM types WHERE id = {$info['type']}"));
											$name = (''.$type['name'].''.$dexname['name'].'');
										}
										echo''.$name.'level:'.$info["level"].'('.$info['Gender'].') </option>';
									}
									echo '</select><br/>';
									echo '<td>Price:</td><td><input type="text" name="price"></td></tr>';
									echo '<tr><td>Private Sale ID:</td><td><input type="text" name="private"></td></tr>';
									echo "</table>";
									echo '<input class="button" type="submit" name="Sell" value="Sell pokemon">';
									
								?>
<li class='fheader'><b>5 Recently Pokemon Sold</b></li>
<p>
 <table width="100%">
            <tr>
                    <th>Username</th>
                    <th>Pokemon icon </th>
                    <th>Price</th>
                    <th>Purchased on: </th>
                    <th>&nbsp;</th>
            </tr>
</td>
</table>
<p>
<p>
<p>
<p>
<p>
							<br/>
						</center>

<?php include 'include/footer.php'; ?>