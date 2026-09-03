<?php 
require_once 'include/top_header.php';
require_once 'include/bbcode.php';

$profileid = (int)($_GET['id'] ?? $id);
$get = db_fetch_one($conn, "SELECT * FROM users WHERE id = ?", [$profileid]);

if (!$get) {
    echo "<li class='header'>
            <div class='content-header-title'>
                <span class='ch-icon'><i class='fa-solid fa-user-xmark'></i></span>
                <span>Trainer Not Found</span>
            </div>
          </li>
          <li class='main'>
            <div class='error' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                <i class='fa-solid fa-triangle-exclamation' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
                <h3 style='color: #ef4444; margin: 0 0 8px;'>Trainer profile does not exist</h3>
                <p style='color: var(--text-muted); font-size: 14px; margin-bottom: 16px;'>The requested trainer ID could not be found in our records.</p>
                <a href='members.php' class='button'><i class='fa-solid fa-house'></i> Return to Command Center</a>
            </div>
          </li>";
    include 'include/footer.php';
    exit();
}

$is_banned = ((int)($get['rank'] ?? 1) === 6);
$rank_val = (int)($get['rank'] ?? 1);
$rank_title = match ($rank_val) {
    4 => "Administrator",
    3 => "Moderator",
    2 => "Contributor",
    5 => "VIP Supporter",
    6 => "Banned",
    default => "Trainer"
};
$rank_color = match ($rank_val) {
    4 => "#f87171",
    3 => "#60a5fa",
    2 => "#c084fc",
    5 => "#fbbf24",
    6 => "#94a3b8",
    default => "#34d399"
};

$last_active_time = (int)($get['last_active'] ?? 0);
$seconds_ago = time() - $last_active_time;
$is_online = ($seconds_ago <= 600);

if ($seconds_ago <= 60) {
    $seen_text = "Just now";
} elseif ($seconds_ago <= 3600) {
    $seen_text = floor($seconds_ago / 60) . " min(s) ago";
} elseif ($seconds_ago <= 86400) {
    $seen_text = floor($seconds_ago / 3600) . " hr(s) ago";
} else {
    $seen_text = floor($seconds_ago / 86400) . " day(s) ago";
}

