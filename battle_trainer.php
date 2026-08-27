<?php include 'include/top_header.php'; ?>
					<li class="header"> Battle </li>
					<li class="main">
 <center> <li class="main">
     <table width="100%"><tr><td class="header"><b>Battle Trainer - Pokemons <small>(Beta)</small><br></b></td></tr>
 
    
    <tr><td class="into"><img src="images/battlecenter.png"><br>
    




<?php
$rand = rand(1, 100);
if(isset($_POST['insertguess']))
{
?>

<meta http-equiv="refresh" content="0;url=battle.php?type=trainer&id=<?php echo $_POST['guess']; ?>">
<?php 
unset($_SESSION["battle"]);
							unset($_SESSION["battle_data"]);
							unset($_SESSION['mhp']);
							unset($_SESSION["e_mhp"]);
							unset($_SESSION["hp"]);
							unset($_SESSION["e_hp"]);
?>
<?php
}
else
{
echo "Select the ID of the Pokemon you want to battle..
";
}
?>
<br>
<br>

<form action="" method="post">

Your Selection: <br />

<input type="text" name="guess"><br /><br />
<input type="submit" name="insertguess" value="Battle" class="button"></center>
</td></tr></table>
					</li>
<?php include 'include/footer.php'; ?>