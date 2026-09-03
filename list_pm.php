<?php 
require_once 'include/top_header.php';

$feedback = '';

// Delete all messages handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_all_pm'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $feedback = "Security validation error (CSRF).";
    } else {
        db_query($conn, "DELETE FROM pm WHERE user2 = ? OR user1 = ?", [$id, $id]);
        $feedback = "All private messages in your inbox have been removed.";
    }
}

// Fetch all conversation threads where user is either user1 or user2 and id2 = 1 (thread root)
$all_threads = db_fetch_all($conn, "SELECT m1.id, m1.title, m1.timestamp, m1.user1, m1.user2, m1.user1read, m1.user2read,
    u1.username AS u1_name, u1.avatar AS u1_avatar,
    u2.username AS u2_name, u2.avatar AS u2_avatar,
    (SELECT COUNT(*) FROM pm m2 WHERE m2.id = m1.id) AS total_replies
    FROM pm m1 
    LEFT JOIN users u1 ON m1.user1 = u1.id 
    LEFT JOIN users u2 ON m1.user2 = u2.id 
    WHERE (m1.user1 = ? OR m1.user2 = ?) AND m1.id2 = 1 
    ORDER BY m1.timestamp DESC", [$id, $id]);

$unread_threads = [];
$read_threads = [];

foreach ($all_threads as $thread) {
    $is_unread = false;
    if ((int)$thread['user1'] === $id && strtolower($thread['user1read']) === 'no') {
        $is_unread = true;
    } elseif ((int)$thread['user2'] === $id && strtolower($thread['user2read']) === 'no') {
        $is_unread = true;
    }

    if ($is_unread) {
        $unread_threads[] = $thread;
    } else {
        $read_threads[] = $thread;
    }
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-inbox"></i></span>
        <span>Private Messages Hub</span>
    </div>
    <span class="ch-badge"><?php echo count($unread_threads); ?> Unread</span>
</li>

<li class="main">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <a href="new_pm.php" class="button btn-cta-primary" style="padding: 8px 18px; font-size: 13px;">
                <i class="fa-solid fa-pen-to-square"></i> Compose New Message
            </a>

            <?php if (!empty($all_threads)): ?>
                <form method="POST" action="list_pm.php" onsubmit="return confirm('Are you sure you want to permanently delete all messages?');">
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
                    <button type="submit" name="delete_all_pm" class="button" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 6px 14px; font-size: 12px; cursor: pointer;">
                        <i class="fa-solid fa-trash"></i> Delete All Messages
                    </button>
                </form>
            <?php endif; ?>
        </div>

        <?php if (!empty($feedback)): ?>
            <div class="card success-card" style="padding: 12px; margin-bottom: 20px; border-radius: var(--radius-sm);">
                <?php echo e($feedback); ?>

            </div>
        <?php endif; ?>

        <!-- Section: Unread Messages -->
        <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md); margin-bottom: 24px;">
            <h3 style="margin: 0 0 14px; font-size: 16px; color: #fbbf24; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-envelope"></i> Unread Messages (<?php echo count($unread_threads); ?>)
            </h3>

            <?php if (empty($unread_threads)): ?>
                <p style="color: var(--text-dim); font-size: 13px; margin: 10px 0;">You have no new unread messages.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($unread_threads as $uthread): 
                        $is_me_sender = ((int)$uthread['user1'] === $id);
                        $partner_name = $is_me_sender ? ($uthread['u2_name'] ?? 'Trainer') : ($uthread['u1_name'] ?? 'Trainer');
                        $partner_avatar = $is_me_sender ? ($uthread['u2_avatar'] ?? '0') : ($uthread['u1_avatar'] ?? '0');
                        $partner_id = $is_me_sender ? (int)$uthread['user2'] : (int)$uthread['user1'];
                        $reps_count = max(0, ((int)$uthread['total_replies']) - 1);
                    ?>
                        <a href="read_pm.php?id=<?php echo (int)$uthread['id']; ?>" style="text-decoration: none; display: flex; align-items: center; justify-content: space-between; background: rgba(59, 130, 246, 0.12); border: 1px solid rgba(59, 130, 246, 0.3); padding: 12px 16px; border-radius: var(--radius-sm); transition: all 0.2s ease;" class="hover-glow">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="images/avatars/<?php echo e($partner_avatar); ?>.png" style="width: 38px; height: 38px; border-radius: 50%;" alt="Avatar">
                                <div>
                                    <div style="font-weight: 700; font-size: 14px; color: #60a5fa;">
                                        <?php echo e($uthread['title']); ?>

                                    </div>
                                    <div style="font-size: 12px; color: var(--text-muted);">
                                        With: <strong style="color: var(--text-main);"><?php echo e($partner_name); ?></strong> &bull; <?php echo $reps_count; ?> <?php echo $reps_count === 1 ? 'reply' : 'replies'; ?>

                                    </div>
                                </div>
                            </div>
                            <div style="text-align: right; font-size: 11px; color: var(--text-dim);">
                                <span class="slot-badge-lvl" style="display: inline-block; background: #3b82f6; color: #fff; margin-bottom: 4px;">NEW</span>
                                <div><?php echo date('M d, Y H:i', (int)$uthread['timestamp']); ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Section: Read Messages -->
        <div class="card" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md);">
            <h3 style="margin: 0 0 14px; font-size: 16px; color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-envelope-open"></i> Message History (<?php echo count($read_threads); ?>)
            </h3>

            <?php if (empty($read_threads)): ?>
                <p style="color: var(--text-dim); font-size: 13px; margin: 10px 0;">No prior message history found.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($read_threads as $rthread): 
                        $is_me_sender = ((int)$rthread['user1'] === $id);
                        $partner_name = $is_me_sender ? ($rthread['u2_name'] ?? 'Trainer') : ($rthread['u1_name'] ?? 'Trainer');
                        $partner_avatar = $is_me_sender ? ($rthread['u2_avatar'] ?? '0') : ($rthread['u1_avatar'] ?? '0');
                        $partner_id = $is_me_sender ? (int)$rthread['user2'] : (int)$rthread['user1'];
                        $reps_count = max(0, ((int)$rthread['total_replies']) - 1);
                    ?>
                        <a href="read_pm.php?id=<?php echo (int)$rthread['id']; ?>" style="text-decoration: none; display: flex; align-items: center; justify-content: space-between; background: rgba(30, 41, 59, 0.5); border: 1px solid rgba(255,255,255,0.06); padding: 12px 16px; border-radius: var(--radius-sm); transition: all 0.2s ease;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="images/avatars/<?php echo e($partner_avatar); ?>.png" style="width: 36px; height: 36px; border-radius: 50%;" alt="Avatar">
                                <div>
                                    <div style="font-weight: 600; font-size: 14px; color: var(--text-main);">
                                        <?php echo e($rthread['title']); ?>

                                    </div>
                                    <div style="font-size: 12px; color: var(--text-muted);">
                                        With: <strong style="color: var(--text-dim);"><?php echo e($partner_name); ?></strong> &bull; <?php echo $reps_count; ?> <?php echo $reps_count === 1 ? 'reply' : 'replies'; ?>

                                    </div>
                                </div>
                            </div>
                            <div style="text-align: right; font-size: 11px; color: var(--text-dim);">
                                <?php echo date('M d, Y H:i', (int)$rthread['timestamp']); ?>

                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</li>

<?php include 'include/footer.php'; ?>