// Fetch active party (slots 1 to 6)
$party_rows = db_fetch_all($conn, "SELECT p.*, t.name AS type_name, d.name AS poke_name 
    FROM pokemon p 
    LEFT JOIN types t ON p.type = t.id 
    LEFT JOIN pokedex d ON p.pokedex_id = d.id 
    WHERE p.owner_id = ? AND p.slot BETWEEN 1 AND 6 
    ORDER BY p.slot ASC", [$profileid]);

$profile_slots = array_fill(1, 6, null);
foreach ($party_rows as $prow) {
    $profile_slots[(int)$prow['slot']] = $prow;
}

// Total pokemon count
$total_poke_count = db_fetch_one($conn, "SELECT COUNT(*) as c FROM pokemon WHERE owner_id = ?", [$profileid]);
$total_pokemon = (int)($total_poke_count['c'] ?? 0);

// Boxed pokemon
$boxed_pokemon = db_fetch_all($conn, "SELECT p.*, t.name AS type_name, d.name AS poke_name 
    FROM pokemon p 
    LEFT JOIN types t ON p.type = t.id 
    LEFT JOIN pokedex d ON p.pokedex_id = d.id 
    WHERE p.owner_id = ? AND p.slot = 7 
    ORDER BY p.level DESC", [$profileid]);
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-id-card"></i></span>
        <span>Trainer Profile: <strong><?php echo e($get['username']); ?></strong></span>
    </div>
    <span class="ch-badge" style="background: <?php echo $rank_color; ?>22; color: <?php echo $rank_color; ?>; border: 1px solid <?php echo $rank_color; ?>55;">
        <?php echo e($rank_title); ?>

    </span>
</li>

<li class="main">
    <?php if ($is_banned): ?>
        <div class="error" style="margin-bottom: 20px; text-align: center; background: rgba(239, 68, 68, 0.2); border: 1px solid #ef4444;">
            <i class="fa-solid fa-ban"></i> <strong>This trainer account has been suspended / banned from the game.</strong>
        </div>
    <?php endif; ?>

    <!-- Trainer Hero Profile Card -->
    <div class="card" style="background: linear-gradient(135deg, rgba(15, 23, 42, 0.9), rgba(30, 41, 59, 0.8)); border: 1px solid var(--border-subtle); padding: 24px; border-radius: var(--radius-lg); margin-bottom: 24px;">
        <div style="display: flex; gap: 24px; flex-wrap: wrap; align-items: center;">
            <div style="position: relative; text-align: center;">
                <div style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; border: 3px solid <?php echo $rank_color; ?>; box-shadow: 0 0 20px <?php echo $rank_color; ?>44; margin: 0 auto; background: #0b1120;">
                    <img src="images/avatars/<?php echo e($get['avatar'] ?? '0'); ?>.png" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div style="margin-top: 10px;">
                    <img src="images/Userbars/<?php echo (int)$rank_val; ?>.png" alt="Rank userbar" style="height: 22px; max-width: 130px;" onerror="this.style.display='none';">
                </div>
            </div>

            <div style="flex: 1; min-width: 250px;">
                <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 6px; flex-wrap: wrap;">
                    <h2 style="margin: 0; font-size: 24px; font-weight: 800; color: <?php echo $rank_color; ?>;">
                        <?php echo e($get['username']); ?>

                    </h2>
                    <span style="font-size: 13px; color: var(--text-dim); background: rgba(255,255,255,0.06); padding: 2px 8px; border-radius: 999px;">
                        #<?php echo (int)$get['id']; ?>

                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px; font-size: 12px; font-weight: 700; color: <?php echo $is_online ? '#34d399' : '#94a3b8'; ?>; background: <?php echo $is_online ? 'rgba(52, 211, 153, 0.15)' : 'rgba(148, 163, 184, 0.15)'; ?>; padding: 2px 10px; border-radius: 999px;">
                        <i class="fa-solid fa-circle" style="font-size: 8px;"></i> <?php echo $is_online ? 'Online' : 'Offline'; ?>

                    </span>
                    <span style="font-size: 12px; color: var(--text-muted);">Last seen: <?php echo $seen_text; ?></span>
                </div>

                <!-- Quick Stats Pills -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; margin-top: 14px;">
                    <div class="stat-pill"><span>Trainer Lvl:</span> <strong><?php echo number_format((int)($get['level'] ?? 1)); ?></strong></div>
                    <div class="stat-pill"><span>Total EXP:</span> <strong><?php echo number_format((int)($get['experience'] ?? 0)); ?></strong></div>
                    <div class="stat-pill"><span>Money (P$):</span> <strong style="color: #34d399;">$<?php echo number_format((int)($get['money'] ?? 0)); ?></strong></div>
                    <div class="stat-pill"><span>MG Coins:</span> <strong style="color: #fbbf24;"><?php echo number_format((int)($get['mg_coins'] ?? 0)); ?></strong></div>
                    <div class="stat-pill"><span>Pokémon:</span> <strong><?php echo number_format($total_pokemon); ?> total</strong></div>
                    <div class="stat-pill"><span>Battles Won:</span> <strong><?php echo number_format((int)($get['battle'] ?? 0)); ?></strong></div>
                </div>

                <?php if ($rank2 === 4 || $rank2 === 3): ?>
                    <div style="margin-top: 12px; padding: 10px; background: rgba(239, 68, 68, 0.08); border: 1px dashed rgba(239, 68, 68, 0.3); border-radius: var(--radius-sm); font-size: 12px; display: flex; gap: 16px; flex-wrap: wrap;">
                        <span><i class="fa-solid fa-network-wired" style="color:#f87171;"></i> <strong>IP:</strong> <?php echo e($get['ip'] ?? 'N/A'); ?></span>
                        <span><i class="fa-solid fa-envelope" style="color:#f87171;"></i> <strong>Email:</strong> <?php echo e($get['email'] ?? 'N/A'); ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($profileid !== $id): ?>
            <!-- Interaction Action Buttons Bar -->
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 20px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.08);">
                <a href="new_pm.php?id=<?php echo $profileid; ?>" class="button" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; padding: 8px 16px; font-size: 13px;">
                    <i class="fa-solid fa-envelope"></i> Send Message
                </a>
                <a href="trading.php?p=<?php echo $profileid; ?>" class="button" style="background: linear-gradient(135deg, #10b981, #059669) !important; padding: 8px 16px; font-size: 13px;">
                    <i class="fa-solid fa-handshake"></i> Trade Pokémon
                </a>
                <a href="battle.php?type=trainer&id=<?php echo $profileid; ?>" class="button" style="background: linear-gradient(135deg, #ef4444, #b91c1c) !important; padding: 8px 16px; font-size: 13px;">
                    <i class="fa-solid fa-bolt"></i> Battle Trainer
                </a>
                <a href="sendpokemon.php?target_user_id=<?php echo $profileid; ?>" class="button" style="background: rgba(255,255,255,0.08); padding: 8px 16px; font-size: 13px;">
                    <i class="fa-solid fa-gift"></i> Gift Pokémon
                </a>
                <a href="sendmoney.php?user=<?php echo urlencode($get['username']); ?>" class="button" style="background: rgba(255,255,255,0.08); padding: 8px 16px; font-size: 13px;">
                    <i class="fa-solid fa-money-bill-wave"></i> Send Money
                </a>
                <a href="report.php?p=<?php echo $profileid; ?>" class="button" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 8px 16px; font-size: 13px; margin-left: auto;">
                    <i class="fa-solid fa-flag"></i> Report
                </a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Active 6-Party Team Section -->
    <div class="card" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-lg); margin-bottom: 24px;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
            <h3 style="margin: 0; font-size: 17px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-shield-cat" style="color: #60a5fa;"></i> Active Battle Team
            </h3>
            <span style="font-size: 12px; color: var(--text-dim);">6-Party Formation</span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px;">
            <?php for ($i = 1; $i <= 6; $i++): ?>
                <?php if (!empty($profile_slots[$i])): 
                    $poke = $profile_slots[$i];
                    $ptype = $poke['type_name'] ?? 'Normal';
                    $pname = $poke['poke_name'] ?? $poke['nickname'];
                    $nickname = $poke['nickname'];
                    $level = (int)$poke['level'];
                    $gender = $poke['gender'] ?? 'Unknown';
                    $dexid = sprintf("%03d", (int)$poke['pokedex_id']);
                ?>
                    <div style="background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius-md); padding: 14px; text-align: center; position: relative;">
                        <span style="position: absolute; top: 8px; left: 8px; font-size: 10px; font-weight: 800; background: rgba(0,0,0,0.4); color: #fbbf24; padding: 2px 6px; border-radius: 4px;">
                            Slot #<?php echo $i; ?>

                        </span>
                        <span style="position: absolute; top: 8px; right: 8px; font-size: 11px; font-weight: 700; color: #60a5fa;">
                            Lv. <?php echo $level; ?>

                        </span>
                        <div style="margin: 18px auto 10px; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center;">
                            <img src="images/Pokemon/<?php echo e($ptype); ?>/<?php echo e($pname); ?>.png" alt="<?php echo e($pname); ?>" style="max-width: 80px; max-height: 80px; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.5));" onerror="this.src='images/Pokemon/Normal/<?php echo e($pname); ?>.png';">
                        </div>
                        <h4 style="margin: 0 0 4px; font-size: 14px; font-weight: 700; color: var(--text-main);"><?php echo e($nickname); ?></h4>
                        <div style="display: flex; justify-content: center; gap: 6px; align-items: center; margin-bottom: 6px;">
                            <span class="slot-type-badge type-<?php echo strtolower($ptype); ?>" style="font-size: 10px; padding: 2px 8px;"><?php echo e($ptype); ?></span>
                            <span style="font-size: 11px; color: var(--text-dim);"><?php echo ($gender === 'Male' ? "<i class='fa-solid fa-mars' style='color:#60a5fa;'></i>" : ($gender === 'Female' ? "<i class='fa-solid fa-venus' style='color:#f472b6;'></i>" : "<i class='fa-solid fa-genderless'></i>")); ?></span>
                        </div>
                        <div style="font-size: 11px; color: var(--text-muted);">
                            EXP: <?php echo number_format((int)$poke['experience']); ?>

                        </div>
                    </div>
                <?php else: ?>
                    <div style="background: rgba(15, 23, 42, 0.4); border: 1px dashed rgba(255,255,255,0.08); border-radius: var(--radius-md); padding: 20px; text-align: center; display: flex; flex-direction: column; align-items: center; justify-content: center; min-height: 160px;">
                        <img src="images/pokeball.gif" style="width: 28px; opacity: 0.3; margin-bottom: 8px;" alt="Empty slot">
                        <span style="font-size: 12px; color: var(--text-dim);">Empty Slot #<?php echo $i; ?></span>
                    </div>
                <?php endif; ?>
            <?php endfor; ?>
        </div>
    </div>

    <!-- Trainer Signature / Bio -->
    <?php if (!empty($get['signature'])): ?>
        <div class="card" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); padding: 18px; border-radius: var(--radius-lg); margin-bottom: 24px;">
            <h4 style="margin: 0 0 10px; font-size: 14px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fa-solid fa-signature"></i> Trainer Signature
            </h4>
            <div style="color: var(--text-main); font-size: 14px; line-height: 1.6;">
                <?php echo bb($get['signature']); ?>

            </div>
        </div>
    <?php endif; ?>

    <!-- User Box (Stored Pokémon) Accordion Preview -->
    <div class="card" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-lg);">
        <div style="display: flex; justify-content: space-between; align-items: center; cursor: pointer;" onclick="toggleUserBox();">
            <h3 style="margin: 0; font-size: 16px; font-weight: 700; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-box-open" style="color: #fbbf24;"></i> Stored Pokémon PC Box (<?php echo count($boxed_pokemon); ?>)
            </h3>
            <button type="button" class="button" id="btn-toggle-box" style="padding: 5px 14px; font-size: 12px;">
                <span id="box-toggle-text">Show Box</span> <i class="fa-solid fa-chevron-down" id="box-toggle-icon"></i>
            </button>
        </div>

        <div id="user-box-container" style="display: none; margin-top: 18px; padding-top: 16px; border-top: 1px solid rgba(255,255,255,0.06);">
            <?php if (empty($boxed_pokemon)): ?>
                <p style="text-align: center; color: var(--text-muted); font-size: 13px; margin: 10px 0;">This trainer currently has no Pokémon stored in their PC Box.</p>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 12px;">
                    <?php foreach ($boxed_pokemon as $bp): 
                        $btype = $bp['type_name'] ?? 'Normal';
                        $bname = $bp['poke_name'] ?? $bp['nickname'];
                        $bdex = sprintf("%03d", (int)$bp['pokedex_id']);
                        $bgender = $bp['gender'] ?? 'Unknown';
                    ?>
                        <div style="background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255,255,255,0.05); border-radius: var(--radius-md); padding: 10px; text-align: center;">
                            <img src="images/icons/Normal/<?php echo $bdex; ?>.gif" alt="<?php echo e($bname); ?>" style="width: 32px; height: 32px; margin-bottom: 4px;" onerror="this.src='images/pokeball.gif';">
                            <div style="font-weight: 700; font-size: 12px; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?php echo e($bp['nickname']); ?>">
                                <?php echo e($bp['nickname']); ?>

                            </div>
                            <span class="slot-type-badge type-<?php echo strtolower($btype); ?>" style="font-size: 9px; padding: 1px 6px; margin: 3px 0;"><?php echo e($btype); ?></span>
                            <div style="font-size: 11px; color: var(--text-dim); margin-top: 2px;">
                                Lv. <?php echo (int)$bp['level']; ?> &bull; <?php echo ($bgender === 'Male' ? "<i class='fa-solid fa-mars' style='color:#60a5fa;'></i>" : ($bgender === 'Female' ? "<i class='fa-solid fa-venus' style='color:#f472b6;'></i>" : "<i class='fa-solid fa-genderless'></i>")); ?>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
    function toggleUserBox() {
        var box = document.getElementById('user-box-container');
        var text = document.getElementById('box-toggle-text');
        var icon = document.getElementById('box-toggle-icon');
        if (box.style.display === 'none') {
            box.style.display = 'block';
            text.textContent = 'Hide Box';
            icon.className = 'fa-solid fa-chevron-up';
        } else {
            box.style.display = 'none';
            text.textContent = 'Show Box';
            icon.className = 'fa-solid fa-chevron-down';
        }
    }
    </script>
</li>

<?php include 'include/footer.php'; ?>