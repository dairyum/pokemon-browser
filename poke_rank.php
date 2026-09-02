<?php 
require_once 'include/top_header.php';

$page = "Rankings";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

$type_filter = isset($_GET["type"]) ? trim($_GET["type"]) : 'all';

$types_list = [
    'all'     => ['name' => 'All Pokémon', 'icon' => 'fa-globe', 'color' => '#3b82f6', 'bg' => 'linear-gradient(135deg, #2563eb, #1d4ed8)'],
    '1'       => ['name' => 'Normal',      'icon' => 'fa-circle-dot', 'color' => '#9ca3af', 'bg' => 'linear-gradient(135deg, #4b5563, #374151)'],
    '2'       => ['name' => 'Shiny',       'icon' => 'fa-sparkles', 'color' => '#fbbf24', 'bg' => 'linear-gradient(135deg, #d97706, #b45309)'],
    '3'       => ['name' => 'Ancient',     'icon' => 'fa-shield-halved', 'color' => '#f97316', 'bg' => 'linear-gradient(135deg, #ea580c, #c2410c)'],
    '4'       => ['name' => 'Golden',      'icon' => 'fa-coins', 'color' => '#f59e0b', 'bg' => 'linear-gradient(135deg, #f59e0b, #d97706)'],
    '5'       => ['name' => 'Rainbow',     'icon' => 'fa-wand-magic-sparkles', 'color' => '#a855f7', 'bg' => 'linear-gradient(135deg, #9333ea, #7e22ce)'],
];

if (!array_key_exists($type_filter, $types_list)) {
    $type_filter = 'all';
}

$active_cat = $types_list[$type_filter];

