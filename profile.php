<?php 
	include 'include/top_header.php';
	$page = "Profile";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Profile </li>
					<li class="main">
						<script>
							function toggle(){
								var toggle = document.getElementById('toggle')
								if (toggle.style.display == 'none') {
									toggle.style.display = 'block'
								} else {
									toggle.style.display = 'none'
								}
							}
							function showbox(){
								if(document.getElementById('showbox').style.display != "none"){
									document.getElementById('showbox').style.display = "none";
									document.getElementById('showhide').value = "Show User Box";
								}else{
									document.getElementById('showbox').style.display = "";
									document.getElementById('showhide').value = "Hide User Box";
								}
							}
						</script>
							<br>
							<?php
								$profileid = $_GET['id'];
								$fetch = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users WHERE id = $profileid"));
								if($fetch == 1) {
									$user_id = mysqli_real_escape_string($conn,$_GET['id']);
									$get = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id = $user_id"));
									if($get['rank'] == 6) {
										echo "<b style='font-size:15pt; color:red;'>This Account is Banned!</b>";
									}
									$slots = array();
									for($i = 1; $i <= 6; $i++) {
										$slots[$i] = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $user_id AND slot = $i"));
										if($slots[$i]) {
											$type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$slots[$i]['type']));
											$slots[$i]["type"] = $type["name"];
											$name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$slots[$i]["pokedex_id"]));
											$slots[$i]["name"] = $name["name"];
										} else {
											$slots[$i] = "Empty";
										}
									}
									echo ('<table>');
									echo ('<tr>');
    									echo ('<th colspan=2>');
									if($get['rank'] == 6) {
										$colour = "grey";
									} elseif($get['rank'] == 4) {
										$colour = "red";
									} elseif($get['rank'] == 3) {
										$colour = "blue";
									} elseif($get['rank'] == 2) {
										$colour = "purple";
									} elseif($get['rank'] == 1) {
										$colour = "black";
									}
									echo '<b style="color:'.$colour.'">';
									echo $get["username"];
									echo "</b>  -  #";
									echo $get["id"];
									echo ('</th>');
									echo ('</tr>');
									echo ('<tr>');
									echo ('<td colspan=2>');
									echo '<img src="images/avatars/'.$get['avatar'].'.png">';
									echo '<table style="width: 190px; height: 25px;"><td><p>';
									echo '<img src="images/Userbars/'.$get['rank'].'.png">';
									echo '</td></table></p>';
									$af = time();
									$secondsago = $af-$get["last_active"];
									if($secondsago <= 600) {
										echo "<font style='color:green;'>Online</font>";
									} else {
										echo "<font style='color:red;'>Offline</font>";
									}
									echo "<br>";
									echo "Last seen:";
									if($secondsago >= 60 && $secondsago <= 3600) {
										$last_active = floor($secondsago/60);
										echo $last_active;
										echo " minute(s) ago!";
									} elseif($secondsago <= 60) {
										echo $secondsago;
										echo " second(s) ago!";
									} elseif($secondsago >= 3600 && $secondsago <= 86400) {
										$last_active = floor($secondsago/3600);
										echo $last_active;
										echo " hour(s) ago!";
									} elseif($secondsago >= 86400 && $secondsago <= 518400) {
										$last_active = floor($secondsago/86400);
										echo $last_active;
										echo " day(s) ago!";
									} elseif($secondsago <= 604800 && $secondsago >= 518400) {
										$last_active = floor($secondsago/604800);
										echo $last_active;
										echo " week(s) ago!";
									}
									echo ('</td>');
									echo ('</tr>');
									echo ('<tr>');
									echo "<tr>";
									echo "<td style='width:50%;'><a href='message.php?id=".$profileid."'>Message this user</a></td>";
									echo "<td><a href='report.php?p=".$profileid."'>Report This User</a></td>";
									echo "</tr><tr>";
									echo "<td><a href='trading.php?p=".$profileid."'>Create a trade to 
