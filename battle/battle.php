<?php
require_once __DIR__ . '/../include/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check player readiness
if (empty($player_ready)) {
    if (isset($_POST['ajax_fight'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => $player_error]);
        exit();
    }
    echo "<div class='card' style='background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 24px; text-align: center; margin: 20px auto; max-width: 550px;'>
            <i class='fa-solid fa-triangle-exclamation' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
            <h3 style='color: #ef4444; margin: 0 0 8px;'>Team Not Ready</h3>
            <p style='color: var(--text-muted); font-size: 14px; margin-bottom: 16px;'>" . ($player_error ?? 'No active Pokémon found.') . "</p>
            <a href='pokemoncenter.php' class='button' style='display: inline-block; padding: 10px 22px;'><i class='fa-solid fa-heart'></i> Manage Team in Pokémon Center</a>
          </div>";
    return;
}

// Check opponent readiness
if (empty($opponent_ready)) {
    if (isset($_POST['ajax_fight'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => $opponent_error]);
        exit();
    }
    $back_link = ($btype === 'gym') ? "gym.php?region=" . urlencode($region_name) : "members.php";
    echo "<div class='card' style='background: rgba(239, 68, 68, 0.12); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: var(--radius-md); padding: 24px; text-align: center; margin: 20px auto; max-width: 550px;'>
            <i class='fa-solid fa-skull' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
            <h3 style='color: #ef4444; margin: 0 0 8px;'>Opponent Unavailable</h3>
            <p style='color: var(--text-muted); font-size: 14px; margin-bottom: 16px;'>" . ($opponent_error ?? 'Invalid target.') . "</p>
            <a href='{$back_link}' class='button' style='display: inline-block; padding: 10px 22px;'><i class='fa-solid fa-arrow-left'></i> Go Back</a>
          </div>";
    return;
}

$player_pokename = $_SESSION['pokemon1'] ?? ($b1['nickname'] ?? 'Your Pokémon');
$enemy_pokename = $_SESSION['pokemon2'] ?? ($e1['nickname'] ?? 'Opposing Pokémon');
$player_type = $_SESSION['t1n'] ?? 'Normal';
$enemy_type = $_SESSION['t2n'] ?? 'Normal';

// Safe Moves definition
$move1 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($b1['move_slot_1'] ?? 1)]) ?: ['id' => 1, 'name' => 'Tackle', 'type' => 'Normal', 'power' => 35];
$move2 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($b1['move_slot_2'] ?? 2)]) ?: ['id' => 2, 'name' => 'Quick Attack', 'type' => 'Normal', 'power' => 40];
$move3 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($b1['move_slot_3'] ?? 3)]) ?: ['id' => 3, 'name' => 'Scratch', 'type' => 'Normal', 'power' => 40];
$move4 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($b1['move_slot_4'] ?? 4)]) ?: ['id' => 4, 'name' => 'Slam', 'type' => 'Normal', 'power' => 45];

$emove1 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($e1['move_slot_1'] ?? 1)]) ?: ['id' => 1, 'name' => 'Tackle', 'type' => 'Normal', 'power' => 35];
$emove2 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($e1['move_slot_2'] ?? 2)]) ?: ['id' => 2, 'name' => 'Quick Attack', 'type' => 'Normal', 'power' => 40];
$emove3 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($e1['move_slot_3'] ?? 3)]) ?: ['id' => 3, 'name' => 'Scratch', 'type' => 'Normal', 'power' => 40];
$emove4 = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [(int)($e1['move_slot_4'] ?? 4)]) ?: ['id' => 4, 'name' => 'Slam', 'type' => 'Normal', 'power' => 45];

