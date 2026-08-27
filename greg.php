<?php
	include 'include/db.php';
	include 'include/bbcode.php';
	session_start();

	if(!isset($_SESSION['id'])){
		header ("Location: login.php");
	} else {
		$id = $_SESSION['id'];
	}
	$get_info = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
	$hideout = $get_info['hideout'];
	$_SESSION['rules'] = $get_info['rules'];
	$_SESSION['user'] = $get_info['username'];
	$_SESSION['money'] = $get_info['money'];
	$_SESSION['coins'] = $get_info['mg_coins'];
	$_SESION['experience'] = $get_info['experience'];
	$style = $get_info['style'];
	$rank2 = $get_info['rank'];
	if($rank2 == 6) {
		echo '<meta http-equiv="Refresh" content="0; url=banned.php">';
	}
	if($_SERVER["REQUEST_URI"] != "/rules.php") {
		if($_SESSION['rules'] == No) {
			echo '<meta http-equiv="Refresh" content="0; url=rules.php">';
		}
	}
?>

<html>
<head>
	<Title>Pokemon Phantom RPG</Title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

	<link rel="stylesheet" type="text/css" href="layout/lambex.css">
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
	echo "<table style='margin-top: 0px;>";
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
		echo "<div id='party'>";
		echo "<td>";
		if($slots[$i] != "Empty") {
			echo "<div id='slot'>";
			if($slots[$i]["pokedex_id"] <= 9) {
				$dexid = "00".$slots[$i]["pokedex_id"]; 
			} elseif($slots[$i]["pokedex_id"] <= 99) {
				$dexid = "0".$slots[$i]["pokedex_id"]; 
			} elseif($slots[$i]["pokedex_id"] >= 100) {
				$dexid = $slots[$i]["pokedex_id"];
			}
			echo '<img src="images/icons/Normal/'.$dexid.'.gif"><br>';
			if($slots[$i]["type"] != Normal) {
				echo $slots[$i]["type"];
			}
			echo "</div>";
			echo "<div id='info'>";
			$type = $slots[$i]["type"];
			$poketype = $slots[$i]["type"];		
			$pokename = $slots[$i]["name"];
			echo '<img src="images/Pokemon/'.$slots[$i]["type"].'/'.$slots[$i]["name"].'.png"><br/>';
			if($poketype == "Normal") { echo $pokename; } elseif($poketype == Shiny) { echo $poketype; echo $pokename; }
			echo ('<br />');
			echo ('<b>Level: </b>');
			echo number_format($slots[$i]["level"]);
			echo ('<br>');
			echo ('<b>Exp: </b>');
			echo number_format($slots[$i]["experience"]);
			echo ('<br/>');
			echo ('<b>Gender: </b> ');
			echo $slots[$i]["gender"];
			echo "</div>";
		} else {
			echo '<img src="images/pokeball.gif">';
		}
		echo "</td>";
	}
	echo "</table>";
?>
<tr>
		<div class="content-wrapper">

			<div class="left-nav">

				<ul>
<?php
if($rank2 != 3) {
?>
<li class="top-header"><b>Player CP</b></li>
<?php
} else{
?>
<li class="top-header"><b>Staff CP</b></li>
<li><a href="staff_cp.php">Staff CP</a></li>
<li class="header"><b>Player CP</b></li>
<?php
}
?>


				
					<li><a href="members.php"> Index </a></li>
					<li><a href="profile.php?id=<?php echo "$id"; ?>">My Profile</a>
					<li><a href="box.php"> Your Box </a></li>
<li><a href="evolution.php"> Evolution </a></li>
<li><a href="changemoves.php"> Change Moves</a></li>
					<li><a href="pokemoncenter.php"> Pokemon Center </a></li>
<li><a href="daily_gift.php"> Daily Gift </a></li>
					<li><a href="search.php"> Search Player </a></li>
					
					<li class="header"><b>Gyms</b></li>
					<li><a href="gym.php?region=kanto"> Kanto </a></li>
					<li><a href="gym.php?region=johto"> Johto </a></li>
					<li><a href="gym.php?region=hoenn"> Hoenn </a></li>
					<li><a href="gym.php?region=sinnoh"> Sinnoh </a></li>
					<li><a href="gym.php?region=unova"> Unova </a></li>
					<li><a href="battle_trainer.php"> Player Fights </a></li>
					
					
					<li class="header"><b>Top Trainers</b></li>
					<li><a href="poke_rank.php"> Pokemon Rankings</a></li>
					<li><a href="top_trainer.php?id=2">Money Rankings</a></li>
					<li><a href="top_trainer.php?id=1"> Trainer EXP Rankings </a></li>
					<li><a href="top_trainer.php?id=3"> Coin Ranings</a></li>
					
					
					<li class="header"><b>Minigames</b></li>
					<li><a href="slots.php"> Slot Machine</a></li>
					<li><a href="scramble.php"> Scramble</a></li>
