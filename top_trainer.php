<?php 
require_once 'include/top_header.php';

$page = "Rankings";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

$cat_id = isset($_GET["id"]) ? (int)$_GET["id"] : 1;

$categories = [
    1 => [
        'title' => 'Top Trainer EXP', 
        'field' => 'experience', 
        'icon' => 'fa-chart-line', 
        'color' => '#60a5fa', 
        'bg' => 'linear-gradient(135deg, #2563eb, #1d4ed8)', 
        'unit' => 'EXP', 
        'unit_icon' => 'fa-star', 
        'unit_color' => '#fbbf24'
    ],
    2 => [
        'title' => 'Richest Trainers', 
        'field' => 'money', 
        'icon' => 'fa-money-bill-wave', 
        'color' => '#34d399', 
        'bg' => 'linear-gradient(135deg, #059669, #047857)', 
        'unit' => 'P$', 
        'unit_icon' => 'fa-money-bill-1', 
        'unit_color' => '#34d399'
    ],
    3 => [
        'title' => 'MG Coins Leaders', 
        'field' => 'mg_coins', 
        'icon' => 'fa-coins', 
        'color' => '#fbbf24', 
        'bg' => 'linear-gradient(135deg, #d97706, #b45309)', 
        'unit' => 'Coins', 
        'unit_icon' => 'fa-coins', 
        'unit_color' => '#fbbf24'
    ],
    4 => [
        'title' => 'Battle Champions', 
        'field' => 'battle', 
        'icon' => 'fa-swords', 
        'color' => '#ef4444', 
        'bg' => 'linear-gradient(135deg, #dc2626, #b91c1c)', 
        'unit' => 'Wins', 
        'unit_icon' => 'fa-trophy', 
        'unit_color' => '#f87171'
    ],
];

if (!array_key_exists($cat_id, $categories)) {
    $cat_id = 1;
}

$current_cat = $categories[$cat_id];
$field = $current_cat['field'];

$top_trainers = db_fetch_all($conn, "SELECT id, username, avatar, rank, experience, money, mg_coins, battle FROM users ORDER BY {$field} DESC, id ASC LIMIT 25");
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-medal"></i></span>
        <span>Trainer Leaderboards</span>
    </div>
    <span class="ch-badge"><?php echo e($current_cat['title']); ?></span>
</li>