// -------------------------------------------------------------
// AJAX Turn Handler
// -------------------------------------------------------------
if (isset($_POST['ajax_fight'])) {
    header('Content-Type: application/json; charset=utf-8');

    // Anti-bot click log
    $x = (int)($_POST['MouseX'] ?? 0);
    $y = (int)($_POST['MouseY'] ?? 0);
    $date_log = date('D, d M Y H:i:s');
    db_query($conn, "INSERT INTO `battle_logs` (`user_id`, `x`, `y`, `time`) VALUES (?, ?, ?, ?)", [$id, $x, $y, $date_log]);

    require_once __DIR__ . '/moves.php';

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
        $exp_base = (int)($p2['exp'] ?? 50);
        $lvl_enemy = (int)$e1['level'];
        $lvl_player = (int)$b1['level'];

        $A = (($lvl_enemy * 2) + 10);
        $C = ($lvl_enemy + $lvl_player + 10);
        $B = floor($exp_base * $lvl_enemy / 5);
        $gained = max(15, floor((floor(sqrt($A) * ($A * $A)) * $B / max(1, floor(sqrt($C)) * ($C * $C))) + 1));
        $moneygain = max(25, floor($lvl_enemy * 30));
        $texp = floor($gained * 1.25);

        $_SESSION['experience'] = ($_SESSION['experience'] ?? 0) + $texp;
        $_SESSION['money'] = ($_SESSION['money'] ?? 0) + $moneygain;

        db_query($conn, "UPDATE users SET battle = battle + 1, money = money + ?, experience = experience + ? WHERE id = ?", [$moneygain, $texp, $id]);
        db_query($conn, "UPDATE pokemon SET experience = experience + ? WHERE owner_id = ? AND slot = 1", [$gained, $id]);

        $rewards_html = "<div class='card success-card' style='margin-top: 15px; text-align: center; border: 1px solid #10b981;'>";
        $rewards_html .= "<h3 style='color: #10b981; margin: 0 0 10px; font-size: 18px;'><i class='fa-solid fa-trophy'></i> VICTORY!</h3>";
        $rewards_html .= "<p style='color: var(--text-main); margin-bottom: 12px;'>You defeated " . e($enemy_pokename) . "!</p>";
        $rewards_html .= "<div style='display: flex; justify-content: center; gap: 16px; flex-wrap: wrap; margin-bottom: 10px;'>";
        $rewards_html .= "<span style='color: #34d399;'><i class='fa-solid fa-money-bill-wave'></i> +$" . number_format($moneygain) . "</span>";
        $rewards_html .= "<span style='color: #60a5fa;'><i class='fa-solid fa-star'></i> +" . number_format($gained) . " Pokémon EXP</span>";
        $rewards_html .= "<span style='color: #f59e0b;'><i class='fa-solid fa-award'></i> +" . number_format($texp) . " Trainer EXP</span>";
        $rewards_html .= "</div>";

        if ($btype === 'team') {
            db_query($conn, "UPDATE users SET hideout = 1 WHERE id = ?", [$id]);
            $rewards_html .= "<p style='color: #f59e0b; margin-top: 8px;'><i class='fa-solid fa-lock-open'></i> You permanently unlocked the Team Rocket Hideout!</p>";
        }

        if ($btype === 'gym') {
            $badge_name = $e1['badge'] ?? '';
            $region_id = (int)$r;
            if ($badge_name !== '') {
                $has_badge = db_fetch_one($conn, "SELECT id FROM badges WHERE id = ? AND badge = ? AND region = ?", [$id, $badge_name, $region_id]);
                if (!$has_badge) {
                    db_query($conn, "INSERT INTO badges (id, badge, region) VALUES (?, ?, ?)", [$id, $badge_name, $region_id]);
                    $rewards_html .= "<div style='margin-top: 12px; padding: 10px; background: rgba(245, 158, 11, 0.15); border-radius: var(--radius-sm);'>";
                    $rewards_html .= "<p style='color: #fbbf24; font-weight: bold; margin: 0 0 6px;'><i class='fa-solid fa-medal'></i> Official Gym Badge Earned: " . e($badge_name) . " Badge!</p>";
                    $rewards_html .= "<img src='images/badges/" . e($badge_name) . ".png' style='height: 48px; filter: drop-shadow(0 2px 8px gold);' onerror=\"this.style.display='none'\">";
                    $rewards_html .= "</div>";
                }
            }
        }
        $rewards_html .= "</div>";

        // Reset session battle key on completion to ensure fresh start on replay
        unset($_SESSION['battle_key']);
    } elseif ($player_fainted) {
        $battle_status = 'lost';
        $rewards_html = "<div class='error' style='margin-top: 15px; text-align: center;'>";
        $rewards_html .= "<h3 style='color: #ef4444; margin: 0 0 8px; font-size: 18px;'><i class='fa-solid fa-skull'></i> DEFEAT</h3>";
        $rewards_html .= "<p>Your Pokémon has fainted and cannot continue fighting.</p>";
        $rewards_html .= "</div>";

        unset($_SESSION['battle_key']);
    }

    $restart_url = ($btype === 'gym') 
        ? "battle.php?type=gym&id={$target_id}&region=" . urlencode($region_name) . "&restart=1"
        : "battle.php?type={$btype}&id={$target_id}&restart=1";

    echo json_encode([
        'status' => 'success',
        'first' => $first,
        'player_move' => $ac['name'] ?? 'Tackle',
        'player_damage' => $randdam,
        'player_eff' => $dam,
        'player_speed' => (int)$b1['speed'],
        'player_type' => strtolower($ac['type'] ?? 'normal'),
        'enemy_move' => $movename,
        'enemy_damage' => $enemydamage,
        'enemy_eff' => $odam,
        'enemy_speed' => (int)$e1['speed'],
        'enemy_type' => strtolower($eac['type'] ?? 'normal'),
        'hp' => (int)$_SESSION['hp'],
        'mhp' => (int)$_SESSION['mhp'],
        'e_hp' => (int)$_SESSION['e_hp'],
        'e_mhp' => (int)$_SESSION['e_mhp'],
        'battle_status' => $battle_status,
        'rewards_html' => $rewards_html,
        'restart_url' => $restart_url
    ]);
    exit();
}

