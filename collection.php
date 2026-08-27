<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
  <center> <li class="main">
     <table width="100%"><tr><td class="header"><b>Collection Arena<br></b></td></tr>
 
    
    <tr><td class="into">
<p><img src="images/avatars/283.png"></p>
<p>Welcome to the Collection Machine <?php echo $user; ?></p>
<p>Here I will set you a weekly poke that you need to catch from the maps.</p>
<p>There will be a numbered amount and you must bring that amount in order to recieve a speical of that pokemon. </p>
<p><small><b>Notice:</b> The normal pokemon you bring are removed from your account and the special is added.</small></p>
</br>
</br>
<html>
<div class="header">
<center>
</div>
<div class="contentcontent">
<table class="ranks">
<tr><th width="50%">Shiny Munchlax</th><th width="50%">Shiny Totodile</th></tr>
<tr><td><img src="images/Pokemon/Shiny/Munchlax.png"></td><td><img src="images/Pokemon/Shiny/Totodile.png"></td></tr>
<tr><th>Normal Munchlax</th><th>Normal Totodile</th></tr>
<tr>
<td><img src="images/Pokemon/Normal/Munchlax.png">
<form method='post'>

<?php
	$collection = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM collection ORDER by date DESC LIMIT 1"));
?>
<br>
<?php
	$my_num = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = '$id' AND pokedex_id = '".$collection['poke_id']."' AND slot = '7'"));
?>
You have <?php echo $my_num; ?>/40 of this pokemon.<br>
<input class='longbutton' type='submit' name='poke1' value='Trade In'>
</form></td>
<td><img src="images/Pokemon/Normal/Totodile.png">
<form method='post'>
<?php
	$collection = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM collection ORDER by date DESC LIMIT 1"));
?>
<br>
<?php
	$my_num = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = '$id' AND pokedex_id = '".$collection['poke_id']."' AND slot = '7'"));
?>
You have <?php echo $my_num; ?>/40 of this pokemon.<br>
<input class='longbutton' type='submit' name='poke2' value='Trade in'>
</form></td>
</tr>
</form>
</td>
</tr>
</table>
 </td></tr></table>
</li>
    <?php include 'include/footer.php'; ?>