<li><a href="minigames.php">More Minigames?</a></li>



					<li class="header"><b>Other</b></li>
					<li><a href="pokedex.php"> Pokedex</a></li>
<li><a href="rarity.php"> Rarity </a></li>
					<li><a href="lottery.php"> Lottery </a> </li>
					<li><a href="staff.php"> Staff List </a></li>
<li><a href="donation.php"> Donate </a></li>
<li><a href="logout.php"> Logout</a></li>
				</ul>
		</div>

			</div>
			<div class="content">
				<ul>
<?php
	$page = "Index";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Pokemon Phantom </li>
					<li class="main">
						<br>

    <table style="margin: 10px auto;" class="pretty-table">
		<tr>
            <th style="width: 100px;">Current Promo</th>
			<th>Current Champion</th>
<th style="width: 100px;">Current Donation</th>


		</tr>
		<tr>
            <td style="width: 200px;">
					<?php
						$get = "SELECT * FROM promos ORDER BY promo_id DESC";
						$getit = mysqli_query($conn,$get);
						$row = mysqli_fetch_array($getit);
						$name = $row["name"];
						$type = $row["type_name"];
						$type_id = $row["type_id"];
						$type1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = '$type_id'"));
						($type == "Normal" ? $type = "" : Null);
						echo '<p><a href="pokedex.php?id='.$row['pokedex_id'].'">'.$type.''.$name.'</a></p>';
					?>
					<img src="images/Pokemon/<?php echo $type1['name']; ?>/<?php echo $name;?>.png" /><br/>
					<a href="promo.php">Get Promo</a>
            </td>

			<td style="text-align: center;">
<br>
				<?php
					$champ = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users ORDER BY battle DESC LIMIT 1"));
				?>
					
					<li>

						<img src='images/avatars/<?php echo $champ['avatar']; ?>.png'> <br>
						<strong><?php echo ''.$champ['username'].' - #'.$champ['id'].''; ?></strong><br>
						<strong><?php echo "Total Battles: ".$champ['battle'].""; ?></strong> <br>

				
				
				<a href="gym.php">
					Try to beat this Champion?
				</a>
			</td><td style="width: 200px;">
					<?php
						$get = "SELECT * FROM donation ORDER BY donation_id DESC";
						$getit = mysqli_query($conn,$get);
						$row = mysqli_fetch_array($getit);
						$name = $row["name"];
						$type = $row["type_name"];
						$type_id = $row["type_id"];
						$type1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = '$type_id'"));
						($type == "Normal" ? $type = "" : Null);
						echo '<p><a href="pokedex.php?id='.$row['pokedex_id'].'">'.$type.''.$name.'</a></p>';
					?>
					<img src="images/Pokemon/<?php echo $type1['name']; ?>/<?php echo $name;?>.png" /><br/>
					<a href="donate.php">Buy Donation!</a>
            </td>
		</tr>
	</table>
					
						<?php
							$all_news = db_fetch_all($conn, "SELECT * FROM news ORDER BY newsid DESC LIMIT 5");
							foreach ($all_news as $news) {
								$poster_id = (int)($news['poster_id'] ?? 0);
								$user = db_fetch_one($conn, "SELECT * FROM users WHERE id = ?", [$poster_id]);
								$avatar = $user['avatar'] ?? '0';
								$rank = (int)($user['rank'] ?? 1);
								$colour = match ($rank) {
									4 => "red",
									3 => "blue",
									2 => "pink",
									5 => "gold",
									default => "black",
								};
						?>
						<table>
							<tr>
								<th colspan=2>
									<?php echo e($news['title'] ?? ''); ?>
								</th>
							</tr>
							<tr>
								<td style='width: 250px;'>
									<b>Posted by :</b>
									<br/>
									<img src="images/avatars/<?php echo e($avatar); ?>.png">
									<br/>
									<img src="images/Userbars/<?php echo $rank; ?>.png">
									<br/>
									<a style='color:<?php echo $colour; ?>;' href='profile.php?id=<?php echo $poster_id; ?>'>
									<?php echo e($user['username'] ?? ($news['poster_name'] ?? 'Admin')); ?>
									</a>
									<br/>
									<?php
									$af = time();
									$last_act = isset($user['last_active']) ? (int)$user['last_active'] : 0;
									if ($user && $last_act > 0 && ($af - $last_act) <= 600) {
										echo "<font style='color:green;'>Online</font>";
									} else {
										echo "<font style='color:red;'>Offline</font>";
									}
									?>
									<br/>
									<b>Posted on :</b> <?php echo e($news['dtime'] ?? ''); ?> <br>
									<img src="images/new.gif" />
								</td>
								<td>
									<?php 
										$text = $news['text'] ?? ''; 
										echo bb($text);
									?>
								</td>
							</tr>
						</table>
						<?php
							}
						?>

					</li>
<?php include 'include/footer.php'; ?>