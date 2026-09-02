<?php
require_once __DIR__ . '/../include/db.php';

/**
 * Calculates Pokémon type effectiveness against single or dual-type defenders
 */
if (!function_exists('get_type_effectiveness')) {
    function get_type_effectiveness(mysqli $conn, string $move_type, string $def_type1, string $def_type2 = ''): array {
        static $eff_cache = [];
        
        $move_type = trim($move_type);
        if ($move_type === '') {
            $move_type = 'Normal';
        }

        if (!isset($eff_cache[$move_type])) {
            $row = db_fetch_one($conn, "SELECT * FROM `effective` WHERE `type` = ?", [$move_type]);
            $eff_cache[$move_type] = $row ?: [];
        }
        $eff_data = $eff_cache[$move_type];

        if (empty($eff_data)) {
            return ['mult' => 1.0, 'msg' => ''];
        }

        $calc_single = function(string $def_type) use ($eff_data): float {
            $def_type = trim($def_type);
            if ($def_type === '' || $def_type === '0') {
                return 1.0;
            }

            // 1. Immunity Check (Factor = 0)
            if (!empty($eff_data['none']) && $eff_data['none'] !== '0' && strcasecmp($eff_data['none'], $def_type) === 0) {
                return 0.0;
            }

            // 2. Super Effective Check (Factor = 2.0)
            for ($i = 1; $i <= 5; $i++) {
                $super_key = "super{$i}";
                if (!empty($eff_data[$super_key]) && $eff_data[$super_key] !== '0' && strcasecmp($eff_data[$super_key], $def_type) === 0) {
                    return 2.0;
                }
            }

            // 3. Not Very Effective Check (Factor = 0.5)
            for ($i = 1; $i <= 7; $i++) {
                $poor_key = "poor{$i}";
                if (!empty($eff_data[$poor_key]) && $eff_data[$poor_key] !== '0' && strcasecmp($eff_data[$poor_key], $def_type) === 0) {
                    return 0.5;
                }
            }

            // 4. Normal damage (Factor = 1.0)
            return 1.0;
        };

        $factor1 = $calc_single($def_type1);
        $factor2 = (!empty($def_type2) && strcasecmp($def_type1, $def_type2) !== 0) ? $calc_single($def_type2) : 1.0;

        $total_mult = $factor1 * $factor2;

        $msg = '';
        if ($total_mult <= 0.0) {
            $msg = 'It had no effect!';
        } elseif ($total_mult >= 2.0) {
            $msg = ($total_mult >= 4.0) ? "It's extremely effective! (4x)" : "It's Super Effective!";
        } elseif ($total_mult < 1.0) {
            $msg = "It's not very effective...";
        }

        return [
            'mult' => $total_mult,
            'msg' => $msg
        ];
    }
}

// -------------------------------------------------------------
// 1. Calculate Player's Attack
// -------------------------------------------------------------
$usermove_id = (int)($_POST['attack'] ?? 1);
$ac = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [$usermove_id]);
if (!$ac) {
    $ac = ['id' => 1, 'name' => 'Tackle', 'type' => 'Normal', 'power' => 40];
}

$player_power = max(10, (int)($ac['power'] ?? 40));
$player_attack = max(1, (int)($b1['attack'] ?? 15));
$enemy_defense = max(1, (int)($e1['defense'] ?? 15));
$player_lvl = max(1, (int)($b1['level'] ?? 5));

// Official Pokémon damage formula with 85-100% variance
$randol_player = mt_rand(85, 100);
$player_base_dmg = floor(((((2 * $player_lvl / 5 + 2) * $player_attack * $player_power / $enemy_defense) / 50) + 2) * $randol_player / 100);

$target_type1 = $p2['type1'] ?? 'Normal';
$target_type2 = $p2['type2'] ?? '';
$p_eff = get_type_effectiveness($conn, $ac['type'] ?? 'Normal', $target_type1, $target_type2);

$randdam = ($p_eff['mult'] > 0) ? max(1, (int)floor($player_base_dmg * $p_eff['mult'])) : 0;
$dam = $p_eff['msg'];

// -------------------------------------------------------------
// 2. Calculate Enemy's Attack
// -------------------------------------------------------------
$enemy_choice = mt_rand(1, 4);
$oppmove = ${"emove{$enemy_choice}"} ?? ($emove1 ?? ['id' => 1, 'name' => 'Tackle', 'type' => 'Normal', 'power' => 40]);
$movename = $oppmove['name'] ?? 'Tackle';

$enemy_power = max(10, (int)($oppmove['power'] ?? 40));
$enemy_attack = max(1, (int)($e1['attack'] ?? 15));
$player_defense = max(1, (int)($b1['defense'] ?? 15));
$enemy_lvl = max(1, (int)($e1['level'] ?? 5));

$randol_enemy = mt_rand(85, 100);
$enemy_base_dmg = floor(((((2 * $enemy_lvl / 5 + 2) * $enemy_attack * $enemy_power / $player_defense) / 50) + 2) * $randol_enemy / 100);

$player_type1 = $p1['type1'] ?? 'Normal';
$player_type2 = $p1['type2'] ?? '';
$e_eff = get_type_effectiveness($conn, $oppmove['type'] ?? 'Normal', $player_type1, $player_type2);

$enemydamage = ($e_eff['mult'] > 0) ? max(1, (int)floor($enemy_base_dmg * $e_eff['mult'])) : 0;
$odam = $e_eff['msg'];
?>