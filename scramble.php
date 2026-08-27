<?php 
	include 'include/top_header.php';
	$page = "Scramble";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Scramble </li>
					<li class="main">
     <table><tr><th>Scramble Game</th></tr>
 
    
    <tr><td><img src="images/avatars/184.png"><br>
This is quite an easy game,Pokemon Names shall appear <strong>Scrambled</strong>,you have <strong>1</strong> attempt to guess it correctly or you have to move onto a different scrambled name.
<br>
-
<br>
<br>
<?php
					echo "<p><b>Coins:</b> ".number_format($_SESSION['coins'])."</p>";
					if(isset($_POST['submit'])) {
						$guess = mysqli_real_escape_string($conn, strtoupper($_POST['guess']));
						if($guess == $_SESSION['scramble']) {
							$mg = mt_rand(25,50);
							$_SESSION['coins'] += $mg;
							mysqli_query($conn,"UPDATE users SET mg_coins = '".$_SESSION['coins']."' WHERE id = $id")or die(mysqli_error($conn));
							echo "<b>Correct! You have won $mg minigame points <br> A new word is scrambled for you</b><br>";
							$randooom = mt_rand(1,503);
							$str = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '$randooom'"));
							$_SESSION['scramble'] = strtoupper($str['name']);
							$shuffle = $_SESSION['scramble'];
							$shuffled = str_shuffle($shuffle);
							echo $shuffled;
						} else {
							echo "<b>Incorrect! <br> A new word is scrambled for you</b>";
							$randooom = mt_rand(1,503);
							$str = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '$randooom'"));
							$_SESSION['scramble'] = strtoupper($str['name']);
							$shuffle = $_SESSION['scramble'];
							$shuffled = str_shuffle($shuffle);
							echo $shuffled;
						}
					} else {
						$randooom = mt_rand(1,503);
						$str = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '$randooom'"));
						$_SESSION['scramble'] = strtoupper($str['name']);
						$shuffle = $_SESSION['scramble'];
						$shuffled = str_shuffle($shuffle);
						echo $shuffled;
					}
					?>
					<form action="scramble.php" method="post">
						<input type="text" name="guess">
						<input type="submit" name="submit" value="Guess" class="button">
					</form>
					<p><a href='scramble.php'><strong>[Skip]</strong></a></p>
	
</td></tr></table>
<?php 
include 'include/footer.php'; 
?>