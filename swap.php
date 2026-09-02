<?php include 'include/top_header.php';
if ($hideout != 1 && $rank2 != 4) {
echo "
<li class='header'>Random Swap</li>
<li class='main'>
You dont have access
<meta http-equiv='Refresh' content='0; url=members.php'>
</li>
";
include 'include/footer.php';
} else {
?>
<li class="header">Random Swap</li>
<li class="main">
     <table>
    <tr><td class="into"><img src="images/avatars/31.png"><br>
    <?php echo "Welcome to My Laboratory ".$user.""; ?>! I have invented a machine which can switch your pokemon to any random pokemon.<br><br>You can get <font color="yellow">Shiny</font>,<font color="gold">Golden</font> and <strong><font color="white">Red</font></strong> pokemon aswell! <br><br>

Each Swap will cost <strong>$250,000.</strong>
 
</center>

<Table>

<td>
<center>You Current Pokemon is: <br>
<?php
$poke = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id and slot = 1"));
$type = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = {$poke['type']}"));
$dex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = {$poke['pokedex_id']}"));
echo "<img src='images/Pokemon/".$type['name']."/".$dex['name'].".png'><br>";
echo "Name: ".$poke['nickname']."<br>";
echo "Gender: ".$poke['gender']."<br>";
echo "Level: ".$poke['level']."";
?>
</td>
</table>
<table><tr><td class="into">
</center>
<?php
	if(isset($_POST['obtain'])) {
		if($money >= 250000) {
			$rand = rand(1,503);
			$grab = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = $rand"));
			$randtype = mt_rand(1,500);
			if($randtype == 1) {
				$rand_type = 3;
			} else {
				$ns = mt_rand(1,2);
				$rand_type = $ns;
			}
    $typedata = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = $rand_type"));
echo "You have Gotten:<br>";
    echo "<img src=images/Pokemon/";
    echo $typedata['name'];
    echo "/";
    echo $grab['name'];
    echo ".png>";
    $enik = $grab['name'];
    $typename = $typedata['name'];
    echo "<br>";
    echo $typedata['name'];
    echo $grab['name'];
    echo "<br/>Gender: ".$poke['gender']."<br>";
     echo "Level: ".$poke['level']."";
    mysqli_query($conn,"UPDATE pokemon SET pokedex_id={$grab['id']} WHERE owner_id=$id AND slot=1");
    $sql = mysqli_query($conn,"UPDATE pokemon SET nickname = '$typename"."$enik' WHERE owner_id = $id AND slot = 1");
    mysqli_query($conn,"UPDATE pokemon SET type={$rand_type} WHERE owner_id=$id AND slot=1");
							$pokedex = $poke['pokedex_id'];
							$level = $poke['level'];
$Type = $typedata['name'];
							include ('include/stats.php');
							$uattack = mysqli_query($conn,"UPDATE pokemon SET attack = '$attack' WHERE owner_id = '$id' AND slot = '1'");
							$udefense = mysqli_query($conn,"UPDATE pokemon SET defense = '$defence' WHERE owner_id = '$id' AND slot = '1'");
							$uhp = mysqli_query($conn,"UPDATE pokemon SET hp = '$hp' WHERE owner_id = '$id' AND slot = '1'");
							$uspdefence = mysqli_query($conn,"UPDATE pokemon SET spdeffense = '$SpDefence' WHERE owner_id = '$id' AND slot = '1'");
							$uspattack = mysqli_query($conn,"UPDATE pokemon SET spattack = '$SpAttack' WHERE owner_id = '$id' AND slot = '1'");
							$uspeed = mysqli_query($conn,"UPDATE pokemon SET speed = '$speed' WHERE owner_id = '$id' AND slot = '1'");
     
     
     
    $takemoney = mysqli_query($conn,"UPDATE users SET money = money - 250000 WHERE id = $id");
     
    }
    else
    {
    echo "You do not have enough money!";
    }
    }
    else
    {
    }
    ?>
    <center>


<br /> <br>
</center>
    <form action=swap.php method=post>
    <input type=submit name=obtain value="Swap">
    </form>
<br>
<br>
</td></tr></table>

</div>

</td>
    </td></tr></table>
<br />

  <?php include 'include/footer.php';
  }
  ?>