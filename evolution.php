<?php 
require_once 'include/top_header.php';

$page = "Evolution Center";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

// 1. Fetch player's active team pokemon (slots 1 to 6)
$team_pokemon = db_fetch_all($conn, "
    SELECT p.*, t.name as type_name, d.name as species_name, d.type1, d.type2
    FROM pokemon p
    LEFT JOIN types t ON p.type = t.id
    LEFT JOIN pokedex d ON p.pokedex_id = d.id
    WHERE p.owner_id = ? AND p.slot BETWEEN 1 AND 6
    ORDER BY p.slot ASC
", [$id]);

// Determine selected slot (default to first available team member)
$available_slots = array_column($team_pokemon, 'slot');
$selected_slot = isset($_GET['slot']) ? (int)$_GET['slot'] : 0;
if (!in_array($selected_slot, $available_slots) && !empty($available_slots)) {
    $selected_slot = (int)$available_slots[0];
}

// Find current selected pokemon
$current_pokemon = null;
foreach ($team_pokemon as $tp) {
    if ((int)$tp['slot'] === $selected_slot) {
        $current_pokemon = $tp;
        break;
    }
}

$evolution_msg = '';
$evolution_success = false;

// Handle Evolution Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['evolve_pokemon']) && $current_pokemon) {
    $target_epid = (int)($_POST['target_epid'] ?? 0);
    
    // Fetch valid evolution rule
    $evo_rule = db_fetch_one($conn, "
        SELECT e.*, d.name as target_name 
        FROM evolution e 
        LEFT JOIN pokedex d ON e.epid = d.id 
        WHERE e.pid = ? AND e.epid = ?
    ", [(int)$current_pokemon['pokedex_id'], $target_epid]);

    if (!$evo_rule) {
        $evolution_msg = "Invalid evolution path specified.";
    } else {
        $req_level = (int)$evo_rule['elevel'];
        $req_happiness = (int)$evo_rule['happiness'];
        $req_item = (int)$evo_rule['item'];

        $current_lvl = (int)$current_pokemon['level'];
        $current_happ = (int)$current_pokemon['hapiness'];
        $current_item = (int)$current_pokemon['item'];

        $meets_level = ($current_lvl >= $req_level);
        $meets_happ = ($current_happ >= $req_happiness);
        $meets_item = ($req_item === 0 || $current_item === $req_item);

        if (!$meets_level || !$meets_happ || !$meets_item) {
            $evolution_msg = "This Pokémon does not yet meet all the requirements to evolve!";
        } else {
            // Recalculate stats for the newly evolved form
            $pokedex = $target_epid;
            $Type = (int)$current_pokemon['type'];
            $level = $current_lvl;

            include 'include/stats.php';

            $new_name = $evo_rule['target_name'] ?? $evo_rule['ename'];
            $new_item = ($req_item > 0 && $current_item === $req_item) ? 0 : $current_item; // Consume held evolution stone if used

            // Update Pokémon in DB
            db_query($conn, "
                UPDATE pokemon SET 
                    pokedex_id = ?, 
                    nickname = ?, 
                    attack = ?, 
                    defense = ?, 
                    hp = ?, 
                    spdeffense = ?, 
                    spattack = ?, 
                    speed = ?,
                    item = ?
                WHERE id = ? AND owner_id = ?
            ", [
                $target_epid,
                $new_name,
                $attack,
                $defence,
                $hp,
                $SpDefence,
                $SpAttack,
                $speed,
                $new_item,
                (int)$current_pokemon['id'],
                $id
            ]);

            $evolution_success = true;
            $evolution_msg = "Incredible! Your <strong>" . e($current_pokemon['nickname']) . "</strong> has successfully evolved into <strong>" . e($new_name) . "</strong>!";

            // Refresh current pokemon record after evolution
            $current_pokemon = db_fetch_one($conn, "
                SELECT p.*, t.name as type_name, d.name as species_name, d.type1, d.type2
                FROM pokemon p
                LEFT JOIN types t ON p.type = t.id
                LEFT JOIN pokedex d ON p.pokedex_id = d.id
                WHERE p.id = ? AND p.owner_id = ?
            ", [(int)$current_pokemon['id'], $id]);
        }
    }
}

// Fetch possible evolutions for the currently selected Pokémon
$possible_evolutions = [];
if ($current_pokemon) {
    $possible_evolutions = db_fetch_all($conn, "
        SELECT e.*, d.name as target_name, d.type1 as target_type1, d.type2 as target_type2, i.name as req_item_name
        FROM evolution e
        LEFT JOIN pokedex d ON e.epid = d.id
        LEFT JOIN items i ON e.item = i.id
        WHERE e.pid = ?
    ", [(int)$current_pokemon['pokedex_id']]);
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></span>
        <span>Evolution Center</span>
    </div>
    <span class="ch-badge">Metamorphosis Lab</span>
</li>

<li class="main">
    <div style="max-width: 820px; margin: 15px auto;">
        <!-- Status Notification -->
        <?php if ($evolution_msg !== ''): ?>
            <div class="<?php echo $evolution_success ? 'card' : 'error'; ?>" style="margin-bottom: 18px; text-align: center; <?php echo $evolution_success ? 'border: 1px solid #10b981; background: rgba(16, 185, 129, 0.12);' : ''; ?>">
                <?php if ($evolution_success): ?>
                    <i class="fa-solid fa-sparkles" style="color: #34d399; font-size: 26px; margin-bottom: 6px; display: block;"></i>
                    <p style="color: #fff; margin: 0; font-size: 15px;"><?php echo $evolution_msg; ?></p>
                <?php else: ?>
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; margin-bottom: 6px; display: block;"></i>
                    <p style="margin: 0; font-size: 14px;"><?php echo e($evolution_msg); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Empty Team State -->
        <?php if (empty($team_pokemon)): ?>
            <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 40px 20px; text-align: center;">
                <i class="fa-solid fa-box-open" style="font-size: 44px; color: #94a3b8; margin-bottom: 14px; display: block;"></i>
                <h3 style="color: #fff; margin: 0 0 8px;">No Pokémon in Your Active Team</h3>
                <p style="color: var(--text-muted); font-size: 13px; max-width: 460px; margin: 0 auto 20px;">
                    You do not have any Pokémon in your active battle team (Slots 1-6). Place a Pokémon in your party from the Pokémon Box to evolve it.
                </p>
                <a href="box.php" class="button" style="padding: 10px 22px; font-size: 14px;">
                    <i class="fa-solid fa-box"></i> Go to Pokémon Box
                </a>
            </div>
        <?php else: ?>
            <!-- Team Selection Bar (Slots 1-6) -->
            <div style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 12px 14px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; gap: 8px;">
                    <span style="font-size: 12px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.5px;">
                        <i class="fa-solid fa-users"></i> Select Pokémon from Party
                    </span>
                    <span style="font-size: 11px; color: var(--text-muted);">Click a team member to check evolution paths</span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 10px;">
                    <?php foreach ($team_pokemon as $tp): 
                        $is_active = ((int)$tp['slot'] === $selected_slot);
                        $t_dexid = sprintf("%03d", (int)$tp["pokedex_id"]);
                        $t_type = $tp['type_name'] ?? 'Normal';
                    ?>
                        <a href="evolution.php?slot=<?php echo (int)$tp['slot']; ?>" 
                           style="display: flex; flex-direction: column; align-items: center; padding: 10px 6px; border-radius: var(--radius-sm); border: 1px solid <?php echo $is_active ? 'var(--primary)' : 'rgba(255,255,255,0.08)'; ?>; background: <?php echo $is_active ? 'rgba(59, 130, 246, 0.15)' : 'rgba(10, 15, 29, 0.5)'; ?>; text-decoration: none; transition: all 0.2s ease; box-shadow: <?php echo $is_active ? '0 0 12px rgba(59, 130, 246, 0.3)' : 'none'; ?>;">
                            <img src="images/icons/Normal/<?php echo $t_dexid; ?>.gif" 
                                 style="height: 32px; image-rendering: pixelated; margin-bottom: 4px;" 
                                 alt="<?php echo e($tp['nickname']); ?>"
                                 onerror="this.src='images/icons/Normal/001.gif';">
                            <span style="font-size: 11px; font-weight: 700; color: <?php echo $is_active ? '#60a5fa' : '#e2e8f0'; ?>; text-align: center; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 95px;">
                                <?php echo e($tp['nickname']); ?>
                            </span>
                            <span style="font-size: 9px; color: #94a3b8; margin-top: 2px;">
                                Slot #<?php echo (int)$tp['slot']; ?> &bull; Lv. <?php echo (int)$tp['level']; ?>
                            </span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Evolution Chamber -->
            <?php 
                $p_type_name = $current_pokemon['type_name'] ?? 'Normal';
                $p_species = $current_pokemon['species_name'] ?? $current_pokemon['nickname'];
                $current_sprite = "images/Pokemon/{$p_type_name}/{$p_species}.png";
                $fallback_current_sprite = "images/Pokemon/Normal/{$p_species}.png";
            ?>

            <div style="background: radial-gradient(circle at 50% 20%, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.98) 100%); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 24px; box-shadow: 0 16px 40px rgba(0,0,0,0.5);">
                <!-- Header of Selected Pokémon -->
                <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 16px; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 56px; height: 56px; border-radius: 50%; background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.3); display: flex; align-items: center; justify-content: center;">
                            <img src="<?php echo e($current_sprite); ?>" 
                                 style="max-width: 44px; max-height: 44px; object-fit: contain;" 
                                 alt="<?php echo e($p_species); ?>"
                                 onerror="this.src='<?php echo e($fallback_current_sprite); ?>';">
                        </div>
                        <div>
                            <h2 style="color: #fff; font-size: 19px; margin: 0 0 4px; font-family: var(--font-heading);">
                                <?php echo e($current_pokemon['nickname']); ?>
                            </h2>
                            <div style="display: flex; gap: 6px; align-items: center;">
                                <span style="font-size: 10px; font-weight: 800; background: rgba(59, 130, 246, 0.2); color: #60a5fa; padding: 2px 6px; border-radius: 4px;">
                                    <?php echo e($p_type_name); ?>
                                </span>
                                <span style="font-size: 11px; color: var(--text-muted);">
                                    Species: <?php echo e($p_species); ?> &bull; Slot <?php echo (int)$current_pokemon['slot']; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Current Stats Mini-HUD -->
                    <div style="display: flex; gap: 14px; background: rgba(10, 15, 29, 0.6); padding: 8px 16px; border-radius: var(--radius-sm); border: 1px solid rgba(255,255,255,0.06);">
                        <div style="text-align: center;">
                            <span style="font-size: 10px; color: #94a3b8; display: block;">Level</span>
                            <strong style="color: #fbbf24; font-size: 15px;">Lv. <?php echo (int)$current_pokemon['level']; ?></strong>
                        </div>
                        <div style="width: 1px; height: 28px; background: rgba(255,255,255,0.1);"></div>
                        <div style="text-align: center;">
                            <span style="font-size: 10px; color: #94a3b8; display: block;">Happiness</span>
                            <strong style="color: #ec4899; font-size: 15px;"><i class="fa-solid fa-heart" style="font-size: 11px;"></i> <?php echo (int)$current_pokemon['hapiness']; ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Evolution Pathways -->
                <?php if (empty($possible_evolutions)): ?>
                    <div style="text-align: center; padding: 35px 20px; background: rgba(10, 15, 29, 0.4); border-radius: var(--radius-md); border: 1px dashed rgba(255,255,255,0.1);">
                        <i class="fa-solid fa-crown" style="font-size: 34px; color: #fbbf24; margin-bottom: 12px; display: block;"></i>
                        <h4 style="color: #fff; margin: 0 0 6px;">Peak Evolutionary Stage</h4>
                        <p style="color: var(--text-muted); font-size: 13px; margin: 0;">
                            <strong><?php echo e($p_species); ?></strong> has reached its final evolution or does not possess further evolutionary paths.
                        </p>
                    </div>
                <?php else: ?>
                    <div style="display: flex; flex-direction: column; gap: 20px;">
                        <?php foreach ($possible_evolutions as $evo): 
                            $evo_target_name = $evo['target_name'] ?? $evo['ename'];
                            $req_lvl = (int)$evo['elevel'];
                            $req_happ = (int)$evo['happiness'];
                            $req_item = (int)$evo['item'];
                            $req_item_name = $evo['req_item_name'] ?? 'None';

                            $has_lvl = ((int)$current_pokemon['level'] >= $req_lvl);
                            $has_happ = ((int)$current_pokemon['hapiness'] >= $req_happ);
                            $has_item = ($req_item === 0 || (int)$current_pokemon['item'] === $req_item);
                            $can_evolve = ($has_lvl && $has_happ && $has_item);

                            $target_sprite = "images/Pokemon/{$p_type_name}/{$evo_target_name}.png";
                            $fallback_target_sprite = "images/Pokemon/Normal/{$evo_target_name}.png";
                        ?>
                            <div style="background: rgba(10, 15, 29, 0.7); border: 1px solid <?php echo $can_evolve ? 'rgba(16, 185, 129, 0.4)' : 'var(--border-subtle)'; ?>; border-radius: var(--radius-md); padding: 18px; display: grid; grid-template-columns: 140px 1fr 180px; gap: 20px; align-items: center; box-shadow: <?php echo $can_evolve ? '0 0 20px rgba(16, 185, 129, 0.15)' : 'none'; ?>;">
                                <!-- Current Sprite View -->
                                <div style="text-align: center;">
                                    <div style="width: 90px; height: 90px; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.03); border-radius: 50%;">
                                        <img src="<?php echo e($current_sprite); ?>" 
                                             style="max-width: 75px; max-height: 75px; object-fit: contain;" 
                                             alt="<?php echo e($p_species); ?>"
                                             onerror="this.src='<?php echo e($fallback_current_sprite); ?>';">
                                    </div>
                                    <span style="font-size: 12px; font-weight: 700; color: #fff; display: block;"><?php echo e($p_species); ?></span>
                                    <span style="font-size: 10px; color: var(--text-muted);">Current Form</span>
                                </div>

                                <!-- Evolution Requirements Pipeline -->
                                <div>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 12px;">
                                        <span style="font-size: 12px; font-weight: 800; color: #60a5fa; text-transform: uppercase;">
                                            <i class="fa-solid fa-arrow-right"></i> Evolves into <?php echo e($evo_target_name); ?>
                                        </span>
                                    </div>

                                    <div style="display: flex; flex-direction: column; gap: 8px;">
                                        <!-- Requirement 1: Level -->
                                        <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(15, 23, 42, 0.6); padding: 6px 12px; border-radius: 4px;">
                                            <span style="font-size: 12px; color: var(--text-main);">
                                                <i class="fa-solid fa-chart-simple" style="color: #fbbf24; margin-right: 6px;"></i> Level Requirement:
                                            </span>
                                            <span style="font-size: 12px; font-weight: 700; color: <?php echo $has_lvl ? '#34d399' : '#f87171'; ?>;">
                                                Lv. <?php echo (int)$current_pokemon['level']; ?> / <?php echo $req_lvl; ?> 
                                                <i class="fa-solid <?php echo $has_lvl ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                                            </span>
                                        </div>

                                        <!-- Requirement 2: Happiness -->
                                        <?php if ($req_happ > 0): ?>
                                            <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(15, 23, 42, 0.6); padding: 6px 12px; border-radius: 4px;">
                                                <span style="font-size: 12px; color: var(--text-main);">
                                                    <i class="fa-solid fa-heart" style="color: #ec4899; margin-right: 6px;"></i> Happiness Required:
                                                </span>
                                                <span style="font-size: 12px; font-weight: 700; color: <?php echo $has_happ ? '#34d399' : '#f87171'; ?>;">
                                                    <?php echo (int)$current_pokemon['hapiness']; ?> / <?php echo $req_happ; ?> 
                                                    <i class="fa-solid <?php echo $has_happ ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>

                                        <!-- Requirement 3: Held Item -->
                                        <?php if ($req_item > 0): ?>
                                            <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(15, 23, 42, 0.6); padding: 6px 12px; border-radius: 4px;">
                                                <span style="font-size: 12px; color: var(--text-main);">
                                                    <i class="fa-solid fa-gem" style="color: #818cf8; margin-right: 6px;"></i> Held Item:
                                                </span>
                                                <span style="font-size: 12px; font-weight: 700; color: <?php echo $has_item ? '#34d399' : '#f87171'; ?>;">
                                                    <?php echo e($req_item_name); ?> 
                                                    <i class="fa-solid <?php echo $has_item ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <!-- Target Form & Action Button -->
                                <div style="text-align: center; border-left: 1px solid rgba(255,255,255,0.06); padding-left: 16px;">
                                    <div style="width: 90px; height: 90px; margin: 0 auto 8px; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle, <?php echo $can_evolve ? 'rgba(16, 185, 129, 0.2)' : 'rgba(255,255,255,0.03)'; ?> 0%, transparent 70%); border-radius: 50%;">
                                        <img src="<?php echo e($target_sprite); ?>" 
                                             style="max-width: 75px; max-height: 75px; object-fit: contain; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.5));" 
                                             alt="<?php echo e($evo_target_name); ?>"
                                             onerror="this.src='<?php echo e($fallback_target_sprite); ?>';">
                                    </div>
                                    <span style="font-size: 13px; font-weight: 800; color: #38bdf8; display: block; margin-bottom: 10px;">
                                        <?php echo e($evo_target_name); ?>
                                    </span>

                                    <?php if ($can_evolve): ?>
                                        <form method="POST" action="evolution.php?slot=<?php echo (int)$selected_slot; ?>">
                                            <input type="hidden" name="evolve_pokemon" value="1">
                                            <input type="hidden" name="slot" value="<?php echo (int)$selected_slot; ?>">
                                            <input type="hidden" name="target_epid" value="<?php echo (int)$evo['epid']; ?>">
                                            <button type="submit" name="evolve_pokemon" class="button" style="width: 100%; padding: 8px 14px; font-size: 13px; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);">
                                                <i class="fa-solid fa-wand-magic-sparkles"></i> Evolve Now
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="button" disabled style="width: 100%; padding: 8px 12px; font-size: 11px; opacity: 0.5; cursor: not-allowed;">
                                            Requirements Unmet
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>