<?php 
require_once 'include/top_header.php';

$page = "Move Tutor Academy";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

$user_record = db_fetch_one($conn, "SELECT money FROM users WHERE id = ?", [$id]);
$current_money = (int)($user_record['money'] ?? 0);

// 1. Fetch player's active party pokemon (slots 1 to 6)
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

// Find currently selected pokemon
$current_pokemon = null;
foreach ($team_pokemon as $tp) {
    if ((int)$tp['slot'] === $selected_slot) {
        $current_pokemon = $tp;
        break;
    }
}

$notice_msg = '';
$notice_success = false;

// Handle Move Change Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_move']) && $current_pokemon) {
    $slot_to_replace = (int)($_POST['target_slot'] ?? 1);
    $new_move_id = (int)($_POST['new_move_id'] ?? 0);

    if ($slot_to_replace < 1 || $slot_to_replace > 4) {
        $notice_msg = "Please select a valid move slot (1, 2, 3, or 4) to replace.";
    } else {
        $new_move = db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [$new_move_id]);
        if (!$new_move) {
            $notice_msg = "Please choose a valid move from the academy catalog.";
        } else {
            $move_cost = max(10, (int)$new_move['pp']);
            if ($current_money < $move_cost) {
                $notice_msg = "Insufficient funds! You need $" . number_format($move_cost) . " P$ to teach this move, but only have $" . number_format($current_money) . " P$.";
            } else {
                $slot_col = "move_slot_" . $slot_to_replace;
                
                // Update pokemon move
                db_query($conn, "UPDATE pokemon SET {$slot_col} = ? WHERE id = ? AND owner_id = ?", [$new_move_id, (int)$current_pokemon['id'], $id]);

                // Deduct money
                $current_money -= $move_cost;
                $_SESSION['money'] = $current_money;
                db_query($conn, "UPDATE users SET money = ? WHERE id = ?", [$current_money, $id]);

                $notice_success = true;
                $notice_msg = "Success! <strong>" . e($current_pokemon['nickname']) . "</strong> has learned <strong>" . e($new_move['name']) . "</strong> in Move Slot {$slot_to_replace}!";

                // Refresh current pokemon record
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
}

// Fetch current 4 moves of selected pokemon
$current_moves = [];
if ($current_pokemon) {
    for ($i = 1; $i <= 4; $i++) {
        $mid = (int)($current_pokemon['move_slot_' . $i] ?? 0);
        $m_data = $mid > 0 ? db_fetch_one($conn, "SELECT * FROM moves WHERE id = ?", [$mid]) : null;
        $current_moves[$i] = $m_data ?: [
            'id' => 0,
            'name' => 'Empty Slot',
            'type' => 'Normal',
            'power' => 0,
            'pp' => 0
        ];
    }
}

// Fetch all available moves from library
$all_moves = db_fetch_all($conn, "SELECT * FROM moves ORDER BY power ASC, name ASC");
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-rotate"></i></span>
        <span>Move Tutor Academy</span>
    </div>
    <span class="ch-badge">Battle Strategy</span>
</li>

<li class="main">
    <div style="max-width: 860px; margin: 15px auto;">
        <!-- Notification Alert -->
        <?php if ($notice_msg !== ''): ?>
            <div class="<?php echo $notice_success ? 'card' : 'error'; ?>" style="margin-bottom: 18px; text-align: center; <?php echo $notice_success ? 'border: 1px solid #10b981; background: rgba(16, 185, 129, 0.12);' : ''; ?>">
                <?php if ($notice_success): ?>
                    <i class="fa-solid fa-circle-check" style="color: #34d399; font-size: 24px; margin-bottom: 6px; display: block;"></i>
                    <p style="color: #fff; margin: 0; font-size: 15px;"><?php echo $notice_msg; ?></p>
                <?php else: ?>
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; margin-bottom: 6px; display: block;"></i>
                    <p style="margin: 0; font-size: 14px;"><?php echo e($notice_msg); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Empty Team State -->
        <?php if (empty($team_pokemon)): ?>
            <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 40px 20px; text-align: center;">
                <i class="fa-solid fa-box-open" style="font-size: 44px; color: #94a3b8; margin-bottom: 14px; display: block;"></i>
                <h3 style="color: #fff; margin: 0 0 8px;">No Pokémon in Your Active Team</h3>
                <p style="color: var(--text-muted); font-size: 13px; max-width: 460px; margin: 0 auto 20px;">
                    You do not have any Pokémon in your active team (Slots 1-6). Please place a Pokémon in your party from the Pokémon Box to customize its moveset.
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
                    <span style="font-size: 11px; color: var(--text-muted);">Click a team member to configure their moves</span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(110px, 1fr)); gap: 10px;">
                    <?php foreach ($team_pokemon as $tp): 
                        $is_active = ((int)$tp['slot'] === $selected_slot);
                        $t_dexid = sprintf("%03d", (int)$tp["pokedex_id"]);
                        $t_type = $tp['type_name'] ?? 'Normal';
                    ?>
                        <a href="changemoves.php?slot=<?php echo (int)$tp['slot']; ?>" 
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

            <!-- Form: Move Replacement Workshop -->
            <form method="POST" action="changemoves.php?slot=<?php echo (int)$selected_slot; ?>">
                <input type="hidden" name="change_move" value="1">
                <input type="hidden" name="slot" value="<?php echo (int)$selected_slot; ?>">
                <!-- Selected Pokémon Overview & Current 4 Slots -->
                <?php 
                    $p_type_name = $current_pokemon['type_name'] ?? 'Normal';
                    $p_species = $current_pokemon['species_name'] ?? $current_pokemon['nickname'];
                    $current_sprite = "images/Pokemon/{$p_type_name}/{$p_species}.png";
                    $fallback_current_sprite = "images/Pokemon/Normal/{$p_species}.png";
                ?>

                <div style="background: radial-gradient(circle at 50% 10%, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.98) 100%); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 22px; margin-bottom: 24px; box-shadow: 0 12px 36px rgba(0,0,0,0.5);">
                    <!-- Header -->
                    <div style="display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(255,255,255,0.08); padding-bottom: 14px; margin-bottom: 18px; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <div style="width: 52px; height: 52px; border-radius: 50%; background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); display: flex; align-items: center; justify-content: center;">
                                <img src="<?php echo e($current_sprite); ?>" 
                                     style="max-width: 42px; max-height: 42px; object-fit: contain;" 
                                     alt="<?php echo e($p_species); ?>"
                                     onerror="this.src='<?php echo e($fallback_current_sprite); ?>';">
                            </div>
                            <div>
                                <h3 style="color: #fff; margin: 0 0 2px; font-size: 18px;">
                                    <?php echo e($current_pokemon['nickname']); ?>
                                </h3>
                                <span style="font-size: 11px; color: var(--text-muted);">
                                    Slot #<?php echo (int)$current_pokemon['slot']; ?> &bull; Lv. <?php echo (int)$current_pokemon['level']; ?> &bull; <?php echo e($p_type_name); ?>
                                </span>
                            </div>
                        </div>

                        <!-- User Balance Pill -->
                        <div style="background: rgba(10, 15, 29, 0.7); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius-sm); padding: 6px 14px;">
                            <span style="font-size: 10px; color: #94a3b8; display: block;">Available Balance</span>
                            <strong style="color: #34d399; font-size: 15px;">
                                <i class="fa-solid fa-money-bill-wave"></i> $<?php echo number_format($current_money); ?> P$
                            </strong>
                        </div>
                    </div>

                    <!-- Instruction Banner -->
                    <div style="font-size: 12px; font-weight: 700; color: #60a5fa; margin-bottom: 12px; display: flex; align-items: center; gap: 6px;">
                        <i class="fa-solid fa-crosshairs"></i> STEP 1: Choose which move slot to overwrite:
                    </div>

                    <!-- Current 4 Move Slots Selection Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px;">
                        <?php for ($slot_idx = 1; $slot_idx <= 4; $slot_idx++): 
                            $m = $current_moves[$slot_idx];
                            $m_type = strtolower($m['type'] ?? 'normal');
                        ?>
                            <label style="display: flex; align-items: center; gap: 10px; padding: 12px; background: rgba(10, 15, 29, 0.6); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius-sm); cursor: pointer; transition: all 0.2s ease;">
                                <input type="radio" name="target_slot" value="<?php echo $slot_idx; ?>" <?php echo $slot_idx === 1 ? 'checked' : ''; ?> style="accent-color: #3b82f6;">
                                <div style="flex: 1; min-width: 0;">
                                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 4px;">
                                        <span style="font-size: 10px; font-weight: 800; color: #94a3b8; text-transform: uppercase;">Slot <?php echo $slot_idx; ?></span>
                                        <span class="m-type-pill type-pill-<?php echo $m_type; ?>" style="font-size: 9px; padding: 1px 6px; border-radius: 3px;">
                                            <?php echo strtoupper($m['type'] ?? 'NORMAL'); ?>
                                        </span>
                                    </div>
                                    <strong style="color: #fff; font-size: 13px; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                        <?php echo e($m['name']); ?>
                                    </strong>
                                    <span style="font-size: 10px; color: #94a3b8;">Power: <?php echo (int)$m['power']; ?></span>
                                </div>
                            </label>
                        <?php endfor; ?>
                    </div>
                </div>

                <!-- Move Catalog / Academy Library -->
                <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 22px; box-shadow: 0 12px 36px rgba(0,0,0,0.5);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; flex-wrap: wrap; gap: 10px;">
                        <div>
                            <div style="font-size: 12px; font-weight: 700; color: #fbbf24; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                                <i class="fa-solid fa-graduation-cap"></i> STEP 2: Select the new move to learn:
                            </div>
                            <span style="font-size: 11px; color: var(--text-muted);">High power moves deal devastating damage in battle</span>
                        </div>

                        <button type="submit" name="change_move" class="button" style="padding: 9px 22px; font-size: 13px; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);">
                            <i class="fa-solid fa-bolt"></i> Teach Selected Move
                        </button>
                    </div>

                    <!-- Moves Table -->
                    <div style="overflow-x: auto; max-height: 480px; border: 1px solid rgba(255,255,255,0.06); border-radius: var(--radius-sm);">
                        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 12px;">
                            <thead>
                                <tr style="background: rgba(30, 41, 59, 0.8); color: #94a3b8; font-size: 11px; text-transform: uppercase; border-bottom: 1px solid rgba(255,255,255,0.1); position: sticky; top: 0; z-index: 10;">
                                    <th style="padding: 10px; width: 40px; text-align: center;">Select</th>
                                    <th style="padding: 10px;">Move Name</th>
                                    <th style="padding: 10px;">Type</th>
                                    <th style="padding: 10px;">Category</th>
                                    <th style="padding: 10px; text-align: center;">Power</th>
                                    <th style="padding: 10px; text-align: right;">Cost (P$)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $first_row = true;
                                foreach ($all_moves as $mv): 
                                    $mv_id = (int)$mv['id'];
                                    $mv_name = e($mv['name']);
                                    $mv_type = strtolower($mv['type'] ?? 'normal');
                                    $mv_cost = max(10, (int)$mv['pp']);
                                    $mv_cat = e($mv['category'] ?? 'Special');
                                    $mv_pwr = (int)$mv['power'];
                                    $can_buy = ($current_money >= $mv_cost);
                                ?>
                                    <tr style="border-bottom: 1px solid rgba(255,255,255,0.04); transition: background 0.15s ease;" onmouseover="this.style.background='rgba(59, 130, 246, 0.08)'" onmouseout="this.style.background='transparent'">
                                        <td style="padding: 8px 10px; text-align: center;">
                                            <input type="radio" name="new_move_id" value="<?php echo $mv_id; ?>" <?php echo $first_row ? 'checked' : ''; ?> style="accent-color: #3b82f6; cursor: pointer;">
                                        </td>
                                        <td style="padding: 8px 10px;">
                                            <strong style="color: #fff; font-size: 13px;"><?php echo $mv_name; ?></strong>
                                        </td>
                                        <td style="padding: 8px 10px;">
                                            <span class="m-type-pill type-pill-<?php echo $mv_type; ?>" style="font-size: 9px; padding: 2px 7px; border-radius: 4px;">
                                                <?php echo strtoupper($mv['type'] ?? 'NORMAL'); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 8px 10px; color: #94a3b8;">
                                            <?php echo $mv_cat; ?>
                                        </td>
                                        <td style="padding: 8px 10px; text-align: center; font-weight: 700; color: <?php echo $mv_pwr >= 80 ? '#fbbf24' : '#38bdf8'; ?>;">
                                            <?php echo $mv_pwr; ?>
                                        </td>
                                        <td style="padding: 8px 10px; text-align: right; font-weight: 700; color: <?php echo $can_buy ? '#34d399' : '#f87171'; ?>;">
                                            $<?php echo number_format($mv_cost); ?>
                                        </td>
                                    </tr>
                                <?php 
                                    $first_row = false;
                                endforeach; 
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Bottom Action Button -->
                    <div style="margin-top: 18px; text-align: right;">
                        <button type="submit" name="change_move" class="button" style="padding: 10px 26px; font-size: 14px; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 14px rgba(16, 185, 129, 0.4);">
                            <i class="fa-solid fa-bolt"></i> Teach Selected Move to Pokémon
                        </button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>