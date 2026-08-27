<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
				<li class="header"> Lottery </li>
				<li class="main">
						<?php
							$poke = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM lotto_poke ORDER BY `ID` DESC"));
							$pokemon = $poke['pokemon'] ?? null;
							echo "<table>";
							echo "<tr>";
							echo "<th>";
							echo "This Weeks lottery Pokemon";
							echo "</th>";
							echo "<th>";
							echo "Last week winner";
							echo "</th>";
							echo "</tr>";
							echo "<tr>";
							echo "<td>";
							if (!empty($pokemon)) {
								echo '<img src="images/Pokemon/Shiny/'.$pokemon.'.png">';
								echo "<p>Shiny".$pokemon."</p>";
							} else {
								echo "<p>No lottery Pokémon available this week.</p>";
							}
							echo "</td>";
							echo "<td>";
							$check = mysqli_query($conn,"SELECT * FROM lotto_logs ORDER BY id DESC LIMIT 1")or die(mysqli_error($conn));
							$winner = mysqli_fetch_array($check);
							if ($winner === null || $winner['username'] == "") {
							 	echo "There was no winner";
							} else {
							$no = mysqli_query($conn,"SELECT * FROM users WHERE username = '".$winner['username']."'")or die(mysqli_error($conn));
							 	$last_win = mysqli_fetch_array($no);
							 	if ($last_win) {
								 	echo "<p><img src='images/avatars/".$last_win['avatar'].".png'></p>";
								 	echo '<a href="profile.php?id='.$last_win['id'].'">'.$last_win['username'].'</a>';
								 	$lotto_won = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '".$winner['poke']."'"));
								 	echo "</p>Won a Shiny".($lotto_won['name'] ?? 'Pokémon')."</p>";
								} else {
								 	echo "<p>The winner's account no longer exists.</p>";
								}
							 }
							echo "</tr>";
							$logs = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM ticket WHERE user_id = $id"));      
							if($logs == 0) {
								echo "<tr>";
								echo "<td colspan=2>";
								if(isset($_POST["ticket"])) {
									if($logs == 0) {
										if($_SESSION['money'] <= 10000) {
											echo ("You don't have enought money to buy the ticket");
										} else {
											$buy_ticket = mysqli_query($conn,"INSERT INTO ticket (username, user_id) VALUES ('".$_SESSION['user']."', '$id')");
											$_SESSION['money'] -= 10000;
											$pay = mysqli_query($conn,"UPDATE users SET money = ".$_SESSION['money']." WHERE id = $id");
											echo "You have bought a ticket for the lottery for $10,000";
										}
									} else {
										echo "<b>You have already bought the ticket.</b>";        
									}
								}
								echo '<form action=lottery.php method=post>';
								echo '<input type="submit" name="ticket" value="Buy Ticket" class="button">';
								echo '</form>';
							} else {
								echo "<b>You have already bought the ticket.</b>";
							}
							echo "</td>";
							echo "</tr>";
							echo "<tr>";
							echo "<td colspan=2>";
							$numTickets = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM ticket"));
							echo 'Total ticket bought this week:'.$numTickets . '<br />';
							echo "</td>";
							echo "</tr>";
							echo "</table>";
							$secs = time();
							function secsToTimeAmountArray($secs) {
								if ($secs <= 0) { return array('-'); }
								$seconds = array(
									'days'    => 86400,
									'hours'   =>  3600,
									'minutes' =>    60,
									'seconds' =>     1,
								);
								$timeAmounts = array();
								foreach ($seconds as $name => $seconds) {
									$amount = intval($secs / $seconds);
									$secs -= $amount * $seconds;
									if ($amount > 0) {
										$timeAmounts[] = $amount.' '.($amount == 1 ? rtrim($name, 's') : $name );
									}
								}
								return $timeAmounts;
							}
							$endOfWeek = strtotime('next Sunday'); // i hope this works :|
							$secsLeft = $endOfWeek - $date;
							echo 'The lottery will end in ' . implode(',', secsToTimeAmountArray($secsLeft)) . '';
?>
			</li>
<?php include 'include/footer.php'; ?>