// -------------------------------------------------------------
// Traditional POST Fallback (Non-JS)
// -------------------------------------------------------------
$status_msg = "What will <strong>" . e($player_pokename) . "</strong> do?";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fight'])) {
    require_once __DIR__ . '/moves.php';

    if ($b1['speed'] >= $e1['speed']) {
        $_SESSION['e_hp'] = max(0, $_SESSION['e_hp'] - $randdam);
        if ($_SESSION['e_hp'] > 0) {
            $_SESSION['hp'] = max(0, $_SESSION['hp'] - $enemydamage);
        }
    } else {
        $_SESSION['hp'] = max(0, $_SESSION['hp'] - $enemydamage);
        if ($_SESSION['hp'] > 0) {
            $_SESSION['e_hp'] = max(0, $_SESSION['e_hp'] - $randdam);
        }
    }

    $status_msg = "Your <strong>" . e($player_pokename) . "</strong> used <strong>" . e($ac['name']) . "</strong> and dealt <strong>{$randdam}</strong> damage! " . e($dam) . "<br>";
    if ($_SESSION['e_hp'] > 0) {
        $status_msg .= "The opposing <strong>" . e($enemy_pokename) . "</strong> used <strong>" . e($movename) . "</strong> and dealt <strong>{$enemydamage}</strong> damage! " . e($odam);
    }
}

$php_pct = max(0, min(100, floor(($_SESSION['hp'] / max(1, $_SESSION['mhp'])) * 100)));
$ehp_pct = max(0, min(100, floor(($_SESSION['e_hp'] / max(1, $_SESSION['e_mhp'])) * 100)));

$php_class = ($php_pct > 50) ? 'high' : (($php_pct > 20) ? 'medium' : 'low');
$ehp_class = ($ehp_pct > 50) ? 'high' : (($ehp_pct > 20) ? 'medium' : 'low');

// Dynamic authentic battle background
$bg_image = ($btype === 'gym') ? 'images/battle/bg_gym.jpg' : 'images/battle/bg_field.jpg';
?>

