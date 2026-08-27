<?php
if (!isset($_GET['id'])) {
    echo "<div class='error'>No se ha especificado un rival para la batalla.</div>";
    return;
}

$target_id = (int)$_GET['id'];
$type = $_GET['type'] ?? 'trainer';
$r = 1;

if (isset($_GET['region'])) {
    $region = $_GET['region'];
    if ($region === 'kanto') { $r = 1; }
    elseif ($region === 'johto') { $r = 2; }
    elseif ($region === 'hoenn') { $r = 3; }
    elseif ($region === 'sinnoh') { $r = 4; }
    elseif ($region === 'unova') { $r = 5; }
}

if ($type === 'trainer') {
    if ($target_id === $id) {
        header("Location: members.php");
        exit();
    }
    $check = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM pokemon WHERE owner_id = $target_id AND slot = 1"));
} elseif ($type === 'team') {
    $check = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM teamrocket WHERE member_id = $target_id AND slot = 1"));
} elseif ($type === 'gym') {
    $check = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gym WHERE owner_id = '$target_id' AND region_id = '$r'"));
} else {
    $check = 0;
}

if ($check != 1) {
    echo "<div class='error'>That opponent does not exist or has no Pokémon ready for battle.</div>";
    return;
}

if ($type === 'trainer') {
    $opp_user = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM users WHERE id = '$target_id'"));
    $oppuser = $opp_user['username'] ?? 'Rival';
} elseif ($type === 'gym') {
    $opp_user = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM gym WHERE owner_id = '$target_id' AND region_id = '$r'"));
    $oppuser = $opp_user['name'] ?? 'Gym Leader';
} else {
    $oppuser = 'Team Rocket';
}

$ptn = (($_SESSION['t1n'] ?? '') === "Normal") ? '' : ($_SESSION['t1n'] ?? '');
$otn = (($_SESSION['t2n'] ?? '') === "Normal") ? '' : ($_SESSION['t2n'] ?? '');

$player_pokename = $_SESSION['pokemon1'] ?? 'Your Pokémon';
$enemy_pokename = $_SESSION['pokemon2'] ?? 'Opposing Pokémon';
$player_type = $_SESSION['t1n'] ?? 'Normal';
$enemy_type = $_SESSION['t2n'] ?? 'Normal';

// Moves definition
$move1 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$b1['move_slot_1']}")) ?: ['id' => 1, 'name' => 'Tackle', 'power' => 40];
$move2 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$b1['move_slot_2']}")) ?: ['id' => 1, 'name' => 'Quick Attack', 'power' => 40];
$move3 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$b1['move_slot_3']}")) ?: ['id' => 1, 'name' => 'Scratch', 'power' => 40];
$move4 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$b1['move_slot_4']}")) ?: ['id' => 1, 'name' => 'Slam', 'power' => 45];

$emove1 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$e1['move_slot_1']}")) ?: ['id' => 1, 'name' => 'Tackle', 'power' => 40];
$emove2 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$e1['move_slot_2']}")) ?: ['id' => 1, 'name' => 'Quick Attack', 'power' => 40];
$emove3 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$e1['move_slot_3']}")) ?: ['id' => 1, 'name' => 'Scratch', 'power' => 40];
$emove4 = mysqli_fetch_array(mysqli_query($conn, "SELECT * FROM moves WHERE id = {$e1['move_slot_4']}")) ?: ['id' => 1, 'name' => 'Slam', 'power' => 45];

$movename1 = $move1['name'];
$movename2 = $move2['name'];
$movename3 = $move3['name'];
$movename4 = $move4['name'];
$emovename1 = $emove1['name'];
$emovename2 = $emove2['name'];
$emovename3 = $emove3['name'];
$emovename4 = $emove4['name'];

