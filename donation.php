<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
			<li class='header'><b>Donation </b></li>
<li class='main'>
<?php
$donate = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM donation ORDER BY donation_id DESC LIMIT 1"));
?>
<table width="100%">
            <tr>
            <td class="into">
            <center>
<style>
	.base{background:url("/images/battle/base.png") no-repeat; margin: auto; height: 96px; width: 126px; -webkit-text-size-adjust:none}
</style>

<br>
<strong>Donations</strong><br><small> The Donation Pokemon is only set to last for 24 hours and will not appear EVER Again.</small><br>

<small><font color="purple">*Legion</font> Pokemon <strong>Cannot</strong> be Caught in the wild.</small>
<br>

<small><font color="red">Notice:</font>Orange Type Pokemon are the STRONGEST Type in the game.</small>
<br>
<br>
<strong>Todays Donation Pokemon:</strong>
<strong><font color="purple">Orange <?php echo $donate['name']; ?></font></strong><br>
<?php
						$get = "SELECT * FROM donation ORDER BY donation_id DESC";
						$getit = mysqli_query($conn,$get);
						$row = mysqli_fetch_array($getit);
						$name = $row["name"];
						$type = $row["type_name"];
						$type_id = $row["type_id"];
						$type1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = '$type_id'"));
						($type == "Normal" ? $type = "" : Null);
					?>
					<div class="base"><img src="images/Pokemon/<?php echo $type1['name']; ?>/<?php echo $name;?>.png" /></div>

</center>
<br>
<br>
<center><font size="3"><font color="green"> <strong>+</center></strong></font></font>
<br>

<img src="/images/Userbars/7.png"></p>
<br>
<center><font size="3"><font color="green"> <strong>+</center></strong></font></font>
<br>
-<br>


<center><font size="3"><font color="purple">Donation Prices</font></font></center></strong>
<strong>$5</strong> - 1 Donation Pokemon Of That Day /  $250,000 Poke Money / <br>
<strong>$10</strong> - 1 Donation Pokemon Of That Day / $1,000,000 Poke Money / Donator User bar.<br>
<strong>$25</strong> - 1 Donation Pokemon Of That Day / Access to 1 Legend/5th Gen Maps / $3,000,000 / A Donator Userbar.<br>
<strong>$30</strong> - 1 Donation Pokemon Of That Day / Access to 2 Legend/5th Gen Maps / $5,000,000 / A Donator Userbar / Monthly Free Goldens.<br>
<strong>$40+</strong> - 2 Donation Pokemon Of That Day / Access to 3 Legend Maps/5th/6th Gen Maps / $7,000,000 / A Donator Userbar / 25+ Extra EXP during Battles./Monthly Free Goldens / Double EXP Boosts in battle.
<br>
-<br>
<br><center><font size="3"><font color="purple">Terms and Conditions</font></font></center></strong>
<small>(Please note when donation you have to take into consideration these rules)</small><br>
Due to the nature of transferring coins and paying for services, and that it is intangible, we do not accept refunds.<br>
><small>Any attempt to charge back may result in an immediate ban(s).</small>
<br>
Once Donated,Send "<a href="http://pprpg.com/profile.php?id=1">Paula</a>" a PM with your Transaction ID,You will get your Golden Pokemon within 1 hour.
<br>

<small>(Thank you to anyone who donates,This shall hold the costs of Coding and GFX services including helping maintaining the server costs.)</small><br>
-<br>


    <img src=”https://www.paypalobjects.com/en_AU/i/btn/btn_donateCC_LG.gif”>
			</li>
       </td></tr></table>
            </li>

<?php include 'include/footer.php';?>