<div class="pokemon-battle-console" id="battle-arena">
    <!-- Screen Bezel & Stage Viewport with Authentic Background -->
    <div class="battle-screen-viewport" style="background: url('<?php echo $bg_image; ?>') center bottom / cover no-repeat;">
        <!-- Top Toolbar: SFX Audio Toggle -->
        <div style="position: absolute; top: 12px; right: 14px; z-index: 30;">
            <button type="button" id="btn-sound-toggle" title="Toggle Sound Effects" style="background: rgba(15, 23, 42, 0.88); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 999px; color: #fbbf24; padding: 4px 10px; font-size: 11px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; backdrop-filter: blur(8px); box-shadow: 0 4px 12px rgba(0,0,0,0.4); transition: all 0.2s ease;">
                <i class="fa-solid fa-volume-high" id="sound-icon"></i>
                <span id="sound-text">SFX ON</span>
            </button>
        </div>

        <!-- Enemy HUD (Top Left) -->
        <div class="hud-plate enemy-hud" id="hud-enemy">
            <div class="hud-top-row">
                <span class="hud-name"><?php echo e($enemy_pokename); ?></span>
                <div style="display: flex; gap: 5px; align-items: center;">
                    <span style="font-size: 10px; color: #94a3b8; font-weight: 700;" title="Speed Stat">
                        <i class="fa-solid fa-gauge-high" style="color: #f87171;"></i> <?php echo (int)$e1['speed']; ?>
                    </span>
                    <span class="hud-level">Lv. <?php echo (int)$_SESSION['e1lvl']; ?></span>
                </div>
            </div>
            <div class="hud-hp-row">
                <span class="hp-badge">HP</span>
                <div class="hp-track">
                    <div class="hp-fill <?php echo $ehp_class; ?>" id="hp-bar-enemy" style="width: <?php echo $ehp_pct; ?>%;"></div>
                </div>
            </div>
            <div class="hud-hp-num">
                <span id="hp-text-enemy"><?php echo (int)$_SESSION['e_hp']; ?></span> / <?php echo (int)$_SESSION['e_mhp']; ?>
            </div>
        </div>

        <!-- Enemy Podium (Top Right) -->
        <div class="battle-podium enemy-podium" id="zone-enemy">
            <div class="floating-dmg" id="dmg-enemy" style="display: none;"></div>
            <div class="sprite-wrapper">
                <img src="images/Pokemon/<?php echo e($enemy_type); ?>/<?php echo rawurlencode($enemy_pokename); ?>.png" 
                     class="pokemon-sprite sprite-enemy" 
                     id="sprite-enemy" 
                     alt="<?php echo e($enemy_pokename); ?>"
                     onerror="this.src='images/Pokemon/Normal/<?php echo rawurlencode($enemy_pokename); ?>.png';">
            </div>
            <div class="podium-shadow enemy-shadow"></div>
        </div>

        <!-- Player Podium (Bottom Left) -->
        <div class="battle-podium player-podium" id="zone-player">
            <div class="floating-dmg" id="dmg-player" style="display: none;"></div>
            <div class="sprite-wrapper">
                <img src="images/Pokemon/<?php echo e($player_type); ?>/<?php echo rawurlencode($player_pokename); ?>.png" 
                     class="pokemon-sprite sprite-player" 
                     id="sprite-player" 
                     alt="<?php echo e($player_pokename); ?>"
                     onerror="this.src='images/Pokemon/Normal/<?php echo rawurlencode($player_pokename); ?>.png';">
            </div>
            <div class="podium-shadow player-shadow"></div>
        </div>

        <!-- Player HUD (Bottom Right) -->
        <div class="hud-plate player-hud" id="hud-player">
            <div class="hud-top-row">
                <span class="hud-name"><?php echo e($player_pokename); ?></span>
                <div style="display: flex; gap: 5px; align-items: center;">
                    <span style="font-size: 10px; color: #94a3b8; font-weight: 700;" title="Speed Stat">
                        <i class="fa-solid fa-gauge-high" style="color: #34d399;"></i> <?php echo (int)$b1['speed']; ?>
                    </span>
                    <span class="hud-level">Lv. <?php echo (int)$_SESSION['b1lvl']; ?></span>
                </div>
            </div>
            <div class="hud-hp-row">
                <span class="hp-badge">HP</span>
                <div class="hp-track">
                    <div class="hp-fill <?php echo $php_class; ?>" id="hp-bar-player" style="width: <?php echo $php_pct; ?>%;"></div>
                </div>
            </div>
            <div class="hud-hp-num">
                HP: <span id="hp-text-player"><?php echo (int)$_SESSION['hp']; ?></span> / <?php echo (int)$_SESSION['mhp']; ?>
            </div>
        </div>
    </div>

    <!-- Integrated Command Bar (Inside the Battle Console!) -->
    <div class="battle-command-dock">
        <!-- Message / Dialogue Box (Left) -->
        <div class="dialog-box" id="battle-log">
            <i class="fa-solid fa-comment-dots" style="color: #60a5fa; margin-right: 8px;"></i>
            <span>What will <strong><?php echo e($player_pokename); ?></strong> do?</span>
        </div>

        <!-- Moves Box / Action Controls (Right) -->
        <div class="action-box" id="controls-container">
            <?php if ($_SESSION['hp'] > 0 && $_SESSION['e_hp'] > 0): ?>
            <form id="battle-form" method="POST" action="">
                <input type="hidden" name="MouseX" value="100">
                <input type="hidden" name="MouseY" value="100">
                <input type="hidden" name="target_id" value="<?php echo (int)$target_id; ?>">
                <input type="hidden" name="type" value="<?php echo e($btype); ?>">
                <input type="hidden" name="region" value="<?php echo e($region_name); ?>">
                <input type="hidden" name="attack" id="input-attack-id" value="<?php echo (int)$move1['id']; ?>">
                <input type="hidden" name="fight" value="1">

                <div class="moves-command-grid">
                    <?php 
                    $moves = [$move1, $move2, $move3, $move4];
                    foreach ($moves as $m): 
                        $m_type = strtolower($m['type'] ?? 'normal');
                        $m_id = (int)$m['id'];
                        $m_power = (int)$m['power'];
                        $m_name = e($m['name']);
                    ?>
                        <button type="button" class="move-command-btn" data-move-id="<?php echo $m_id; ?>" data-move-type="<?php echo $m_type; ?>" title="<?php echo $m_name; ?>">
                            <div class="m-name"><?php echo $m_name; ?></div>
                            <div class="m-meta">
                                <span class="m-type-pill type-pill-<?php echo $m_type; ?>"><?php echo strtoupper($m['type'] ?? 'NORMAL'); ?></span>
                                <span class="m-power">PWR <?php echo $m_power; ?></span>
                            </div>
                        </button>
                    <?php endforeach; ?>
                </div>
            </form>
            <?php else: ?>
                <div style="display: flex; align-items: center; justify-content: center; height: 100%;">
                    <?php 
                        $retry_url = ($btype === 'gym') 
                            ? "battle.php?type=gym&id={$target_id}&region=" . urlencode($region_name) . "&restart=1"
                            : "battle.php?type={$btype}&id={$target_id}&restart=1";
                    ?>
                    <a href="<?php echo $retry_url; ?>" class="button" style="padding: 10px 24px; font-size: 13px;">
                        <i class="fa-solid fa-rotate-right"></i> Battle Again
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- End Game Overlay / Banner inside Command Dock -->
        <div id="battle-end-container" class="battle-end-dock" style="display: none;"></div>
    </div>