// AJAX Turn Handler
if (isset($_POST['ajax_fight'])) {
    header('Content-Type: application/json; charset=utf-8');
    
    $_SESSION['battle_data'] = $target_id;
    $x = (int)($_POST['MouseX'] ?? 0);
    $y = (int)($_POST['MouseY'] ?? 0);
    $date = date('D, d M Y H:i:s');
    db_query($conn, "INSERT INTO `battle_logs` (`user_id`, `x`, `y`, `time`) values (?, ?, ?, ?)", [$id, $x, $y, $date]);
    
    include 'moves.php';

    $first = ($b1['speed'] >= $e1['speed']) ? 'player' : 'enemy';
    $player_fainted = false;
    $enemy_fainted = false;

    if ($first === 'player') {
        $_SESSION['e_hp'] -= $randdam;
        if ($_SESSION['e_hp'] <= 0) {
            $_SESSION['e_hp'] = 0;
            $enemy_fainted = true;
        } else {
            $_SESSION['hp'] -= $enemydamage;
            if ($_SESSION['hp'] <= 0) {
                $_SESSION['hp'] = 0;
                $player_fainted = true;
            }
        }
    } else {
        $_SESSION['hp'] -= $enemydamage;
        if ($_SESSION['hp'] <= 0) {
            $_SESSION['hp'] = 0;
            $player_fainted = true;
        } else {
            $_SESSION['e_hp'] -= $randdam;
            if ($_SESSION['e_hp'] <= 0) {
                $_SESSION['e_hp'] = 0;
                $enemy_fainted = true;
            }
        }
    }

    $battle_status = 'continue';
    $rewards_html = '';

    if ($enemy_fainted) {
        $battle_status = 'won';
        $A = (($e1['level'] * 2) + 10);
        $C = ($e1['level'] + $b1['level'] + 10);
        $B = floor(($p2['exp'] ?? 50) * $e1['level'] / 5);
        $gained = floor((floor(sqrt($A) * ($A * $A)) * $B / (floor(sqrt($C)) * ($C * $C))) + 1);
        $moneygain = floor((($e1['level'] + $e1['level']) * 10) * 1);
        $texp = floor($gained * 1.25);

        $_SESSION['experience'] = ($_SESSION['experience'] ?? 0) + $texp;
        $_SESSION['money'] = ($_SESSION['money'] ?? 0) + $moneygain;

        db_query($conn, "UPDATE users SET battle = battle + 1, money = money + ?, experience = experience + ? WHERE id = ?", [$moneygain, $texp, $id]);
        db_query($conn, "UPDATE pokemon SET experience = experience + ? WHERE owner_id = ? AND slot = 1", [$gained, $id]);

        $rewards_html = "<div class='card success-card' style='margin-top: 15px; text-align: center;'>";
        $rewards_html .= "<h3 style='color: #10b981; margin: 0 0 8px;'><i class='fa-solid fa-trophy'></i> VICTORY!</h3>";
        $rewards_html .= "<p>You defeated " . e($enemy_pokename) . "!</p>";
        $rewards_html .= "<p><i class='fa-solid fa-money-bill-1'></i> <strong>Money won:</strong> $" . number_format($moneygain) . "<br>";
        $rewards_html .= "⭐ <strong>Pokémon EXP:</strong> +" . number_format($gained) . "<br>";
        $rewards_html .= "<i class='fa-solid fa-award'></i> <strong>Trainer EXP:</strong> +" . number_format($texp) . "</p>";

        if ($type === 'team') {
            db_query($conn, "UPDATE users SET hideout = 1 WHERE id = ?", [$id]);
            $rewards_html .= "<p style='color: #f59e0b;'><i class='fa-solid fa-lock-open'></i> You permanently unlocked the Team Rocket Hideout!</p>";
        }

        if ($type === 'gym') {
            $gym = db_fetch_one($conn, "SELECT badge, region_id FROM gym WHERE owner_id = ?", [$target_id]);
            if ($gym) {
                $has_badge = db_fetch_one($conn, "SELECT id FROM badges WHERE id = ? AND badge = ? AND region = ?", [$id, $gym['badge'], $gym['region_id']]);
                if (!$has_badge) {
                    db_query($conn, "INSERT INTO badges (id, badge, region) VALUES (?, ?, ?)", [$id, $gym['badge'], $gym['region_id']]);
                    $rewards_html .= "<p style='color: #fbbf24; font-weight: bold;'><i class='fa-solid fa-medal'></i> You earned an official Gym Badge!</p>";
                    $rewards_html .= "<img src='images/badges/" . e($gym['badge']) . ".png' style='height: 40px; filter: drop-shadow(0 2px 6px gold);'><br>";
                }
            }
        }
        $rewards_html .= "</div>";
        unset($_SESSION['battle_data']);
    } elseif ($player_fainted) {
        $battle_status = 'lost';
        $rewards_html = "<div class='error' style='margin-top: 15px; text-align: center;'>";
        $rewards_html .= "<h3 style='color: #ef4444; margin: 0 0 8px;'><i class='fa-solid fa-skull'></i> DEFEAT</h3>";
        $rewards_html .= "<p>Your Pokémon has fainted and cannot continue.</p>";
        $rewards_html .= "</div>";
        unset($_SESSION['battle_data']);
    }

    $restart_url = ($type === 'gym') 
        ? "battle.php?type=gym&id=$target_id&region=" . ($_GET['region'] ?? 'kanto')
        : "battle.php?type=$type&id=$target_id";

    echo json_encode([
        'status' => 'success',
        'first' => $first,
        'player_move' => $ac['name'] ?? 'Ataque',
        'player_damage' => $randdam,
        'player_eff' => $dam,
        'enemy_move' => $movename,
        'enemy_damage' => $enemydamage,
        'enemy_eff' => $odam,
        'hp' => $_SESSION['hp'],
        'mhp' => $_SESSION['mhp'],
        'e_hp' => $_SESSION['e_hp'],
        'e_mhp' => $_SESSION['e_mhp'],
        'battle_status' => $battle_status,
        'rewards_html' => $rewards_html,
        'restart_url' => $restart_url
    ]);
    exit();
}

