<?php include 'include/top_header.php'; ?>
			   
    <center> <li class="main">
     <table width="100%"><tr><td class="header"><b>5050 Betting<br></b></td></tr>
 
    
    <tr><td class="into"><img src="images/avatars/350.png"><br>
Welcome to the 5050 betting,Here you may post any amount of coins you like and if you win the amount you have bet will be <strong>Doubled!</strong> <br>
But..If you loose,Everything you have won from this game will be taken from you.
<br>

 
			<?php
				if(isset($_POST['5050'])) {
					$get = mysqli_real_escape_string($conn,$_POST['amount']);
					if(is_numeric($get)){
						if($get_info['mg_coins'] >= $get){
							$rand = mt_rand(1, 2);
							if($rand == 1){
								$winning = $get * 2;
								echo"You won ".number_format($winning)." minigame Points! Congratulations!";
								$_SESSION['coins'] +- $winning;
							}else{
								echo"You have lost the bet. You lost all the minigame points you bet.";
								$_SESSION['coins'] -= $get;
							}
							mysqli_query($conn,"UPDATE users SET mg_coins = '".$_SESSION['coins']."' WHERE id = '$id'")or die(mysqli_error($conn));
						} else {
							echo"You don't have enough minigame points to bet";
						}
					}else{
						echo"Please use a number!";
					}
				}
				echo "<p>Minigame Points: ".number_format($_SESSION['coins'])."</p>";
?>
				<form method="post">
					<input type='input' name='amount'>
					<input type="submit" name="5050" value="Bet" class="button">
				</form>
</td></tr></table>
          		</li>

<?php include 'include/footer.php';?>