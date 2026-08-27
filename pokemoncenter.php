<?php 
require_once 'include/top_header.php';

$page = "Pokemon Center";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

// Single query for party (slots 1-6)
$party_query = "SELECT p.*, t.name as type_name, d.name as poke_name 
    FROM pokemon p 
    LEFT JOIN types t ON p.type = t.id 
    LEFT JOIN pokedex d ON p.pokedex_id = d.id 
    WHERE p.owner_id = ? AND p.slot BETWEEN 1 AND 6 
    ORDER BY p.slot ASC";
$party_rows = db_fetch_all($conn, $party_query, [$id]);
$party_slots = array_fill(1, 6, null);
foreach ($party_rows as $row) {
    $party_slots[(int)$row['slot']] = $row;
}

// Single query for all user's pokemon (ordered by slot, then level)
$box_query = "SELECT p.*, t.name as type_name, d.name as poke_name 
    FROM pokemon p 
    LEFT JOIN types t ON p.type = t.id 
    LEFT JOIN pokedex d ON p.pokedex_id = d.id 
    WHERE p.owner_id = ? 
    ORDER BY p.slot ASC, p.level DESC";
$all_pokemon = db_fetch_all($conn, $box_query, [$id]);
?>
<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class='fa-solid fa-heart'></i></span>
        <span>Pokémon Center & Team Management</span>
    </div>
    <span class="ch-badge">Hospital & Box</span>
</li>

<li class="main">
    <div style="max-width: 850px; margin: 15px auto;">
        <!-- Current Party -->
        <h3 style="margin-bottom: 14px; color: #60a5fa; text-align: center; font-size: 16px;"><i class='fa-solid fa-bolt'></i> Current Pokémon Team (Slots 1 to 6)</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 25px; text-align: center;">
            <?php for ($i = 1; $i <= 6; $i++): 
                $p = $party_slots[$i];
            ?>
                <div style="background: rgba(14, 20, 34, 0.6); border: 2px solid <?php echo $p ? '#3b82f6' : 'rgba(255,255,255,0.08)'; ?>; border-radius: var(--radius-md); padding: 14px 8px; box-shadow: 0 4px 14px rgba(0,0,0,0.2);">
                    <div style="font-size: 11px; font-weight: bold; color: #9ca3af; margin-bottom: 6px;">Slot #<?php echo $i; ?></div>
                    <?php if ($p): 
                        $dexid = sprintf("%03d", (int)$p['pokedex_id']);
                        $display_name = ($p['type_name'] && $p['type_name'] !== 'Normal' ? $p['type_name'] . ' ' : '') . ($p['poke_name'] ?? $p['nickname']);
                    ?>
                        <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 36px; height: 36px;" alt="<?php echo e($display_name); ?>"><br>
                        <strong style="font-size: 12px; display: block; margin: 6px 0 2px 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo e($p['nickname']); ?></strong>
                        <span style="font-size: 11px; color: #34d399; font-weight: 600;">Lv. <?php echo (int)$p['level']; ?></span>
                    <?php else: ?>
                        <img src="images/pokeball.gif" style="opacity: 0.5; width: 30px; height: 30px; margin: 6px 0;" alt="Empty"><br>
                        <span style="font-size: 11px; color: #6b7280;">Empty</span>
                    <?php endif; ?>
                </div>
            <?php endfor; ?>
        </div>

        <!-- All Boxed Pokémon -->
        <h3 style="margin-bottom: 14px; color: #60a5fa; text-align: center; font-size: 16px;"><i class='fa-solid fa-box'></i> Your Pokémon Box (Click a slot number to swap)</h3>
        
        <?php if (empty($all_pokemon)): ?>
            <p style="text-align: center; color: #9ca3af; padding: 20px;">You currently have no Pokémon in your account.</p>
        <?php else: ?>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <?php foreach ($all_pokemon as $list): 
                    $poke_id = sprintf("%03d", (int)$list['pokedex_id']);
                    $current_slot = (int)$list['slot'];
                    $is_in_party = ($current_slot >= 1 && $current_slot <= 6);
                ?>
                    <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(20, 29, 48, 0.6); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius-sm); padding: 10px 16px; flex-wrap: wrap; gap: 10px;">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <img src="images/icons/Normal/<?php echo $poke_id; ?>.gif" style="width: 32px; height: 32px;" alt="">
                            <div>
                                <strong style="font-size: 13px; color: #fff;"><?php echo e($list['nickname']); ?></strong>
                                <span style="font-size: 11px; color: #9ca3af; margin-left: 6px;">(Lv. <?php echo (int)$list['level']; ?>)</span>
                                <?php if ($is_in_party): ?>
                                    <span style="background: #10b981; color: #fff; font-size: 10px; padding: 2px 6px; border-radius: 4px; font-weight: bold; margin-left: 6px;">Party [Slot <?php echo $current_slot; ?>]</span>
                                <?php else: ?>
                                    <span style="background: rgba(255,255,255,0.08); color: #9ca3af; font-size: 10px; padding: 2px 6px; border-radius: 4px; margin-left: 6px;">Boxed</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Quick Slot Selector -->
                        <div style="display: flex; align-items: center; gap: 6px;">
                            <span style="font-size: 11px; color: #9ca3af; margin-right: 4px;">Move to slot:</span>
                            <?php for ($s = 1; $s <= 6; $s++): ?>
                                <a href="change_slots.php?pokemon_id=<?php echo (int)$list['id']; ?>&slot=<?php echo $s; ?>" 
                                   style="display: inline-block; width: 28px; height: 28px; line-height: 28px; text-align: center; border-radius: 4px; font-size: 12px; font-weight: bold; text-decoration: none; <?php echo ($current_slot === $s) ? 'background: #3b82f6; color: #fff; box-shadow: 0 0 8px rgba(59,130,246,0.5);' : 'background: rgba(255,255,255,0.08); color: #cbd5e1;'; ?>">
                                    <?php echo $s; ?>
                                </a>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</li>
<?php include 'include/footer.php'; ?>