</div>

<script>
// Web Audio API Sound Synthesizer (Instant playback, retro Pokemon soundscape)
const AudioEngine = (function() {
    let ctx = null;
    let enabled = localStorage.getItem("pokemon_battle_sfx") !== "false";

    function getContext() {
        if (!ctx) {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (AudioCtx) ctx = new AudioCtx();
        }
        if (ctx && ctx.state === "suspended") {
            ctx.resume();
        }
        return ctx;
    }

    return {
        isEnabled() { return enabled; },
        toggle() {
            enabled = !enabled;
            localStorage.setItem("pokemon_battle_sfx", enabled);
            return enabled;
        },
        playAttack(type) {
            if (!enabled) return;
            const c = getContext();
            if (!c) return;
            const now = c.currentTime;
            const osc = c.createOscillator();
            const gain = c.createGain();
            osc.connect(gain);
            gain.connect(c.destination);

            if (['fire', 'water', 'electric', 'psychic', 'dragon', 'ice'].includes(type)) {
                // Special elemental beam / high sweep
                osc.type = "sawtooth";
                osc.frequency.setValueAtTime(950, now);
                osc.frequency.exponentialRampToValueAtTime(180, now + 0.26);
                gain.gain.setValueAtTime(0.3, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.26);
                osc.start(now);
                osc.stop(now + 0.26);
            } else {
                // Physical punch / tackle strike
                osc.type = "square";
                osc.frequency.setValueAtTime(320, now);
                osc.frequency.exponentialRampToValueAtTime(50, now + 0.18);
                gain.gain.setValueAtTime(0.4, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.18);
                osc.start(now);
                osc.stop(now + 0.18);
            }
        },
        playHit() {
            if (!enabled) return;
            const c = getContext();
            if (!c) return;
            const now = c.currentTime;
            const osc = c.createOscillator();
            const gain = c.createGain();
            osc.type = "triangle";
            osc.frequency.setValueAtTime(180, now);
            osc.frequency.exponentialRampToValueAtTime(35, now + 0.16);
            gain.gain.setValueAtTime(0.45, now);
            gain.gain.exponentialRampToValueAtTime(0.01, now + 0.16);
            osc.connect(gain);
            gain.connect(c.destination);
            osc.start(now);
            osc.stop(now + 0.16);
        },
        playSuperEffective() {
            if (!enabled) return;
            const c = getContext();
            if (!c) return;
            const now = c.currentTime;
            [300, 480].forEach(freq => {
                const osc = c.createOscillator();
                const gain = c.createGain();
                osc.type = "square";
                osc.frequency.setValueAtTime(freq, now);
                osc.frequency.exponentialRampToValueAtTime(40, now + 0.24);
                gain.gain.setValueAtTime(0.35, now);
                gain.gain.exponentialRampToValueAtTime(0.01, now + 0.24);
                osc.connect(gain);
                gain.connect(c.destination);
                osc.start(now);
                osc.stop(now + 0.24);
            });
        },
        playFaint() {
            if (!enabled) return;
            const c = getContext();
            if (!c) return;
            const now = c.currentTime;
            const osc = c.createOscillator();
            const gain = c.createGain();
            osc.type = "sawtooth";
            osc.frequency.setValueAtTime(380, now);
            osc.frequency.exponentialRampToValueAtTime(45, now + 0.55);
            gain.gain.setValueAtTime(0.3, now);
            gain.gain.exponentialRampToValueAtTime(0.01, now + 0.55);
            osc.connect(gain);
            gain.connect(c.destination);
            osc.start(now);
            osc.stop(now + 0.55);
        },
        playVictory() {
            if (!enabled) return;
            const c = getContext();
            if (!c) return;
            const now = c.currentTime;
            // 8-bit Victory fanfare notes: C5, E5, G5, C6
            const notes = [523.25, 659.25, 783.99, 1046.50];
            notes.forEach((freq, idx) => {
                const osc = c.createOscillator();
                const gain = c.createGain();
                osc.type = "triangle";
                osc.frequency.setValueAtTime(freq, now + (idx * 0.12));
                gain.gain.setValueAtTime(0.25, now + (idx * 0.12));
                gain.gain.exponentialRampToValueAtTime(0.01, now + (idx * 0.12) + 0.22);
                osc.connect(gain);
                gain.connect(c.destination);
                osc.start(now + (idx * 0.12));
                osc.stop(now + (idx * 0.12) + 0.25);
            });
        },
        playClick() {
            if (!enabled) return;
            const c = getContext();
            if (!c) return;
            const now = c.currentTime;
            const osc = c.createOscillator();
            const gain = c.createGain();
            osc.type = "sine";
            osc.frequency.setValueAtTime(850, now);
            gain.gain.setValueAtTime(0.12, now);
            gain.gain.exponentialRampToValueAtTime(0.01, now + 0.05);
            osc.connect(gain);
            gain.connect(c.destination);
            osc.start(now);
            osc.stop(now + 0.05);
        }
    };
})();

