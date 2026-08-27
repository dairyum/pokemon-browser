
<?php

require_once("include/top_header.php");
echo '<li class="header">Trade</li>';
echo '<li class="main">';

if(!isset($_GET["p"]) && !isset($_GET["id"]) && !isset($_GET["submit"])) {

?>

      <form action="trading.php" method="get">

        Please Select a Partner:<br />

        <input type="text" name="p" /><br />

        <input type="submit" value="Continue!" /><br />

      </form>	  

	  <table width=100%>

	            <tr>

            <td class="header">Trade Partners:</td>

            <td class="header">Open Trades:</td>

          </tr>

<?php

$check1 = "SELECT trade_id, starter_id FROM trades WHERE partner_id = $id AND status = 0";

$check2 = mysqli_query($conn, $check1);

while($row = mysqli_fetch_array($check2)) {

$ass = mysqli_fetch_array(mysqli_query($conn,"SELECT username FROM users WHERE id = {$row["starter_id"]}"));

echo "<tr>";

echo "<td class=into>";

echo $ass["username"];

echo "</td>";

echo "<td class=into>";

echo "<a href=trading.php?id={$row["trade_id"]}>View Trade!</a>";

echo "</td>";

echo "</tr>";

}

?>

<tr>

            <td class="header">Created To:</td>

            <td class="header">Options:</td>

          </tr>

<?php

$check1 = "SELECT trade_id, partner_id FROM trades WHERE starter_id = $id AND status = 0";

$check2 = mysqli_query($conn, $check1);

while($row = mysqli_fetch_array($check2)) {

$ass = mysqli_fetch_array(mysqli_query($conn,"SELECT username FROM users WHERE id = {$row["partner_id"]}"));

echo "<tr>";

echo "<td class=into>";

echo $ass["username"];

echo "</td>";

echo "<td class=into>";

echo "<a href=delete.php?id={$row["trade_id"]}>Delete Trade!</a>";

echo "</td>";

echo "</tr>";

}

?>

</table>

<?php

} else if(isset($_GET["p"])) {

?>
<table>
<td style='width:310px;'>
  <form action="trading.php?submit" method="post">

  <b>Your Pokemon:</b><br>

    <select width="100px" size=15 name="starter[]" multiple="multiple">

      <option value="0" selected>None</option>

<?php

  $sql = "SELECT id, gender, pokedex_id, type, level FROM pokemon WHERE owner_id = $id AND slot = 7 AND status = 1";

  $starter_pokemon = mysqli_query($conn,$sql);

  while($row = mysqli_fetch_assoc($starter_pokemon)) {

    $name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM pokedex WHERE id={$row["pokedex_id"]}"));

    $type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id={$row["type"]}"));

    $name = $type["name"].$name["name"];

	$gender = $row['gender'];

?>

    <option value="<?php echo $row["id"];?>"><?php echo "$name ($gender) (Level:{$row["level"]}) "; ?></option>

<?php

  }

?>

    </select>
</td>
<td style='width:310px;'>
	<b>Partners Pokemon</b><br>



    <select width="100px" size=15 name="partner[]" multiple="multiple">

      <option value="0" selected>None</option>

<?php

  $p = mysqli_real_escape_string($conn,$_GET["p"]);

  $sql = "SELECT id, gender, pokedex_id, type, level FROM pokemon WHERE owner_id = $p AND slot = 7 AND status = 1";

  $starter_pokemon = mysqli_query($conn,$sql);

 while($row = mysqli_fetch_assoc($starter_pokemon)) {

    $name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM pokedex WHERE id={$row["pokedex_id"]}"));

    $type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id={$row["type"]}"));

    $name = $type["name"].$name["name"];

$gender = $row["gender"];

?>

    <option value="<?php echo $row["id"];?>"><?php echo "$name ({$row["gender"]}) (Level:{$row["level"]})"; ?></option>

<?php

  }

?>

    </select><br />
</td>
</table>

    <input type="submit" value="Send Trade!" />

    <input type="hidden" name="p_id" value="<?php echo $_GET["p"];?>" />

  </form>

<?php

} else if(isset($_GET["submit"])) {

  $status = 0;

  $partner = mysqli_real_escape_string($conn,$_POST["p_id"]);

  foreach($_POST["starter"] as $pokemon) {

    $pokemon = mysqli_real_escape_string($conn, $pokemon);

    $result = mysqli_query($conn,"SELECT id FROM pokemon WHERE owner_id = $id AND id = $pokemon");

    if(mysqli_num_rows($result) == 0 && $pokemon != 0) { 

      $status = 5;

    }

  }

  foreach($_POST["partner"] as $pokemon) {

    $pokemon = mysqli_real_escape_string($conn, $pokemon);

    $result = mysqli_query($conn,"SELECT id FROM pokemon WHERE owner_id = $partner AND id = $pokemon");

    if(mysqli_num_rows($result) == 0 && $pokemon != 0) { 

      $status = 5;

    }

  }

  $starter_pokemon = json_encode($_POST["starter"]);

  $partner_pokemon = json_encode($_POST["partner"]);

  if($starter_pokemon == "[\"0\"]" && $partner_pokemon == "[\"0\"]") {

    echo "Sorry, one of you has to be trading something!";

  }

  $sql = "INSERT INTO trades (starter_id, starter_pokemon, partner_id, partner_pokemon, status) VALUES ($id, '".mysqli_real_escape_string($conn, $starter_pokemon)."', $partner, '".mysqli_real_escape_string($conn, $partner_pokemon)."', $status)";

  mysqli_query($conn,$sql);

  echo "Trade created!";

} else if(isset($_GET["id"])) {

  $trade = mysqli_real_escape_string($conn,$_GET["id"]);

  $sql = "SELECT * FROM trades WHERE trade_id = $trade";

  $result = mysqli_query($conn,$sql);

  $row = mysqli_fetch_assoc($result);

  $starter_pokemon = json_decode($row["starter_pokemon"]);

  $partner_pokemon = json_decode($row["partner_pokemon"]);

  echo "<h3>You are Trading:</h3>";

  foreach($partner_pokemon as $pokeid) {

    $pokeinfo = mysqli_fetch_assoc(mysqli_query($conn,"SELECT pokedex_id, gender, type, level FROM pokemon WHERE id = $pokeid"));

    $name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM pokedex WHERE id = {$pokeinfo["pokedex_id"]}"));

    $type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id = {$pokeinfo["type"]}"));

    echo $type["name"].$name["name"]." ({$pokeinfo["gender"]}) (Level:{$pokeinfo["level"]})<br />";

  }

  echo "<h3>Your Partner is Trading:</h3>";

  foreach($starter_pokemon as $pokeid) {

    $pokeinfo = mysqli_fetch_assoc(mysqli_query($conn,"SELECT pokedex_id, gender, type, level FROM pokemon WHERE id = $pokeid"));

    $name = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM pokedex WHERE id = {$pokeinfo["pokedex_id"]}"));

    $type = mysqli_fetch_assoc(mysqli_query($conn,"SELECT name FROM types WHERE id = {$pokeinfo["type"]}"));

    echo $type["name"].$name["name"]."({$pokeinfo["gender"]}) (Level:{$pokeinfo["level"]})<br />";

  }

?>

<br><br>

<a href=complete.php?id=<?php echo $row['trade_id']; ?>>Complete the trade!</a><br><a href=delete.php?id=<?php echo $row['trade_id']; ?>>Delete the trade!</a>

</table>
</li>

<?php

}

require_once("include/footer.php");

?>
