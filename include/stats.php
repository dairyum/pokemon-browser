<?php
require_once __DIR__ . '/db.php';

$pokemon = db_fetch_one($conn, "SELECT * FROM pokedex WHERE id = ?", [(int)($pokedex ?? 1)]);
$type = db_fetch_one($conn, "SELECT * FROM types WHERE id = ?", [(int)($Type ?? 1)]);

$HEALTH_POINT = (int)($pokemon['hp'] ?? 0);
$ATTACK = (int)($pokemon['attack'] ?? 0);
$DEFENCE = (int)($pokemon['def'] ?? 0);
$SPECIAL_ATTACK = (int)($pokemon['spattack'] ?? 0);
$SPECIAL_DEFENCE = (int)($pokemon['spdef'] ?? 0);
$SPEED = (int)($pokemon['speed'] ?? 0);

if (!function_exists('stats')) {
	function stats($base, $Level, $type) {
		$s = floor( ( ( ( ( 15 + ( 2 * (float)$base ) + 25 ) * (float)$Level ) / 100 ) + 5 ) * 1.1);
		return (int)$s;
	}
}

$level_val = (int)($level ?? 5);
$type_val = (int)($Type ?? 1);

$hp1 = floor( ( ( ( (15 + (2 * $HEALTH_POINT) + 25 + 100) * $level_val) / 100) + 10) );
$attack1 = stats($ATTACK, $level_val, $type_val);
$defence1 = stats($DEFENCE, $level_val, $type_val);
$SpAttack1 = stats($SPECIAL_ATTACK, $level_val, $type_val);
$SpDefence1 = stats($SPECIAL_DEFENCE, $level_val, $type_val);
$speed1 = stats($SPEED, $level_val, $type_val);

$hp = $hp1 + (int)($type['hp'] ?? 0);
$attack = $attack1 + (int)($type['attack'] ?? 0);
$defence = $defence1 + (int)($type['defense'] ?? 0);
$SpAttack = $SpAttack1 + (int)($type['spattack'] ?? 0);
$SpDefence = $SpDefence1 + (int)($type['spdeffense'] ?? 0);
$speed = $speed1 + (int)($type['speed'] ?? 0);
?>