<?php 
require_once 'include/top_header.php';

$page = "Online List";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

$is_staff = ($rank2 === 4 || $rank2 === 3);
$cutoff_time = time() - 600; // 10 minutes

$online_users = db_fetch_all($conn, "SELECT id, username, rank, last_active, page, ip FROM users WHERE last_active >= ? ORDER BY last_active DESC", [$cutoff_time]);
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-users"></i></span>
        <span>Online Trainers</span>
    </div>
    <span class="ch-badge"><?php echo count($online_users); ?> Active</span>
</li>

<li class="main">
    <div style="max-width: 900px; margin: 15px auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Trainer</th>
                    <th style="width: 130px;">Rank</th>
                    <th style="width: 140px;">Last Seen</th>
                    <th>Activity</th>
                    <?php if ($is_staff): ?>
                        <th style="width: 140px;">IP Address</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($online_users)): ?>
                    <tr>
                        <td colspan="<?php echo $is_staff ? 6 : 5; ?>" style="text-align: center; padding: 24px; color: var(--text-muted);">
                            No trainers currently online.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($online_users as $ro): 
                        $user_rank = (int)($ro['rank'] ?? 1);
                        $rank_config = match ($user_rank) {
                            4 => ['title' => 'Administrator', 'color' => '#f87171', 'bg' => 'rgba(248, 113, 113, 0.15)'],
                            3 => ['title' => 'Moderator',     'color' => '#60a5fa', 'bg' => 'rgba(96, 165, 250, 0.15)'],
                            2 => ['title' => 'Contributor',   'color' => '#c084fc', 'bg' => 'rgba(192, 132, 252, 0.15)'],
                            5 => ['title' => 'VIP',           'color' => '#fbbf24', 'bg' => 'rgba(251, 191, 36, 0.15)'],
                            default => ['title' => 'Trainer', 'color' => '#e2e8f0', 'bg' => 'rgba(255, 255, 255, 0.08)'],
                        };

                        $secondsago = max(0, time() - (int)$ro["last_active"]);
                        if ($secondsago >= 60) {
                            $time_text = round($secondsago / 60) . " min(s) ago";
                        } else {
                            $time_text = $secondsago . " sec(s) ago";
                        }
                    ?>
                        <tr>
                            <td style="font-weight: 600; color: #94a3b8;">#<?php echo (int)$ro['id']; ?></td>
                            <td>
                                <a href="profile.php?id=<?php echo (int)$ro['id']; ?>" style="text-decoration: none; font-weight: 700; color: <?php echo $rank_config['color']; ?>; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.8'" onmouseout="this.style.opacity='1'">
                                    <?php echo e($ro['username']); ?>
                                </a>
                            </td>
                            <td>
                                <span style="display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; color: <?php echo $rank_config['color']; ?>; background: <?php echo $rank_config['bg']; ?>; border: 1px solid <?php echo $rank_config['color']; ?>44;">
                                    <?php echo $rank_config['title']; ?>
                                </span>
                            </td>
                            <td style="color: #94a3b8; font-size: 12px;">
                                <i class="fa-regular fa-clock" style="margin-right: 4px;"></i><?php echo $time_text; ?>
                            </td>
                            <td style="color: #cbd5e1; font-size: 12px;">
                                <?php echo e($ro['page'] ?? 'Exploring'); ?>
                            </td>
                            <?php if ($is_staff): ?>
                                <td style="color: #64748b; font-family: monospace; font-size: 11px;">
                                    <?php echo e($ro['ip'] ?? '0.0.0.0'); ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</li>

<?php include 'include/footer.php'; ?>