// Build optimized query with joins
if ($type_filter === 'all') {
    $sql = "SELECT p.*, u.username, u.avatar AS user_avatar, u.rank AS user_rank, t.name AS type_name, d.name AS poke_name 
            FROM pokemon p 
            LEFT JOIN users u ON p.owner_id = u.id 
            LEFT JOIN types t ON p.type = t.id 
            LEFT JOIN pokedex d ON p.pokedex_id = d.id 
            ORDER BY p.experience DESC, p.level DESC 
            LIMIT 25";
    $ranked_pokemon = db_fetch_all($conn, $sql);
} else {
    $type_id = (int)$type_filter;
    $sql = "SELECT p.*, u.username, u.avatar AS user_avatar, u.rank AS user_rank, t.name AS type_name, d.name AS poke_name 
            FROM pokemon p 
            LEFT JOIN users u ON p.owner_id = u.id 
            LEFT JOIN types t ON p.type = t.id 
            LEFT JOIN pokedex d ON p.pokedex_id = d.id 
            WHERE p.type = ? 
            ORDER BY p.experience DESC, p.level DESC 
            LIMIT 25";
    $ranked_pokemon = db_fetch_all($conn, $sql, [$type_id]);
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-trophy"></i></span>
        <span>Pokémon Hall of Fame</span>
    </div>
    <span class="ch-badge">Top 25 Champions</span>
</li>

<li class="main">
    <div style="max-width: 950px; margin: 15px auto;">
        <!-- Category Filter Tabs -->
        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; justify-content: center;">
            <?php foreach ($types_list as $key => $cat): 
                $is_active = ($type_filter === (string)$key);
            ?>
                <a href="poke_rank.php?type=<?php echo urlencode($key); ?>" 
                   style="display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 700; text-decoration: none; transition: all 0.2s ease; <?php echo $is_active ? 'background: ' . $cat['bg'] . ' !important; color: #fff !important; box-shadow: 0 4px 14px rgba(0,0,0,0.4); transform: translateY(-2px); border: 1px solid rgba(255,255,255,0.2);' : 'background: rgba(20, 29, 48, 0.7); color: #cbd5e1; border: 1px solid var(--border-subtle);'; ?>">
                    <i class="fa-solid <?php echo $cat['icon']; ?>" style="color: <?php echo $is_active ? '#fff' : $cat['color']; ?>;"></i>
                    <?php echo $cat['name']; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($ranked_pokemon)): ?>
            <div style="background: rgba(14, 20, 34, 0.6); border: 1px dashed var(--border-subtle); border-radius: var(--radius-md); padding: 40px 20px; text-align: center;">
                <i class="fa-solid fa-paw" style="font-size: 38px; color: #64748b; margin-bottom: 12px;"></i>
                <h3 style="color: #fff; margin: 0 0 6px;">No Ranked Pokémon Yet</h3>
                <p style="color: var(--text-muted); font-size: 14px; margin: 0;">Be the first trainer to train a powerful <?php echo e($active_cat['name']); ?> Pokémon and claim the #1 spot!</p>
            </div>
        <?php else: ?>
            <!-- Top 3 Podium Highlights (Only if 3 or more exist) -->
            <?php if (count($ranked_pokemon) >= 3): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 24px;">
                    <?php 
                    $podium_ranks = [
                        0 => ['label' => 'Champion #1', 'icon' => 'fa-crown', 'color' => '#fbbf24', 'bg' => 'linear-gradient(135deg, rgba(251, 191, 36, 0.18) 0%, rgba(14, 20, 34, 0.85) 100%)', 'border' => '#fbbf24'],
                        1 => ['label' => 'Contender #2', 'icon' => 'fa-medal', 'color' => '#cbd5e1', 'bg' => 'linear-gradient(135deg, rgba(203, 213, 225, 0.15) 0%, rgba(14, 20, 34, 0.85) 100%)', 'border' => '#cbd5e1'],
                        2 => ['label' => 'Finalist #3',  'icon' => 'fa-award', 'color' => '#d97706', 'bg' => 'linear-gradient(135deg, rgba(217, 119, 6, 0.15) 0%, rgba(14, 20, 34, 0.85) 100%)', 'border' => '#d97706'],
                    ];
                    for ($idx = 0; $idx < 3; $idx++): 
                        $top_poke = $ranked_pokemon[$idx];
                        $pstyle = $podium_ranks[$idx];
                        $dexid = sprintf("%03d", (int)$top_poke['pokedex_id']);
                        $species_name = $top_poke['poke_name'] ?? 'Pokémon';
                        $type_display = ($top_poke['type_name'] && $top_poke['type_name'] !== 'Normal') ? $top_poke['type_name'] . ' ' : '';
                    ?>
                        <div style="background: <?php echo $pstyle['bg']; ?>; border: 1px solid <?php echo $pstyle['border']; ?>; border-radius: var(--radius-md); padding: 18px 14px; text-align: center; box-shadow: 0 6px 20px rgba(0,0,0,0.35); position: relative; overflow: hidden;">
                            <div style="position: absolute; top: 10px; right: 12px; font-size: 11px; font-weight: 800; color: <?php echo $pstyle['color']; ?>; text-transform: uppercase;">
                                <i class="fa-solid <?php echo $pstyle['icon']; ?>"></i> <?php echo $pstyle['label']; ?>
                            </div>
                            <div style="width: 64px; height: 64px; margin: 10px auto 8px; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%); border-radius: 50%;">
                                <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 44px; height: 44px;" alt="<?php echo e($species_name); ?>">
                            </div>
                            <h4 style="color: #fff; margin: 0 0 2px; font-size: 15px; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                <?php echo e($top_poke['nickname'] ?: $species_name); ?>
                            </h4>
                            <span style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 8px;">
                                <?php echo e($type_display . $species_name); ?>
                            </span>
                            <div style="display: flex; justify-content: center; gap: 8px; align-items: center; margin-bottom: 10px;">
                                <span style="background: rgba(16, 185, 129, 0.2); color: #34d399; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(16, 185, 129, 0.4);">
                                    Lv. <?php echo (int)$top_poke['level']; ?>
                                </span>
                                <span style="background: rgba(59, 130, 246, 0.2); color: #60a5fa; font-size: 11px; font-weight: 700; padding: 2px 8px; border-radius: 4px;">
                                    <?php echo number_format((int)$top_poke['experience']); ?> EXP
                                </span>
                            </div>
                            <div style="border-top: 1px solid rgba(255,255,255,0.08); padding-top: 8px; font-size: 12px; color: var(--text-muted);">
                                Trainer: <a href="profile.php?id=<?php echo (int)$top_poke['owner_id']; ?>" style="color: #fff; font-weight: 700; text-decoration: none;">
                                    <?php echo e($top_poke['username'] ?? 'Unknown'); ?>
                                </a>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <!-- Full Ranking Table -->
            <table style="width: 100%;">
                <thead>
                    <tr>
                        <th style="width: 75px; text-align: center;">Rank</th>
                        <th style="text-align: left; padding-left: 18px;">Pokémon</th>
                        <th style="text-align: left;">Trainer</th>
                        <th style="width: 100px; text-align: center;">Level</th>
                        <th style="width: 140px; text-align: right; padding-right: 18px;">Experience</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $pos = 0;
                    foreach ($ranked_pokemon as $poke): 
                        $pos++;
                        $dexid = sprintf("%03d", (int)$poke['pokedex_id']);
                        $species = $poke['poke_name'] ?? 'Pokémon';
                        $type_tag = ($poke['type_name'] && $poke['type_name'] !== 'Normal') ? $poke['type_name'] . ' ' : '';
                        $user_rank = (int)($poke['user_rank'] ?? 1);
                        $user_color = match ($user_rank) {
                            4 => '#f87171',
                            3 => '#60a5fa',
                            2 => '#c084fc',
                            5 => '#fbbf24',
                            default => '#e2e8f0',
                        };

                        $badge_class = '';
                        $rank_badge = "#{$pos}";
                        if ($pos === 1) {
                            $rank_badge = "<i class='fa-solid fa-crown' style='color: #fbbf24; margin-right: 3px;'></i> #1";
                        } elseif ($pos === 2) {
                            $rank_badge = "<i class='fa-solid fa-medal' style='color: #cbd5e1; margin-right: 3px;'></i> #2";
                        } elseif ($pos === 3) {
                            $rank_badge = "<i class='fa-solid fa-award' style='color: #d97706; margin-right: 3px;'></i> #3";
                        }
                    ?>
                        <tr style="<?php echo ($pos <= 3) ? 'background: rgba(59, 130, 246, 0.04);' : ''; ?>">
                            <td style="text-align: center; font-weight: 800; font-size: 13px; color: <?php echo ($pos === 1 ? '#fbbf24' : ($pos === 2 ? '#cbd5e1' : ($pos === 3 ? '#d97706' : '#94a3b8'))); ?>;">
                                <?php echo $rank_badge; ?>
                            </td>
                            <td style="text-align: left; padding-left: 18px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.3); border-radius: var(--radius-sm); flex-shrink: 0;">
                                        <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 32px; height: 32px;" alt="<?php echo e($species); ?>">
                                    </div>
                                    <div>
                                        <a href="pokemon.php?id=<?php echo (int)$poke['id']; ?>" style="color: #fff; font-weight: 700; text-decoration: none; font-size: 13px;">
                                            <?php echo e($poke['nickname'] ?: $species); ?>
                                        </a>
                                        <div style="font-size: 11px; color: var(--text-muted); margin-top: 1px;">
                                            <?php echo e($type_tag . $species); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align: left;">
                                <div style="display: flex; align-items: center; gap: 8px;">
                                    <img src="images/avatars/<?php echo (int)($poke['user_avatar'] ?? 0); ?>.png" style="width: 24px; height: 24px; border-radius: 50%; background: rgba(0,0,0,0.3);" alt="">
                                    <a href="profile.php?id=<?php echo (int)$poke['owner_id']; ?>" style="color: <?php echo $user_color; ?>; font-weight: 700; text-decoration: none; font-size: 13px;">
                                        <?php echo e($poke['username'] ?? 'Trainer'); ?>
                                    </a>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span style="background: rgba(16, 185, 129, 0.15); color: #34d399; font-weight: 700; font-size: 11px; padding: 3px 8px; border-radius: 999px; border: 1px solid rgba(16, 185, 129, 0.3);">
                                    Lv. <?php echo (int)$poke['level']; ?>
                                </span>
                            </td>
                            <td style="text-align: right; padding-right: 18px; font-weight: 700; color: #60a5fa; font-size: 13px;">
                                <i class="fa-solid fa-star" style="font-size: 11px; color: #fbbf24; margin-right: 4px;"></i>
                                <?php echo number_format((int)$poke['experience']); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>