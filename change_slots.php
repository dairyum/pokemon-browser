<?php require('include/top_header.php'); ?> 
	<div class='header'>Change Slot</div>
	<div class='main'>
	<table><tr><td class="into">
<?php
	if(isset($_GET["pokemon_id"]) && isset($_GET["slot"]) && is_numeric($_GET["pokemon_id"]) && is_numeric($_GET["slot"])) {
		$slot = intval($_GET["slot"]);
		$pokemon_id = intval($_GET["pokemon_id"]);
		$query = mysqli_query($conn,"SELECT owner_id FROM pokemon WHERE id = $pokemon_id");
		$row = mysqli_fetch_assoc($query);
		if($row["owner_id"] == $id) {
			if($slot != 1 && $slot != 2) {
				$valid_slot = floor($slot-1);
				$slot1 = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM pokemon WHERE slot = $valid_slot AND owner_id = $id"));
				if($slot1 != 0) {
					mysqli_query($conn,"UPDATE pokemon SET slot = 7 WHERE slot = $slot AND owner_id = $id");
					mysqli_query($conn,"UPDATE pokemon SET slot = $slot WHERE id = $pokemon_id");
					echo "You have changed the slots!";
				} else {
					echo "<b>You cannot put your pokemon there!</b>";
				}
			} else {
				mysqli_query($conn,"UPDATE pokemon SET slot = 7 WHERE slot = $slot AND owner_id = $id");
				mysqli_query($conn,"UPDATE pokemon SET slot = $slot WHERE id = $pokemon_id");
				echo "You have changed the slots!";
			}
		} else {
			echo "Thief! This Pokemon doesn't belong to you!";
		}
	}
?>
</td></tr></table>

<script language="javascript">
location.replace("pokemoncenter.php");
</script>

<meta http-equiv="refresh" content="2; url=pokemoncenter.php">

<a href="box.php"></a>

<?php require('include/footer.php');?>