<?php
require_once __DIR__ . '/../include/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$id = (int)($_SESSION['id'] ?? 0);
if ($id <= 0) {
    return;
}

$target_id = (int)($_GET['id'] ?? ($_POST['target_id'] ?? 0));
$btype = $_GET['type'] ?? ($_POST['type'] ?? 'trainer');
$region_name = strtolower(trim($_GET['region'] ?? ($_POST['region'] ?? 'kanto')));

$region_map = [
    'kanto' => 1,
    'johto' => 2,
    'hoenn' => 3,
    'sinnoh' => 4,
    'unova' => 5
];
$r = $region_map[$region_name] ?? 1;

$player_ready = true;
$opponent_ready = true;
$player_error = '';
$opponent_error = '';

// 1. Fetch Player's Pokémon in Slot 1 (or first available active team member)
$b1 = db_fetch_one($conn, "SELECT * FROM pokemon WHERE owner_id = ? AND slot = 1", [$id]);
if (!$b1) {
    $b1 = db_fetch_one($conn, "SELECT * FROM pokemon WHERE owner_id = ? AND slot BETWEEN 1 AND 6 ORDER BY slot ASC LIMIT 1", [$id]);
}
if (!$b1) {
    $player_ready = false;
    $player_error = "You do not have any Pokémon in your active team (Slots 1-6). Please visit your <a href='box.php' style='color:#60a5fa; font-weight:700; text-decoration:underline;'>Pokémon Box</a> to assign a Pokémon to your team.";
    return;
}

// Ensure player Pokémon stats are valid
$b1['level'] = max(1, (int)($b1['level'] ?? 5));
$b1['attack'] = max(1, (int)($b1['attack'] ?? 15));
$b1['defense'] = max(1, (int)($b1['defense'] ?? 15));
$b1['speed'] = max(1, (int)($b1['speed'] ?? 15));
$b1['hp'] = max(10, (int)($b1['hp'] ?? 30));

// 2. Fetch Opponent Data
$e1 = null;
$oppuser = 'Opponent';

if ($btype === 'gym') {
    $e1 = db_fetch_one($conn, "SELECT * FROM gym WHERE owner_id = ? AND region_id = ? AND slot = 1", [$target_id, $r]);
    if (!$e1) {
        $e1 = db_fetch_one($conn, "SELECT * FROM gym WHERE owner_id = ? AND slot = 1", [$target_id]);
    }
    $oppuser = $e1['name'] ?? 'Gym Leader';
} elseif ($btype === 'team') {
    try {
        $e1 = db_fetch_one($conn, "SELECT * FROM teamrocket WHERE member_id = ? AND slot = 1", [$target_id]);
    } catch (\Throwable $th) {
        $e1 = null;
    }
    if (!$e1) {
        // Fallback default Team Rocket Grunt so battle is always accessible
        $e1 = [
            'pokedex_id' => 109,
            'name' => 'Team Rocket Grunt',
            'nickname' => 'Koffing',
            'type' => 1,
            'level' => 10,
            'gender' => 'Male',
            'slot' => 1,
            'attack' => 35,
            'defense' => 40,
            'hp' => 45,
            'speed' => 25,
            'spattack' => 30,
            'spdeffense' => 35,
            'move_slot_1' => 1,
            'move_slot_2' => 2,
            'move_slot_3' => 3,
            'move_slot_4' => 4
        ];
    }
    $oppuser = $e1['name'] ?? 'Team Rocket Grunt';
} elseif ($btype === 'trainer') {
    if ($target_id === $id) {
        $opponent_ready = false;
        $opponent_error = "You cannot battle against yourself!";
        return;
    }
    $e1 = db_fetch_one($conn, "SELECT * FROM pokemon WHERE owner_id = ? AND slot = 1", [$target_id]);
    $opp_info = db_fetch_one($conn, "SELECT username FROM users WHERE id = ?", [$target_id]);
    $oppuser = $opp_info['username'] ?? 'Trainer Rival';
}

if (!$e1) {
    $opponent_ready = false;
    $opponent_error = "The selected opponent does not exist or does not have a ready Pokémon in Slot 1.";
    return;
}

// Ensure opponent Pokémon stats are valid
$e1['level'] = max(1, (int)($e1['level'] ?? 5));
$e1['attack'] = max(1, (int)($e1['attack'] ?? 15));
$e1['defense'] = max(1, (int)($e1['defense'] ?? 15));
$e1['speed'] = max(1, (int)($e1['speed'] ?? 15));
$e1['hp'] = max(10, (int)($e1['hp'] ?? 30));

// 3. Fetch Pokédex data
$p1 = db_fetch_one($conn, "SELECT * FROM pokedex WHERE id = ?", [(int)$b1['pokedex_id']]) ?: [
    'name' => $b1['nickname'] ?? 'Your Pokémon',
    'type1' => 'Normal',
    'type2' => '',
    'exp' => 50
];

$p2 = db_fetch_one($conn, "SELECT * FROM pokedex WHERE id = ?", [(int)$e1['pokedex_id']]) ?: [
    'name' => ($btype === 'gym' ? ($e1['nickname'] ?? 'Gym Pokémon') : ($e1['nickname'] ?? 'Opponent Pokémon')),
    'type1' => 'Normal',
    'type2' => '',
    'exp' => 50
];

// 4. Fetch Type names
$t1_info = db_fetch_one($conn, "SELECT name FROM types WHERE id = ?", [(int)($b1['type'] ?? 1)]);
$t2_info = db_fetch_one($conn, "SELECT name FROM types WHERE id = ?", [(int)($e1['type'] ?? 1)]);
$t1_name = $t1_info['name'] ?? ($p1['type1'] ?? 'Normal');
$t2_name = $t2_info['name'] ?? ($p2['type1'] ?? 'Normal');

// 5. Unique Battle Identifier & Session Lifecycle Management
$current_battle_key = "{$btype}_{$target_id}_{$r}";
$is_new_battle = !isset($_SESSION['battle_key']) || $_SESSION['battle_key'] !== $current_battle_key || isset($_GET['restart']);
$is_finished = isset($_SESSION['hp'], $_SESSION['e_hp']) && ($_SESSION['hp'] <= 0 || $_SESSION['e_hp'] <= 0) && !isset($_POST['ajax_fight']);

if ($is_new_battle || $is_finished) {
    $_SESSION['battle_key'] = $current_battle_key;
    $_SESSION['hp'] = $b1['hp'];
    $_SESSION['mhp'] = $b1['hp'];
    $_SESSION['e_hp'] = $e1['hp'];
    $_SESSION['e_mhp'] = $e1['hp'];
}

$_SESSION['battle_key'] = $current_battle_key;
$_SESSION['b1lvl'] = (int)$b1['level'];
$_SESSION['e1lvl'] = (int)$e1['level'];
$_SESSION['t1n'] = $t1_name;
$_SESSION['t2n'] = $t2_name;
$_SESSION['pokemon1'] = $p1['name'] ?: ($b1['nickname'] ?: 'Your Pokémon');
$_SESSION['pokemon2'] = ($btype === 'gym') ? ($p2['name'] ?: ($e1['nickname'] ?: 'Gym Pokémon')) : ($p2['name'] ?: ($e1['nickname'] ?: 'Enemy Pokémon'));
?>