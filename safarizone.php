<?php 
	include 'include/top_header.php'; 
	$nub = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM safarizone WHERE username = '".$_SESSION['user']."'"));
?>
					<li class="header"> SafariZone </li>
					<li class="main">
     					<table><tr><th>Safari Zone</th></tr>
 
    
    <tr><td>
						<img src='images/avatars/340.png'>
						<p>Welcome to the Safarizone <?php echo $_SESSION['user']; ?></p>
						<p>Here you'll be able to sign up and catch pokemon from the Safarizone.</p>
						<p>You will be given 1,000 safariballs to catch pokemon's for a week.</p>
						<p>Each pokemon you catch will be given points. At the end of the week the user with the highest point will get a special pokemon.</p>
						<p><small><b>Notice:</b>The pokemon you catch will be released after giving points.</small></p>
						<?php
							if(isset($_POST['Sign_up'])) {
								if($nub != 1) {
									$insert = mysqli_query($conn,"INSERT INTO safarizone (username, points, balls) VALUES ('".$_SESSION['user']."', '0', '1000')")or die(mysqli_error($conn));
									echo "You have successfully sign up!";
								} else {
									echo "You have already sign up!";
								}
							}
						if($nub == 0) {
						?>
						<form action="safarizone.php" method="post">
						<input type="submit" class="button" name="Sign_up" value="Sign Up!">
						</form>
						<?php
						} else {
						?>
						<?php
						if(isset($_POST['enter'])) {
							$balls = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM safarizone WHERE username = '".$_SESSION['user']."'"));
							$_SESSION['safari'] = $balls['balls'];
							echo $balls['balls'];
							echo "<p>You will be redirected to safarizone in 3 seconds</p>";
							echo '<meta http-equiv="Refresh" content="3; url=safari.php">';
						}
						?>
							
						Click the button below to enter the safarizone!
						<form action="safarizone.php" method="post">
						<input type="submit" class="button" name="enter" value="Enter!">
						</form>
						<?php
						}
							echo "<table>";
							echo "<tr>";
							echo "<th colspan=3>Safarizone Ranking</th>";
							echo "</tr>";
							echo "<tr>";
							echo "<th>Rank</th>";
							echo "<th>Username</th>";
							echo "<th>Points</th>";
							echo "</tr>";
							$rank = 0;
							$zone = mysqli_query($conn,"SELECT * FROM safarizone ORDER by points DESC LIMIT 10")or die(mysqli_error($conn));
							while($safari = mysqli_fetch_array($zone)) {
								$rank++;
								$get_num = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE username = '".$safari['username']."'"));
								echo "<tr>";
								echo "<td>";
								echo $rank;
								echo "</td>";
								echo "<td>";
								echo '<a href="profile.php?id='.$get_num['id'].'">'.$safari['username'].'</a>';
								echo "</td>";
								echo "<td>";
								echo number_format($safari['points']);
								echo "</td>";
								echo "</tr>";
							}
							echo "</table>";
						?>

					</li>
</li>
 </td></tr></table>
<?php 
include 'include/footer.php'; 
?>