<?php
	include 'db.php';
	$pokemon = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '$pokedex'"));
$t = mysqli_query($conn,"SELECT * FROM types WHERE id = '$Type'")or die(mysqli_error($conn));
	$type = mysqli_fetch_array($t);
	$HEALTH_POINT = ($pokemon['hp'] + $type['hp']);
	$ATTACK = ($pokemon['attack'] + $type['attack']);
	$DEFENCE = ($pokemon['def'] + $type['defense']);
	$SPECIAL_ATTACK = ($pokemon['spattack'] + $type['spattack']);
	$SPECIAL_DEFENCE = ($pokemon['spdef'] + $type['spdeffense']);
	$SPEED = ($pokemon['speed'] + $type['speed']);
	function stats($base, $Level, $type) {
		$s = floor( ( ( ( ( 15 + ( 2 * $base ) + 25 ) * $Level ) / 100 ) + 5 ) * 1.1);
		return $s;
	}
	$hp = floor( ( ( ( (15 + (2 * $HEALTH_POINT) + 25 + 100) * $level) / 100) + 10) );
	$attack = stats("$ATTACK", "$level", "$Type");
	$defence = stats("$DEFENCE", "$level", "$Type");
	$SpAttack = stats("$SPECIAL_ATTACK", "$level", "$Type");
	$SpDefence = stats("$SPECIAL_DEFENCE", "$level", "$Type");
	$Speed = stats("$SPEED", "$level", "$Type");
?>