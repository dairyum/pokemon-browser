<?php
include 'include/top_header.php';
?>
<?php
$tn = $_GET['id'];
$f = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM trades WHERE trade_id = $tn"));
if($f['status'] != 0)
{
echo "This trade has already been taken care of</table>";
include 'bottom_layout.php';
die();
}
if($f['partner_id'] != $id)
{
echo $f['partner_id'];
echo "<br>";
echo $id;
echo "Viewing other peoples trades is prohibited.";
include 'bottom_layout.php';
die();
}
else
{
if(isset($_POST["complete"]))
{
$afa = mysqli_query($conn,"UPDATE trades SET status = '1' WHERE trade_id = {$tn}");
$p = json_decode($f['starter_pokemon']);
$op = json_decode($f['partner_pokemon']);
foreach($p as $poke_id)
{
$a = mysqli_query($conn,"UPDATE pokemon SET owner_id = {$f['partner_id']} WHERE id = $poke_id");
}
foreach($op as $p_id)
{
$b = mysqli_query($conn,"UPDATE pokemon SET owner_id = {$f['starter_id']} WHERE id = $p_id");
}
echo "The trade has been completed!";
}
else
{
?>
<form action="" method=post>
<input type="submit" name="complete" value="Are you sure you want to complete this trade?">
</form>
<?php
}
}
?>
</table>
<?php
include 'include/footer.php';
?>