<?php include 'include/top_header.php'; ?>
					<li class="header"> Team Rocket Hideout </li>
					<li class="main">
					<?php
						if(isset($_POST['battle_team'])) {
							$rand = mt_rand(1,3);
					?>
							<meta http-equiv="refresh" content="0;url=battle.php?type=team&id=<?php echo $rand; ?>">
					<?php 
							$_SESSION['rocket'] = $id;
							unset($_SESSION["battle"]);
							unset($_SESSION["battle_data"]);
							unset($_SESSION["mhp"]);
							unset($_SESSION["e_mhp"]);
							unset($_SESSION["hp"]);
							unset($_SESSION["e_hp"]);
						}
						$hideout = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
						if(!isset($_POST["enter"])) {
							if($hideout["hideout"] == 0) {
								echo "You dont have access here!";
							}
						} else {
							if($hideout["hideout"] == 0) {
							?>
								<img src="images/avatars/5.png">
								<p>You need to beat me to enter here!</p>
								<form method="POST">
								<input type="submit" name="battle_team" value="Fight" class="button">
								</form>
							<?php
							}
						}
						if($hideout == 1) {
						echo "<a href='machine.php'>Golden Machine</a><br/>";
						echo "<a href='swap.php'>Random Swap</a></br>";
						}
						
					?>
					</li>
<?php include "include/footer.php"; ?>
	