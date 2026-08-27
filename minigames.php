<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
   
    <center> <li class="main">
     <table width="100%"><tr><td class="header"><b>Chatroom<br></b></td></tr>
 
    
    <tr><td class="into"><img src = /images/avatars/194.png /> <br>
Welcome to the Minigames Area! Here you may play some of the funnest minigames in legion! If you beat these minigames you are rewarded with different prizes <strong>Pokemon</strong>,<strong>Money</strong> and <strong>Minigame coins</strong>.So what are you waiting for? Click one of the games to play! 
<br>
<br>
<strong>Current Minigame Coins:</strong> <?php echo number_format($get_info['mg_coins']); ?>
<br>
-
<br>
</td></tr></table>
<table>
<tr>
<td><a href='safarizone.php'>Safarizone</a></td>
</tr>
<tr>
<td><a href='scramble.php'>Scramble</a></td>
</tr>
<tr>
<td><a href='dice.php'>Dice</a></td>
</tr>
<tr>
<td><a href='slots.php'>Slots</a></td>
</tr>
<td><a href='5050.php'>50/50</a></td>
</tr>
<td><a href='Lottery.php'>Lottery</a></td>
</tr>

<br>

</table>
</li>
</td></tr></table>

<?php 
include 'include/footer.php'; 
?>