// Traditional POST fallback handling
$status_msg = "Battle begins between " . e($player_pokename) . " and " . e($enemy_pokename) . "!";
if (isset($_POST['fight'])) {
    $_SESSION['battle_data'] = $target_id;
    include 'moves.php';

    if ($b1['speed'] >= $e1['speed']) {
        $_SESSION['e_hp'] -= $randdam;
        if ($_SESSION['e_hp'] < 0) { $_SESSION['e_hp'] = 0; }
        if ($_SESSION['e_hp'] > 0) {
            $_SESSION['hp'] -= $enemydamage;
            if ($_SESSION['hp'] < 0) { $_SESSION['hp'] = 0; }
        }
    } else {
        $_SESSION['hp'] -= $enemydamage;
        if ($_SESSION['hp'] < 0) { $_SESSION['hp'] = 0; }
        if ($_SESSION['hp'] > 0) {
            $_SESSION['e_hp'] -= $randdam;
            if ($_SESSION['e_hp'] < 0) { $_SESSION['e_hp'] = 0; }
        }
    }

    $status_msg = "Your $player_pokename used " . e($ac['name']) . " and dealt $randdam damage! " . e($dam) . "<br>";
    if ($_SESSION['e_hp'] > 0) {
        $status_msg .= "The opposing $enemy_pokename used " . e($movename) . " and dealt $enemydamage damage! " . e($odam);
    }
}

// Calculate percentages for initial load
$php_pct = max(0, min(100, floor(($_SESSION['hp'] / max(1, $_SESSION['mhp'])) * 100)));
$ehp_pct = max(0, min(100, floor(($_SESSION['e_hp'] / max(1, $_SESSION['e_mhp'])) * 100)));

$php_class = ($php_pct > 50) ? 'high' : (($php_pct > 20) ? 'medium' : 'low');
$ehp_class = ($ehp_pct > 50) ? 'high' : (($ehp_pct > 20) ? 'medium' : 'low');
?>

