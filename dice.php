<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
Here you can roll two dice and try your luck to win some Minigame Points. If you roll a total of 7, you will win some points.<br />
<?php


$rand1 = rand(1, 6);
$rand2 = rand(1, 6);
$rand3 = $rand1 + $rand2;


if(isset($_POST['slot']))
{

echo "<center><img src='images/dice$rand1.png' /><img src='images/dice$rand2.png' /></center>";

if($rand3 == 7)
{

$coins = rand(300, 350);

echo "You rolled a total of 7 and won $coins Minigame Coins. Congratulations.";

$update = mysqli_query($conn,"UPDATE users SET mg_coins = mg_coins + '$coins' WHERE username = '$user'");
}

else
{
$updatepay = mysqli_query($conn,"UPDATE users SET mg_coins = mg_coins - 50 WHERE username = '$user'");

echo "You didnt roll a 7 and just had to pay 50 coins for trying out.";
}
}

?>
<br />
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<input type="submit" name="slot" value="Roll The Dice">
<br /><?php 

$view = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));

$coinscheck = $view["mg_coins"];

if($coinscheck <= 0)
{
$fixmgpoints = mysqli_query($conn,"UPDATE users SET mg_coins = 0 WHERE id = $id");
echo "You just happened to turn Bankrupt, but you were helped by your friend and you could pay off your dues<br />";
}
else
{
echo "You currently have ";
echo $view["mg_coins"]; 
echo " minigame points";
}
?>
<?php
include "include/footer.php";
?>