document.addEventListener("DOMContentLoaded", function() {
    const arena = document.getElementById("battle-arena");
    const form = document.getElementById("battle-form");
    const attackInput = document.getElementById("input-attack-id");
    const moveButtons = document.querySelectorAll(".move-command-btn");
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
    const btnSoundToggle = document.getElementById("btn-sound-toggle");
    const soundIcon = document.getElementById("sound-icon");
    const soundText = document.getElementById("sound-text");

    let isBattling = false;
    const playerPokeName = "<?php echo addslashes(e($player_pokename)); ?>";

    // Initialize Audio Toggle state
    function updateSoundUI(on) {
        if (soundIcon && soundText) {
            soundIcon.className = on ? "fa-solid fa-volume-high" : "fa-solid fa-volume-xmark";
            soundText.innerText = on ? "SFX ON" : "SFX OFF";
            btnSoundToggle.style.color = on ? "#fbbf24" : "#94a3b8";
        }
    }
    updateSoundUI(AudioEngine.isEnabled());

    if (btnSoundToggle) {
        btnSoundToggle.addEventListener("click", function() {
            const newState = AudioEngine.toggle();
            updateSoundUI(newState);
            if (newState) AudioEngine.playClick();
        });
    }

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

    function showFloatingDamage(elem, damage, isCritical) {
        elem.innerText = (isCritical ? "SUPER! -" : "-") + damage + " HP";
        elem.className = "floating-dmg" + (isCritical ? " critical" : "");
        elem.style.display = "block";
        setTimeout(() => { elem.style.display = "none"; }, 1100);
    }

    function setButtonsDisabled(disabled) {
        moveButtons.forEach(btn => {
            btn.disabled = disabled;
        });
    }

    if (!form || moveButtons.length === 0) return;

    moveButtons.forEach(btn => {
        btn.addEventListener("click", function() {
            if (isBattling) return;

            const moveId = btn.getAttribute("data-move-id");
            const moveType = btn.getAttribute("data-move-type") || "normal";
            if (attackInput) {
                attackInput.value = moveId;
            }

            AudioEngine.playClick();
            executeAttackTurn(btn, moveType);
        });
    });

    function executeAttackTurn(clickedBtn, moveType) {
        isBattling = true;
        setButtonsDisabled(true);

        const originalBtnContent = clickedBtn.innerHTML;
        clickedBtn.innerHTML = "<div style='display:flex;align-items:center;justify-content:center;height:100%;font-size:11px;'><i class='fa-solid fa-spinner fa-spin' style='margin-right:6px;'></i> Striking...</div>";

        const formData = new FormData(form);
        formData.append("ajax_fight", "1");

        fetch("battle.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.status !== "success") {
                alert(data.message || "Error processing battle turn");
                clickedBtn.innerHTML = originalBtnContent;
                setButtonsDisabled(false);
                isBattling = false;
                return;
            }

            const isSuperPlayer = data.player_eff && data.player_eff.includes("Super");
            const isSuperEnemy = data.enemy_eff && data.enemy_eff.includes("Super");

            if (data.first === "player") {
                // 1. Player attacks first
                AudioEngine.playAttack(data.player_type || moveType);
                spritePlayer.classList.add("anim-player-attack");
                logBox.innerHTML = "<span><i class='fa-solid fa-gauge-high' style='color:#34d399; margin-right:5px;'></i> <strong>" + playerPokeName + "</strong> is faster (Speed " + data.player_speed + " vs " + data.enemy_speed + ") and uses <strong>" + data.player_move + "</strong>!</span>";

                setTimeout(() => {
                    spritePlayer.classList.remove("anim-player-attack");
                    arena.classList.add("anim-shake");
                    spriteEnemy.classList.add("anim-hit");
                    if (isSuperPlayer) {
                        AudioEngine.playSuperEffective();
                    } else {
                        AudioEngine.playHit();
                    }
                    showFloatingDamage(dmgEnemy, data.player_damage, isSuperPlayer);
                    updateHpBar(hpBarEnemy, hpTextEnemy, data.e_hp, data.e_mhp);

                    let logDetails = "<span><i class='fa-solid fa-burst' style='color:#38bdf8; margin-right:5px;'></i> <strong>" + playerPokeName + "</strong> dealt <strong>" + data.player_damage + "</strong> damage! ";
                    if (data.player_eff) {
                        logDetails += "<span style='color:#fbbf24;'><em>" + data.player_eff + "</em></span>";
                    }
                    logDetails += "</span>";
                    logBox.innerHTML = logDetails;

                    setTimeout(() => {
                        arena.classList.remove("anim-shake");
                        spriteEnemy.classList.remove("anim-hit");

                        if (data.e_hp <= 0) {
                            // Enemy fainted
                            AudioEngine.playFaint();
                            spriteEnemy.classList.add("anim-faint");
                            logBox.innerHTML = "<span><i class='fa-solid fa-trophy' style='color:#fbbf24; margin-right:6px;'></i> <strong>The opposing Pokémon fainted! Victory!</strong></span>";
                            setTimeout(() => {
                                AudioEngine.playVictory();
                                controls.style.display = "none";
                                logBox.style.display = "none";
                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:14px;'><a href='" + data.restart_url + "' class='button' style='padding: 10px 24px; font-size: 13px;'><i class='fa-solid fa-arrow-right'></i> Continue</a></div>";
                                endContainer.style.display = "block";
                            }, 700);
                        } else {
                            // Enemy counters
                            setTimeout(() => {
                                AudioEngine.playAttack(data.enemy_type || 'normal');
                                spriteEnemy.classList.add("anim-enemy-attack");
                                setTimeout(() => {
                                    spriteEnemy.classList.remove("anim-enemy-attack");
                                    arena.classList.add("anim-shake");
                                    spritePlayer.classList.add("anim-hit");
                                    if (isSuperEnemy) {
                                        AudioEngine.playSuperEffective();
                                    } else {
                                        AudioEngine.playHit();
                                    }
                                    showFloatingDamage(dmgPlayer, data.enemy_damage, isSuperEnemy);
                                    updateHpBar(hpBarPlayer, hpTextPlayer, data.hp, data.mhp);

                                    let enemyLog = "<span><i class='fa-solid fa-fire' style='color:#f87171; margin-right:5px;'></i> Opponent used <strong>" + data.enemy_move + "</strong> for <strong>" + data.enemy_damage + "</strong> dmg! ";
                                    if (data.enemy_eff) {
                                        enemyLog += "<span style='color:#fbbf24;'><em>" + data.enemy_eff + "</em></span>";
                                    }
                                    enemyLog += "</span>";
                                    logBox.innerHTML = enemyLog;

                                    setTimeout(() => {
                                        arena.classList.remove("anim-shake");
                                        spritePlayer.classList.remove("anim-hit");

                                        if (data.hp <= 0) {
                                            AudioEngine.playFaint();
                                            spritePlayer.classList.add("anim-faint");
                                            logBox.innerHTML = "<span><i class='fa-solid fa-skull' style='color:#ef4444; margin-right:6px;'></i> <strong>Your Pokémon fainted!</strong></span>";
                                            setTimeout(() => {
                                                controls.style.display = "none";
                                                logBox.style.display = "none";
                                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:14px;'><a href='" + data.restart_url + "' class='button' style='padding: 10px 24px; font-size: 13px;'><i class='fa-solid fa-rotate-right'></i> Retry Battle</a></div>";
                                                endContainer.style.display = "block";
                                            }, 700);
                                        } else {
                                            clickedBtn.innerHTML = originalBtnContent;
                                            setButtonsDisabled(false);
                                            isBattling = false;
                                        }
                                    }, 400);
                                }, 300);
                            }, 400);
                        }
                    }, 500);
                }, 300);
            } else {
                // 2. Enemy attacks first due to higher speed
                AudioEngine.playAttack(data.enemy_type || 'normal');
                spriteEnemy.classList.add("anim-enemy-attack");
                logBox.innerHTML = "<span><i class='fa-solid fa-gauge-high' style='color:#f87171; margin-right:5px;'></i> Opponent strikes first due to higher Speed (" + data.enemy_speed + " vs " + data.player_speed + ") with <strong>" + data.enemy_move + "</strong>!</span>";

                setTimeout(() => {
                    spriteEnemy.classList.remove("anim-enemy-attack");
                    arena.classList.add("anim-shake");
                    spritePlayer.classList.add("anim-hit");
                    if (isSuperEnemy) {
                        AudioEngine.playSuperEffective();
                    } else {
                        AudioEngine.playHit();
                    }
                    showFloatingDamage(dmgPlayer, data.enemy_damage, isSuperEnemy);
                    updateHpBar(hpBarPlayer, hpTextPlayer, data.hp, data.mhp);

                    setTimeout(() => {
                        arena.classList.remove("anim-shake");
                        spritePlayer.classList.remove("anim-hit");

                        if (data.hp <= 0) {
                            // Player fainted
                            AudioEngine.playFaint();
                            spritePlayer.classList.add("anim-faint");
                            logBox.innerHTML = "<span><i class='fa-solid fa-skull' style='color:#ef4444; margin-right:6px;'></i> <strong>Your Pokémon fainted!</strong></span>";
                            setTimeout(() => {
                                controls.style.display = "none";
                                logBox.style.display = "none";
                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:14px;'><a href='" + data.restart_url + "' class='button' style='padding: 10px 24px; font-size: 13px;'><i class='fa-solid fa-rotate-right'></i> Retry Battle</a></div>";
                                endContainer.style.display = "block";
                            }, 700);
                        } else {
                            // Player counter-attacks
                            setTimeout(() => {
                                AudioEngine.playAttack(data.player_type || moveType);
                                spritePlayer.classList.add("anim-player-attack");
                                setTimeout(() => {
                                    spritePlayer.classList.remove("anim-player-attack");
                                    arena.classList.add("anim-shake");
                                    spriteEnemy.classList.add("anim-hit");
                                    if (isSuperPlayer) {
                                        AudioEngine.playSuperEffective();
                                    } else {
                                        AudioEngine.playHit();
                                    }
                                    showFloatingDamage(dmgEnemy, data.player_damage, isSuperPlayer);
                                    updateHpBar(hpBarEnemy, hpTextEnemy, data.e_hp, data.e_mhp);

                                    let pLog = "<span><i class='fa-solid fa-bolt' style='color:#38bdf8; margin-right:5px;'></i> <strong>" + playerPokeName + "</strong> counter-attacked with <strong>" + data.player_move + "</strong> for <strong>" + data.player_damage + "</strong> dmg! ";
                                    if (data.player_eff) {
                                        pLog += "<span style='color:#fbbf24;'><em>" + data.player_eff + "</em></span>";
                                    }
                                    pLog += "</span>";
                                    logBox.innerHTML = pLog;

                                    setTimeout(() => {
                                        arena.classList.remove("anim-shake");
                                        spriteEnemy.classList.remove("anim-hit");

                                        if (data.e_hp <= 0) {
                                            AudioEngine.playFaint();
                                            spriteEnemy.classList.add("anim-faint");
                                            logBox.innerHTML = "<span><i class='fa-solid fa-trophy' style='color:#fbbf24; margin-right:6px;'></i> <strong>The opposing Pokémon fainted! Victory!</strong></span>";
                                            setTimeout(() => {
                                                AudioEngine.playVictory();
                                                controls.style.display = "none";
                                                logBox.style.display = "none";
                                                endContainer.innerHTML = data.rewards_html + "<div style='text-align:center; margin-top:14px;'><a href='" + data.restart_url + "' class='button' style='padding: 10px 24px; font-size: 13px;'><i class='fa-solid fa-arrow-right'></i> Continue</a></div>";
                                                endContainer.style.display = "block";
                                            }, 700);
                                        } else {
                                            clickedBtn.innerHTML = originalBtnContent;
                                            setButtonsDisabled(false);
                                            isBattling = false;
                                        }
                                    }, 400);
                                }, 300);
                            }, 400);
                        }
                    }, 500);
                }, 300);
            }
        })
        .catch(err => {
            console.error("Battle turn error:", err);
            clickedBtn.innerHTML = originalBtnContent;
            setButtonsDisabled(false);
            isBattling = false;
        });
    }
});
</script>