this user</a></td>";
									echo "<td><a href='battle.php?type=trainer&id=".$profileid."'>Battle This user</a></td>";
									echo "</tr><tr>";
									echo "<td><a href='sendpokemon.php'>Send Pokemon to this user</a></td>";
									echo "<td><a href='sendmoney.php'>Send Money</a></td>";
									echo "</tr><tr>";
									echo ("<td colspan=2>Player Information<a href='javascript: toggle()'> (Hide/Show)</a>");
									echo ("<div id='toggle' style='display: none;'>");
									echo ('<table style="width:100%;">');
									echo ('<tr><td>Trainer lvl: ');
									echo number_format($get["level"]);
									echo ('</td>');
									echo ('<td>Trainer exp: ');
									echo number_format($get["experience"]);
									echo ('</td></tr>');
									echo ('<tr><td>Money: $');
									echo number_format($get["money"]);
									echo ('</td>');
									echo ('<td>Minigame Points: ');
									echo number_format($get["mg_coins"]);
									echo ('</td></tr>');
									echo ('<tr><td colspan =2>Total Pokemon: ');
									$total_poke = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $profileid"));
									echo number_format($total_poke);
									echo ('</td></tr>');
									if ($rank2 == 4 OR $rank2 == 3) {
										echo ('<tr><td>IP ADDRESS: ');
										echo ($get["ip"]);
										echo ('</td>');
										echo ('<td>EMAIL ADDRESS: ');
										echo ($get["email"]);			
										echo ('</td></tr>');
									}
									echo ('</table>');
									echo ('</div>');
									echo ('</td>');
									echo ('</tr>');
									echo ('<table style="margin-top:8px;">');
								 	echo ('<tr>');
									echo ('<th colspan=3>Team</td>');
									echo ('</tr>');
									echo ('<tr>');
									for($i = 1; $i <= 3; $i++) {
										if($slots[$i] != "Empty") {
											echo ('<td>');
											$type = $slots[$i]["type"];
											echo ('<img src="images/Pokemon/'.$type.'/'.$slots[$i]['name'].'.png"><br/>');
											echo "<a href='pokemon.php?id=".$slots[$i]['id']."' target='_blank'>";
											$poketype = $slots[$i]["type"];
											$pokename = $slots[$i]["name"];
											if($poketype == "Normal") {
												echo $pokename;
											} else {
												echo $poketype;
												echo $pokename;
											}
											echo "</a>";
											echo ('<br />');
											echo ('<b>Level:</b>');
											echo number_format($slots[$i]["level"]);
											echo ('<br/>');
											echo ('<b>Exp:</b>');
											echo number_format($slots[$i]["experience"]);
											echo ('<br/>');
											echo ('<b>Gender:</b> ');
											echo $slots[$i]["gender"];
											echo ('<br/>');
											echo ('</td>');
										} else {
											echo ('<td>');
											echo ('<img src="images/Pokemon/Normal/0.png"><br/>');
											echo ('Empty Slot<br/>');
											echo ('<b>Level:</b> 0<br/>');
											echo ('<b>Exp:</b> 0<br/>');
											echo ('<b>Gender:</b> (?)<br/>');
											echo ('</td>');
										}
									}
									echo ('</tr>');
									echo "<tr>";
									for($i = 4; $i <= 6; $i++) {
										if($slots[$i] != "Empty") {
											echo ('<td>');
											$type = $slots[$i]["type"];
											echo ('<img src="images/Pokemon/'.$type.'/'.$slots[$i]['name'].'.png"><br/>');
											echo "<a href='pokemon.php?id=".$slots[$i]['id']."' target='_blank'>";
											$poketype = $slots[$i]["type"];
											$pokename = $slots[$i]["name"];
											if($poketype == "Normal") {
												echo $pokename;
											} else {
												echo $poketype;
												echo $pokename;
											}
											echo "</a>";
											echo ('<br/>');
											echo ('<b>Level:</b> ');
											echo number_format($slots[$i]["level"]);
											echo ('<br/>');
											echo ('<b>Exp:</b> ');
											echo number_format($slots[$i]["experience"]);
											echo ('<br/>');
											echo ('<b>Gender:</b> ');
											echo $slots[$i]["gender"];
											echo ('<br/>');
											echo ('</td>');
										} else {
											echo ('<td>');
											echo ('<img src="images/Pokemon/Normal/0.png"><br/>');
											echo ('Empty Slot<br/>');
											echo ('<b>Level:</b> 0<br/>');
											echo ('<b>Exp:</b> 0<br/>');
											echo ('<b>Gender:</b> (?)<br/>');
											echo ('</td>');
										}
									}
									echo ('</tr>');
									echo ('</table>');
									echo ('<table>');
									echo ('<tr>');
									echo ('<th>Signature</th>');
									echo ('</tr>');
									echo ('<tr>');
									echo ('<td>');
									$text = $get['signature'];
									echo bb($text);
									echo ('</td>');
									echo ('</tr>');
									echo ('</table>');
									echo ('<input name="submit" value="Show Userbox" id="showhide" onClick="showbox();" class="button" type="submit" >');
									echo ('<div id="showbox" style="display: none;">');
									echo ('<table>');
									echo ('<tr>');
									echo ('<th>Box</th>');
									echo ('</tr><tr>');
									echo ('<td>');
									$box = mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id='".$profileid."'");
									if (mysqli_num_rows($box) <= 0) {
										echo "The user have no current pokemon stored";
									} else {
										echo ('<table>');
										$count = 0;
										while ($boxed = mysqli_fetch_array($box)) {
											$type1 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$boxed['type']));
											$boxed_dex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$boxed["pokedex_id"].""));
											if($boxed_dex["id"] <= 9) {
												$bid = "00".$boxed_dex["id"]; 
											} elseif($boxed_dex["id"] <= 99) {
												$bid = "0".$boxed_dex["id"]; 
											} elseif($boxed_dex["id"] >= 100) {
												$bid = $boxed_dex["id"];
											}
											if($type1['name'] == "Normal") { 
												$bname = $boxed_dex['nickname']; 
											} else { 
												$bname = "".$type1['name']."".$boxed_dex['nickname'].""; 
											}
											$count++;
											echo '
												<td style="width: 25%;" colspan="4">
												<img src="images/icons/Normal/'.$bid.'.gif"></a><br/>
												'.$bname. '<br/>
												Level: '.number_format($boxed['level']).'<br/>
												Exp: '.number_format($boxed['experience']).'<br/>
												</td>
											';
											$count++;
											if ($count == 8) {
												echo '</tr>';
												$count = 0;
											}
										}
									}
									echo '</tr>';
									echo '</table>';
									echo ('</td></tr>');
									echo ('</table>');
								}
							?>

					</li>
<?php include 'include/footer.php'; ?>