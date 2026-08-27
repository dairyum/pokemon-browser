<?php include 'include/top_header.php'; 
if($rank2 != 4) {
  echo '<li class="main"> Ha , you dont have that power noob :P</li>';
} else {



?>

<li class="header">Add Pokemon</li>
<li class="main">
<table>
<tr><td>Use this page to add Pokemon to Members Accounts! You use may use this if they are Hacked,Scammed or win a contest.PLEASE ONLY GIVE LEVEL 5 POKEMON....there is a logging system set in place so please do not add any pokes to YOUR accounts unless you've asked me.Cheers -Paula</td></tr></table>
<table width="100%" cellspacing="1"><tr><td class="into">
<?php
if(isset($_POST["submit"])) {
  $pid = mysqli_real_escape_string($conn,$_POST["owner"]);
  $pokedex = mysqli_real_escape_string($conn,$_POST["id"]);
  $Type = mysqli_real_escape_string($conn,$_POST["type"]);
  $nick1 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id = $type AND id != 1"));
  if(!$nick1) {
    $nick1["name"] = "";
  }
  $nick2 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM pokedex WHERE id = $pokedex"));
  $level = mysqli_real_escape_string($conn,$_POST["level"]);
$exp = pow($level,3);
  if(!isset($error)) {
    include 'include/gender.php';
    include 'include/stats.php';
    $add = mysqli_query($conn,"INSERT INTO pokemon (pokedex_id, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES ('$pokedex', '$pid', '{$nick2['name']}', '$Type', '$exp',  '$level', '$gender', '7', '$attack', '$defence', '$hp', '$SpAttack', '$SpDefence', '$speed')")or die(mysqli_error($conn));
    echo "This Pokemon has been inserted into there account.";
  }
}
if(isset($error)) {
  echo $error;
}
?>
<form action="" method="post">
Owner ID:<br />
<input type="text" name="owner"><br /><br />
Pokemon Name:<br>
<select name="id" id="pokemon">
<?php
$query = mysqli_query($conn,"SELECT id, name FROM pokedex");
while($info = mysqli_fetch_assoc($query))
{
?>
     <option value="<?php echo $info["id"] ?>"><?php echo $info["name"] ?></option>
<?php
}
?>
</select><br /><br />
Type:<br>
<select name="type" id="type">
<?php
$query = mysqli_query($conn,"SELECT id, name FROM types");
while($info = mysqli_fetch_assoc($query))
{
?>
     <option value="<?php echo $info["id"]; ?>"><?php echo $info["name"] ?></option>
<?php
}
?>
</select><br /><br />
Pokemon Level:<br /><input type="text" name="level" /><br /><br />
</td></tr></table>
<input type="submit" name="submit" value="Add Pokemon" class="button">
</li>
<?php 
}
include 'include/footer.php'; 

?>