<div class="battle-arena-card" id="battle-arena">
    <!-- Battle Stage -->
    <div class="battle-stage">
        <!-- Player Zone -->
        <div class="combatant-zone player" id="zone-player">
            <div class="floating-dmg" id="dmg-player" style="display:none;"></div>
            <div class="combat-info-card">
                <div class="combat-info-header">
                    <strong><?php echo e($player_pokename); ?></strong>
                    <span style="color: #34d399; font-weight: bold;">Lv. <?php echo (int)$_SESSION['b1lvl']; ?></span>
                </div>
                <div class="hp-track">
                    <div class="hp-fill <?php echo $php_class; ?>" id="hp-bar-player" style="width: <?php echo $php_pct; ?>%;"></div>
                </div>
                <div style="font-size: 11px; text-align: right; margin-top: 4px; color: #94a3b8;">
                    HP: <span id="hp-text-player"><?php echo (int)$_SESSION['hp']; ?></span> / <?php echo (int)$_SESSION['mhp']; ?>
                </div>
            </div>
            <div class="pokemon-sprite-box">
                <img src="images/Pokemon/<?php echo e($player_type); ?>/<?php echo rawurlencode($player_pokename); ?>.png" class="pokemon-sprite" id="sprite-player" alt="<?php echo e($player_pokename); ?>">
            </div>
            <div class="podium-base"></div>
        </div>

        <!-- Enemy Zone -->
        <div class="combatant-zone enemy" id="zone-enemy">
            <div class="floating-dmg" id="dmg-enemy" style="display:none;"></div>
            <div class="combat-info-card">
                <div class="combat-info-header">
                    <strong><?php echo e($enemy_pokename); ?></strong>
                    <span style="color: #f87171; font-weight: bold;">Lv. <?php echo (int)$_SESSION['e1lvl']; ?></span>
                </div>
                <div class="hp-track">
                    <div class="hp-fill <?php echo $ehp_class; ?>" id="hp-bar-enemy" style="width: <?php echo $ehp_pct; ?>%;"></div>
                </div>
                <div style="font-size: 11px; text-align: right; margin-top: 4px; color: #94a3b8;">
                    HP: <span id="hp-text-enemy"><?php echo (int)$_SESSION['e_hp']; ?></span> / <?php echo (int)$_SESSION['e_mhp']; ?>
                </div>
            </div>
            <div class="pokemon-sprite-box">
                <img src="images/Pokemon/<?php echo e($enemy_type); ?>/<?php echo rawurlencode($enemy_pokename); ?>.png" class="pokemon-sprite" id="sprite-enemy" alt="<?php echo e($enemy_pokename); ?>">
            </div>
            <div class="podium-base enemy-base"></div>
        </div>
    </div>

    <!-- Battle Logs Feed -->
    <div class="battle-log-feed" id="battle-log">
        <?php echo $status_msg; ?>
    </div>

    <!-- End Game Banner (Hidden by default) -->
    <div id="battle-end-container" style="display: none;"></div>

    <!-- Interactive Moves Controls -->
    <?php if ($_SESSION['hp'] > 0 && $_SESSION['e_hp'] > 0): ?>
    <div id="controls-container">
        <form id="battle-form" method="POST" action="">
            <input type="hidden" name="MouseX" value="100">
            <input type="hidden" name="MouseY" value="100">
            <p style="margin: 0 0 8px; font-weight: 600; color: #93c5fd;">Select a Move:</p>
            <div class="moves-grid">
                <label class="move-btn selected">
                    <input type="radio" name="attack" value="<?php echo (int)$move1['id']; ?>" checked style="display: none;">
                    <strong><i class='fa-solid fa-crossed-swords'></i> <?php echo e($move1['name']); ?></strong><br>
                    <span style="font-size: 11px; opacity: 0.7;">Power: <?php echo (int)$move1['power']; ?></span>
                </label>
                <label class="move-btn">
                    <input type="radio" name="attack" value="<?php echo (int)$move2['id']; ?>" style="display: none;">
                    <strong><i class='fa-solid fa-crossed-swords'></i> <?php echo e($move2['name']); ?></strong><br>
                    <span style="font-size: 11px; opacity: 0.7;">Power: <?php echo (int)$move2['power']; ?></span>
                </label>
                <label class="move-btn">
                    <input type="radio" name="attack" value="<?php echo (int)$move3['id']; ?>" style="display: none;">
                    <strong><i class='fa-solid fa-crossed-swords'></i> <?php echo e($move3['name']); ?></strong><br>
                    <span style="font-size: 11px; opacity: 0.7;">Power: <?php echo (int)$move3['power']; ?></span>
                </label>
                <label class="move-btn">
                    <input type="radio" name="attack" value="<?php echo (int)$move4['id']; ?>" style="display: none;">
                    <strong><i class='fa-solid fa-crossed-swords'></i> <?php echo e($move4['name']); ?></strong><br>
                    <span style="font-size: 11px; opacity: 0.7;">Power: <?php echo (int)$move4['power']; ?></span>
                </label>
            </div>
            <div style="margin-top: 15px; text-align: center;">
                <button type="submit" name="fight" id="btn-attack" class="button" style="width: 100%; max-width: 300px; padding: 12px; font-size: 16px;">
                    <i class='fa-solid fa-bolt'></i> Attack!
                </button>
            </div>
        </form>
    </div>
    <?php else: ?>
        <div style="text-align: center; margin-top: 15px;">
            <?php 
                $retry_url = ($type === 'gym') 
                    ? "battle.php?type=gym&id=$target_id&region=" . ($_GET['region'] ?? 'kanto')
                    : "battle.php?type=$type&id=$target_id";
            ?>
            <a href="<?php echo $retry_url; ?>" class="button" style="display: inline-block; padding: 12px 24px;">Restart Battle</a>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const arena = document.getElementById("battle-arena");
    const form = document.getElementById("battle-form");
    const btnAttack = document.getElementById("btn-attack");
    const logBox = document.getElementById("battle-log");
    const spritePlayer = document.getElementById("sprite-player");
    const spriteEnemy = document.getElementById("sprite-enemy");
    const dmgPlayer = document.getElementById("dmg-player");
    const dmgEnemy = document.getElementById("dmg-enemy");
    const hpBarPlayer = document.getElementById("hp-bar-player");
    const hpBarEnemy = document.getElementById("hp-bar-enemy");
    const hpTextPlayer = document.getElementById("hp-text-player");
    const hpTextEnemy = document.getElementById("hp-text-enemy");
    const controls = document.getElementById("controls-container");
    const endContainer = document.getElementById("battle-end-container");

    // Move button selection styling
    const moveButtons = document.querySelectorAll(".move-btn");
    moveButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            moveButtons.forEach(b => b.classList.remove("selected"));
            btn.classList.add("selected");
        });
    });

    function updateHpBar(barElem, textElem, currentHp, maxHp) {
        const pct = Math.max(0, Math.min(100, Math.floor((currentHp / Math.max(1, maxHp)) * 100)));
        barElem.style.width = pct + "%";
        textElem.innerText = currentHp;

        barElem.classList.remove("high", "medium", "low");
        if (pct > 50) {
            barElem.classList.add("high");
        } else if (pct > 20) {
            barElem.classList.add("medium");
        } else {
            barElem.classList.add("low");
        }
    }

    function showFloatingDamage(elem, damage, isCritical = false) {
        elem.innerText = (isCritical ? "CRÍTICO! -" : "-") + damage + " HP";
        elem.className = "floating-dmg" + (isCritical ? " critical" : "");
        elem.style.display = "block";
        setTimeout(() => { elem.style.display = "none"; }, 1200);
    }

    if (!form) return;

    form.addEventListener("submit", function(e) {
        e.preventDefault();
        if (btnAttack.disabled) return;

        btnAttack.disabled = true;
        btnAttack.innerText = "Luchando...";

        const formData = new FormData(form);
        formData.append("ajax_fight", "1");

        fetch(window.location.href, {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status !== "success") {
                alert("Error processing turn");
                btnAttack.disabled = false;
                return;
            }

            // Sequence execution depending on speed
            if (data.first === "player") {
                // 1. Player attacks
                spritePlayer.classList.add("anim-player-attack");
                setTimeout(() => {
                    spritePlayer.classList.remove("anim-player-attack");
                    arena.classList.add("anim-shake");
                    spriteEnemy.classList.add("anim-hit");
                    showFloatingDamage(dmgEnemy, data.player_damage, (data.player_eff && data.player_eff.includes("Super")));
                    updateHpBar(hpBarEnemy, hpTextEnemy, data.e_hp, data.e_mhp);
                    logBox.innerHTML = "<i class='fa-solid fa-crossed-swords'></i> Your Pokémon used <strong>" + data.player_move + "</strong> and dealt <strong>" + data.player_damage + "</strong> damage! " + (data.player_eff ? "<em>" + data.player_eff + "</em>" : "");

                    setTimeout(() => {
                        arena.classList.remove("anim-shake");
                        spriteEnemy.classList.remove("anim-hit");

                        if (data.e_hp <= 0) {
                            // Enemy faints
                            spriteEnemy.classList.add("anim-faint");
                            logBox.innerHTML += "<br><i class='fa-solid fa-explosion'></i> The opposing Pokémon fainted!";
                            setTimeout(() => {
                                controls.style.display = "none";
                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:15px;'><a href='" + data.restart_url + "' class='button'>Continue</a></div>";
                                endContainer.style.display = "block";
                            }, 800);
                        } else {
                            // Enemy retaliates
                            setTimeout(() => {
                                spriteEnemy.classList.add("anim-enemy-attack");
                                setTimeout(() => {
                                    spriteEnemy.classList.remove("anim-enemy-attack");
                                    arena.classList.add("anim-shake");
                                    spritePlayer.classList.add("anim-hit");
                                    showFloatingDamage(dmgPlayer, data.enemy_damage);
                                    updateHpBar(hpBarPlayer, hpTextPlayer, data.hp, data.mhp);
                                    logBox.innerHTML += "<br><i class='fa-solid fa-bolt'></i> Opponent used <strong>" + data.enemy_move + "</strong> and dealt <strong>" + data.enemy_damage + "</strong> damage!";

                                    setTimeout(() => {
                                        arena.classList.remove("anim-shake");
                                        spritePlayer.classList.remove("anim-hit");

                                        if (data.hp <= 0) {
                                            spritePlayer.classList.add("anim-faint");
                                            setTimeout(() => {
                                                controls.style.display = "none";
                                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:15px;'><a href='" + data.restart_url + "' class='button'>Retry</a></div>";
                                                endContainer.style.display = "block";
                                            }, 800);
                                        } else {
                                            btnAttack.disabled = false;
                                            btnAttack.innerHTML = "<i class='fa-solid fa-bolt'></i> Attack!";
                                        }
                                    }, 450);
                                }, 300);
                            }, 400);
                        }
                    }, 550);
                }, 300);
            } else {
                // Enemy attacks first
                spriteEnemy.classList.add("anim-enemy-attack");
                setTimeout(() => {
                    spriteEnemy.classList.remove("anim-enemy-attack");
                    arena.classList.add("anim-shake");
                    spritePlayer.classList.add("anim-hit");
                    showFloatingDamage(dmgPlayer, data.enemy_damage);
                    updateHpBar(hpBarPlayer, hpTextPlayer, data.hp, data.mhp);
                    logBox.innerHTML = "<i class='fa-solid fa-bolt'></i> Opponent used <strong>" + data.enemy_move + "</strong> and dealt <strong>" + data.enemy_damage + "</strong> damage!";

                    setTimeout(() => {
                        arena.classList.remove("anim-shake");
                        spritePlayer.classList.remove("anim-hit");

                        if (data.hp <= 0) {
                            spritePlayer.classList.add("anim-faint");
                            logBox.innerHTML += "<br><i class='fa-solid fa-explosion'></i> Your Pokémon fainted!";
                            setTimeout(() => {
                                controls.style.display = "none";
                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:15px;'><a href='" + data.restart_url + "' class='button'>Retry</a></div>";
                                endContainer.style.display = "block";
                            }, 800);
                        } else {
                            // Player retaliates
                            setTimeout(() => {
                                spritePlayer.classList.add("anim-player-attack");
                                setTimeout(() => {
                                    spritePlayer.classList.remove("anim-player-attack");
                                    arena.classList.add("anim-shake");
                                    spriteEnemy.classList.add("anim-hit");
                                    showFloatingDamage(dmgEnemy, data.player_damage, (data.player_eff && data.player_eff.includes("Super")));
                                    updateHpBar(hpBarEnemy, hpTextEnemy, data.e_hp, data.e_mhp);
                                    logBox.innerHTML += "<br><i class='fa-solid fa-crossed-swords'></i> Your Pokémon used <strong>" + data.player_move + "</strong> and dealt <strong>" + data.player_damage + "</strong> damage! " + (data.player_eff ? "<em>" + data.player_eff + "</em>" : "");

                                    setTimeout(() => {
                                        arena.classList.remove("anim-shake");
                                        spriteEnemy.classList.remove("anim-hit");

                                        if (data.e_hp <= 0) {
                                            spriteEnemy.classList.add("anim-faint");
                                            setTimeout(() => {
                                                controls.style.display = "none";
                                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:15px;'><a href='" + data.restart_url + "' class='button'>Continue</a></div>";
                                                endContainer.style.display = "block";
                                            }, 800);
                                        } else {
                                            btnAttack.disabled = false;
                                            btnAttack.innerHTML = "<i class='fa-solid fa-bolt'></i> Attack!";
                                        }
                                    }, 450);
                                }, 300);
                            }, 400);
                        }
                    }, 550);
                }, 300);
            }
        })
        .catch(err => {
            console.error(err);
            btnAttack.disabled = false;
            btnAttack.innerHTML = "<i class='fa-solid fa-bolt'></i> Attack!";
        });
    });
});
</script>