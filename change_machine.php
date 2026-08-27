<?php
include ("include/top_header.php");
if($rank2 != 4) {
  echo '<li class="main"> Ha , you dont have that power noob :P</li>';
} else {
?>


<li class='header'>Change Machine</li>
<li class='main'>


<table>

<tr><td>Change the Golden Pokemon Every Week on a <strong>Friday</strong>,Pokemon/Legends - <strong>DO NOT put 5TH gens.</strong></td></tr><tr><td>

<?php

if(isset($_POST["submit"])) {
  $price = $_POST['price'];
  $pok = mysqli_real_escape_string($conn,$_POST["id"]);

  $type = 4;

  $nick1 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id = $type AND id != 1"));
  $nick4 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id = $type"));

  if(!$nick1) {

    $nick1["name"] = "";

  }
  
  $nick2 = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM pokedex WHERE id = $pok"));
  if(!isset($error)) {

    $add = "INSERT INTO machine1 (pokedex_id, type_id, type_name, name, price) VALUES ($pok, $type, '".$nick4["name"]."', '".$nick2["name"]."', '".$price."' )";

    $add2 = mysqli_query($conn, $add);

    echo "The Golden Pokemon Has been Changed!";

  }

}

if(isset($error)) {

  echo $error;

}

?>

<form action="" method="post">
Pokemon Name:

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

</select>

Price: <input type=text name=price>
</td></tr></table>
<input type="submit" name="submit" value="Update machine" class="button">


</td>
<?php
}
include("include/footer.php");


?>