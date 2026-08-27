<?php include 'include/top_header.php'; ?>
<li class="header">Highest Pokemon</li>
<li class="main">
<p><img src="images/avatars/283.png"></p>
Hey there Experianced Trainer!
This is the <strong>Highest Level</strong> Contest!<br>
Train your pokemon to the Highest Level and not only will it be displayed in the top trainers<br>
You shall be rewarded with <strong>Rainbow</strong> Pokemon!<br>
<br>
<small><strong>Notice:</strong> This will display the top strongest 3 pokemon in the game,We shall see who will take the throne!</small>

</br>
<table>
<tr><th>Prize: Rainbow Zapdos</th></tr>
<td><img src="images/Pokemon/Rainbow/Zapdos.png"></td></tr>
<tr><th>Pokemon To Be Trained : Normal Geodude</th></tr>
<td><img src="images/Pokemon/Normal/Geodude.png"></td></tr>
<tr>
<td>  

<table width="100%" cellspacing="1">
 <table width="100%">
            <tr>
                    <th>#</th>
                    <th>Pokemon</th>
                    <th>Trainer</th>
                    <th>Level</th>
                    <th>Experience</th>
                    
            </tr>

<?php 
$rank = 0;
if (isset($_GET["page"])) { 
$page  = $_GET["page"]; 
} else { 
$page=1; 
}
$start_from = ($page-1) * 3; 

$get = "SELECT * FROM pokemon WHERE `nickname` LIKE '%Geodude%' ORDER BY experience DESC LIMIT $start_from, 3";

$done = mysqli_query($conn,$get);

while($row = mysqli_fetch_array($done)) {
$rank++;
  $owner_info = mysqli_fetch_assoc(mysqli_query($conn,"SELECT username FROM users WHERE id = ".$row['owner_id']));
  $poke_id = $row["pokedex_id"];
if($row["pokedex_id"] < 100) $poke_id = "0".$poke_id;
								if($row["pokedex_id"] < 10) $poke_id = "0".$poke_id;

?>

<tr>

  <td class="into">

    <?php echo $rank; ?>

  </td>

  <td class="into">

   <img src="images/icons/Normal/<?php echo $poke_id; ?>.gif">

  </td>

  <td class="into">

<a href="profile.php?id=<?php echo $row["owner_id"]; ?>" ><?php echo $owner_info["username"]; ?></a>

  </td>

  <td class="into">

    <a href="battle.php?id=<?php echo $row['id']; ?>"><?php echo $row['level']; ?></a>

  </td>
  
  <td class="into">

    <?php echo $row['experience']; ?></a>

  </td>

</tr>

<?php

}

?>

</table>
</div>

</td><table width="100%"><tr><td class="header"><br></td></tr>
<?php include 'bottom_layout.php';?>
<form method='post'>


</form></td>
</tr>
</form>
</td>
</tr>
</table>
 </td></tr></table>
</li>
    <?php include 'include/footer.php'; ?>