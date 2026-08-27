<?php
	error_reporting(0);
	include 'include/db.php';
 
	session_start();

	if(!isset($_SESSION['id'])){
		header ("Location: login.php");
	} else {
		$id = $_SESSION['id'];
	}
	$get_info = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
	$user = $get_info['username'];
	$money = $get_info['money'];
	$coins = $get_info['mg_coins'];
	$style = $get_info['style'];
	$rank2 = $get_info['rank'];
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
?>

<html>
<head>
	<Title>Pokemon Phantom RPG</Title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

	<link rel="stylesheet" type="text/css" href="layout/<?php echo $style; ?>.css">
	<meta name="revisit-after" content="2 days" />
	<meta name="robots" content="index,follow" />
	<meta name="publisher" content="Pokemon Online MMORPG" />
	<meta name="copyright" content="Pokemon RPG Online" />
	<meta name="author" content="Pokemon Online RPG" />
	<meta name="distribution" content="global" />
	<meta name="description" content="Pokemon Phantom - Online Pokemon RPG " />

</head>
	<div class="wrapper">
<table style='width:1009px;'>
<tr>
<td style='font-size:14pt;'><marquee behavior="alternate">Announcement:Pokemon V2 will have Challenges soon.</marquee></td>
</tr>
<tr>
<td><?php echo "Legion Time:"; ?> <?php echo date('Y/m/d H:i:s'); ?></td>
</table>
	<div class="banner"></div>
		<?php
			echo "<table style='width:900px;'>";
			$slots = array();
			for($i = 1; $i <= 6; $i++) {
				$slots[$i] = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = $i"));
				if($slots[$i]) {
					$type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$slots[$i]['type']));
					$slots[$i]["type"] = $type["name"];
					$name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$slots[$i]["pokedex_id"]));
						$slots[$i]["name"] = $name["name"];
					} else {
						$slots[$i] = "Empty";
					}
				}
				for($i = 1; $i <= 6; $i++) {
					if($slots[$i] != "Empty") {
						if($slots[$i]["pokedex_id"] <= 9) {
							$dexid = "00".$slots[$i]["pokedex_id"]; 
						} elseif($slots[$i]["pokedex_id"] <= 99) {
							$dexid = "0".$slots[$i]["pokedex_id"]; 
						} elseif($slots[$i]["pokedex_id"] >= 100) {
							$dexid = $slots[$i]["pokedex_id"];
						}
						echo "<td style='width:150px;'>";
						echo '<img src="images/icons/Normal/'.$dexid.'.gif"><br>';
						if($slots[$i]["type"] != "Normal") {
							echo $slots[$i]["type"];
						}
						echo $slots[$i]["name"];
						echo "<p><b>Exp</b>:".number_format($slots[$i]['experience'])."</p>";
						echo "</p><b>Lvl</b>:".$slots[$i]['level'].", ".$slots[$i]['gender']."</p>";
						echo "</td>";
					} else {
						echo "<td style='width:150px;'>";
						echo '<img src="images/pokeball.gif"><br>';
						echo "<p>Empty Slot</p>";
						echo "<p><b>Exp</b>: 0</p>";
						echo "</p><b>Lvl</b>:0, (?)</p>";
						echo '</td>';
					}
				}
			echo "</table>";
		?>
<tr>
		<div class="content-wrapper">

			<div class="left-nav">

				<ul>
<?php
if($rank2 != 3 && $rank2 != 4) {
?>
<li class="top-header"> Trainer Info  </li>
<?php
} else {
?>
<li class="top-header"><b>Staff CP</b></li>
<li><a href="staff_cp.php">Staff CP</a></li>
<li class="header"><b>Trainer Info</b></li>
<?php
}
?>
				
					<li>
						<img src='images/avatars/<?php echo $get_info['avatar']; ?>.png'><br>
						<p><?php echo ''.$user.' - #'.$id.''; ?><br>
						<p style='text-align:left;'><b>Money:</b> <?php echo number_format($money); ?><br>
						<p style='text-align:left;'><b>Trainer Lvl:</b> <?php echo $get_info['level']; ?><br>
						<p style='text-align:left;'><b>Trainer Exp:</b> <?php echo number_format($get_info['trainer_exp']); ?>
						
					</li>
					<li class="header"><b>Player CP</b></li>
					<li><a href="members.php"> Index </a></li>
					<li><a href="profile.php?id=<?php echo "$id"; ?>">My Profile</a>
					<li><a href="box.php"> Your Box </a></li>
<li><a href="evolution.php"> Evolution </a></li>
<li><a href="changemoves.php"> Change Moves</a></li>
					<li><a href="pokemoncenter.php"> Pokemon Center </a></li>
					<li><a href="search.php"> Search Player </a>- <img src = images/new2.gif /></li>

					<li class="header"><b>Top Trainers</b></li>
					<li><a href="poke_rank.php"> Pokemon Rankings</a></li>
					<li><a href="top_trainer.php"> Trainer Rankings </a></li>

					<li class="header"><b>Other</b></li>
					<li><a href="pokedex.php"> Pokedex</a></li>
<li><a href="rarity.php"> Rarity </a></li>
<li><a href="referal.php"> Referal </a></li>
					<li><a href="lottery.php"> Lottery </a>- <img src = images/new2.gif /></li>
					<li><a href="staff.php"> Staff List </a></li>
				</ul>


			</div>
			<div class="content">
				<ul>

<li class="main">
 <table width="100%"><tr><td class="header"><b>You are Banned!<br></b></td></tr>
 </td></tr></table>

<center><b style='font-size:15pt; color:red;'>This Account is Banned!</b></center> <br>
<?php

$sql = "SELECT * FROM `users` WHERE id = '$id'";

$sql2 = mysqli_query($conn,$sql);

$rows = mysqli_fetch_array($sql2);

echo "You have reached this page because you,";

echo $rows['username'];

echo " Have been banned.";

echo "<br><br><br>";

echo "The reason is as follows:";

echo "<br>";

echo "<br>";

echo "<b>";

echo $rows['reason'];

echo "</b>";

echo "<br>";

echo "<br>";

echo "If you feel this ban was unfair, you will be able to post a appeal <a href='bappeal.php'>Here</a>";

?>

</table>
</li>

<?php include('include/footer.php'); ?>