<li class="main">
    <div style="max-width: 950px; margin: 15px auto;">
        <!-- Category Selector Tabs -->
        <div style="display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 22px; justify-content: center;">
            <?php foreach ($categories as $cid => $cat): 
                $is_active = ($cat_id === $cid);
            ?>
                <a href="top_trainer.php?id=<?php echo $cid; ?>" 
                   style="display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; border-radius: var(--radius-sm); font-size: 13px; font-weight: 700; text-decoration: none; transition: all 0.2s ease; <?php echo $is_active ? 'background: ' . $cat['bg'] . ' !important; color: #fff !important; box-shadow: 0 4px 14px rgba(0,0,0,0.4); transform: translateY(-2px); border: 1px solid rgba(255,255,255,0.2);' : 'background: rgba(20, 29, 48, 0.7); color: #cbd5e1; border: 1px solid var(--border-subtle);'; ?>">
                    <i class="fa-solid <?php echo $cat['icon']; ?>" style="color: <?php echo $is_active ? '#fff' : $cat['color']; ?>;"></i>
                    <?php echo $cat['title']; ?>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (empty($top_trainers)): ?>
            <div style="background: rgba(14, 20, 34, 0.6); border: 1px dashed var(--border-subtle); border-radius: var(--radius-md); padding: 40px 20px; text-align: center;">
                <i class="fa-solid fa-users-slash" style="font-size: 38px; color: #64748b; margin-bottom: 12px;"></i>
                <h3 style="color: #fff; margin: 0 0 6px;">No Trainers Ranked</h3>
                <p style="color: var(--text-muted); font-size: 14px; margin: 0;">No trainer statistics available in this category yet.</p>
            </div>
        <?php else: ?>
            <!-- Top 3 Podium Cards -->
            <?php if (count($top_trainers) >= 3): ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 14px; margin-bottom: 24px;">
                    <?php 
                    $podium_ranks = [
                        0 => ['label' => 'Champion #1', 'icon' => 'fa-crown', 'color' => '#fbbf24', 'bg' => 'linear-gradient(135deg, rgba(251, 191, 36, 0.18) 0%, rgba(14, 20, 34, 0.85) 100%)', 'border' => '#fbbf24'],
                        1 => ['label' => 'Contender #2', 'icon' => 'fa-medal', 'color' => '#cbd5e1', 'bg' => 'linear-gradient(135deg, rgba(203, 213, 225, 0.15) 0%, rgba(14, 20, 34, 0.85) 100%)', 'border' => '#cbd5e1'],
                        2 => ['label' => 'Finalist #3',  'icon' => 'fa-award', 'color' => '#d97706', 'bg' => 'linear-gradient(135deg, rgba(217, 119, 6, 0.15) 0%, rgba(14, 20, 34, 0.85) 100%)', 'border' => '#d97706'],
                    ];
                    for ($idx = 0; $idx < 3; $idx++): 
                        $top = $top_trainers[$idx];
                        $pstyle = $podium_ranks[$idx];
                        $urank = (int)($top['rank'] ?? 1);
                        $rconfig = match ($urank) {
                            4 => ['title' => 'Admin', 'color' => '#f87171'],
                            3 => ['title' => 'Moderator', 'color' => '#60a5fa'],
                            2 => ['title' => 'Contributor', 'color' => '#c084fc'],
                            5 => ['title' => 'VIP', 'color' => '#fbbf24'],
                            default => ['title' => 'Trainer', 'color' => '#e2e8f0'],
                        };
                        $val = (int)($top[$field] ?? 0);
                    ?>
                        <div style="background: <?php echo $pstyle['bg']; ?>; border: 1px solid <?php echo $pstyle['border']; ?>; border-radius: var(--radius-md); padding: 18px 14px; text-align: center; box-shadow: 0 6px 20px rgba(0,0,0,0.35); position: relative;">
                            <div style="position: absolute; top: 10px; right: 12px; font-size: 11px; font-weight: 800; color: <?php echo $pstyle['color']; ?>; text-transform: uppercase;">
                                <i class="fa-solid <?php echo $pstyle['icon']; ?>"></i> <?php echo $pstyle['label']; ?>
                            </div>
                            <div style="width: 68px; height: 68px; margin: 8px auto 10px; border-radius: 50%; overflow: hidden; border: 2px solid <?php echo $pstyle['color']; ?>; box-shadow: 0 0 16px rgba(0,0,0,0.4); background: rgba(0,0,0,0.4);">
                                <img src="images/avatars/<?php echo (int)($top['avatar'] ?? 0); ?>.png" style="width: 100%; height: 100%; object-fit: cover;" alt="">
                            </div>
                            <h4 style="color: #fff; margin: 0 0 4px; font-size: 16px; font-weight: 700;">
                                <a href="profile.php?id=<?php echo (int)$top['id']; ?>" style="color: <?php echo $rconfig['color']; ?>; text-decoration: none;">
                                    <?php echo e($top['username']); ?>
                                </a>
                            </h4>
                            <span style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 10px; font-weight: 700; color: <?php echo $rconfig['color']; ?>; background: rgba(255,255,255,0.08); margin-bottom: 12px;">
                                <?php echo $rconfig['title']; ?>
                            </span>
                            <div style="background: rgba(0,0,0,0.3); border-radius: var(--radius-sm); padding: 8px; border: 1px solid rgba(255,255,255,0.06);">
                                <span style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 2px;"><?php echo e($current_cat['title']); ?></span>
                                <strong style="font-size: 15px; color: <?php echo $current_cat['color']; ?>;">
                                    <i class="fa-solid <?php echo $current_cat['unit_icon']; ?>" style="color: <?php echo $current_cat['unit_color']; ?>; font-size: 13px; margin-right: 4px;"></i>
                                    <?php echo ($cat_id === 2 ? '$' : '') . number_format($val) . ($cat_id !== 2 ? ' ' . $current_cat['unit'] : ''); ?>
                                </strong>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>

            <!-- Full Leaderboard Table -->
            <table>
                <thead>
                    <tr>
                        <th style="width: 75px; text-align: center;">Rank</th>
                        <th style="text-align: left; padding-left: 18px;">Trainer</th>
                        <th style="width: 140px; text-align: center;">Role</th>
                        <th style="width: 180px; text-align: right; padding-right: 18px;"><?php echo e($current_cat['title']); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $pos = 0;
                    foreach ($top_trainers as $trainer): 
                        $pos++;
                        $urank = (int)($trainer['rank'] ?? 1);
                        $rconfig = match ($urank) {
                            4 => ['title' => 'Administrator', 'color' => '#f87171', 'bg' => 'rgba(248, 113, 113, 0.15)'],
                            3 => ['title' => 'Moderator',     'color' => '#60a5fa', 'bg' => 'rgba(96, 165, 250, 0.15)'],
                            2 => ['title' => 'Contributor',   'color' => '#c084fc', 'bg' => 'rgba(192, 132, 252, 0.15)'],
                            5 => ['title' => 'VIP',           'color' => '#fbbf24', 'bg' => 'rgba(251, 191, 36, 0.15)'],
                            default => ['title' => 'Trainer', 'color' => '#e2e8f0', 'bg' => 'rgba(255, 255, 255, 0.08)'],
                        };
                        $val = (int)($trainer[$field] ?? 0);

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
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <img src="images/avatars/<?php echo (int)($trainer['avatar'] ?? 0); ?>.png" style="width: 32px; height: 32px; border-radius: 50%; background: rgba(0,0,0,0.3);" alt="">
                                    <div>
                                        <a href="profile.php?id=<?php echo (int)$trainer['id']; ?>" style="color: <?php echo $rconfig['color']; ?>; font-weight: 700; text-decoration: none; font-size: 13px;">
                                            <?php echo e($trainer['username']); ?>
                                        </a>
                                        <span style="font-size: 11px; color: var(--text-dim); display: block;">ID #<?php echo (int)$trainer['id']; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td style="text-align: center;">
                                <span style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; color: <?php echo $rconfig['color']; ?>; background: <?php echo $rconfig['bg']; ?>; border: 1px solid <?php echo $rconfig['color']; ?>44;">
                                    <?php echo $rconfig['title']; ?>
                                </span>
                            </td>
                            <td style="text-align: right; padding-right: 18px; font-weight: 700; color: <?php echo $current_cat['color']; ?>; font-size: 13px;">
                                <i class="fa-solid <?php echo $current_cat['unit_icon']; ?>" style="color: <?php echo $current_cat['unit_color']; ?>; font-size: 12px; margin-right: 4px;"></i>
                                <?php echo ($cat_id === 2 ? '$' : '') . number_format($val) . ($cat_id !== 2 ? ' ' . $current_cat['unit'] : ''); ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>