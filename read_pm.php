<?php 
require_once 'include/top_header.php';
require_once 'include/bbcode.php';

$thread_id = (int)($_GET['id'] ?? 0);
$thread_root = db_fetch_one($conn, "SELECT * FROM pm WHERE id = ? AND id2 = 1", [$thread_id]);

if (!$thread_root) {
    echo "<li class='header'>
            <div class='content-header-title'>
                <span class='ch-icon'><i class='fa-solid fa-envelope'></i></span>
                <span>Message Not Found</span>
            </div>
          </li>
          <li class='main'>
            <div class='error' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                <i class='fa-solid fa-triangle-exclamation' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
                <p>The requested conversation thread does not exist.</p>
                <a href='list_pm.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Messages</a>
            </div>
          </li>";
    include 'include/footer.php';
    exit();
}

$u1 = (int)$thread_root['user1'];
$u2 = (int)$thread_root['user2'];

if ($id !== $u1 && $id !== $u2) {
    echo "<li class='header'>
            <div class='content-header-title'>
                <span class='ch-icon'><i class='fa-solid fa-shield-halved'></i></span>
                <span>Access Denied</span>
            </div>
          </li>
          <li class='main'>
            <div class='error' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                <i class='fa-solid fa-lock' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
                <p>You do not have permission to view this conversation.</p>
                <a href='list_pm.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Messages</a>
            </div>
          </li>";
    include 'include/footer.php';
    exit();
}

// Mark thread as read for current user
if ($id === $u1 && strtolower($thread_root['user1read']) === 'no') {
    db_query($conn, "UPDATE pm SET user1read = 'yes' WHERE id = ? AND id2 = 1", [$thread_id]);
} elseif ($id === $u2 && strtolower($thread_root['user2read']) === 'no') {
    db_query($conn, "UPDATE pm SET user2read = 'yes' WHERE id = ? AND id2 = 1", [$thread_id]);
}

$reply_feedback = '';
$reply_feedback_type = '';

// Handle Delete Conversation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_conversation'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $reply_feedback = "Security validation error (CSRF).";
        $reply_feedback_type = "error";
    } else {
        db_query($conn, "DELETE FROM pm WHERE id = ?", [$thread_id]);
        echo "<li class='header'>
                <div class='content-header-title'>
                    <span class='ch-icon'><i class='fa-solid fa-trash'></i></span>
                    <span>Conversation Deleted</span>
                </div>
              </li>
              <li class='main'>
                <div class='card success-card' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                    <p>The conversation thread has been completely removed.</p>
                    <a href='list_pm.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Inbox</a>
                </div>
              </li>";
        include 'include/footer.php';
        exit();
    }
}

// Handle Reply Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_reply'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $reply_feedback = "Security validation error (CSRF). Please reload.";
        $reply_feedback_type = "error";
    } else {
        $reply_text = trim($_POST['message'] ?? '');
        if ($reply_text === '') {
            $reply_feedback = "Reply message cannot be empty.";
            $reply_feedback_type = "error";
        } else {
            // Get next id2 for this thread
            $max_id2_row = db_fetch_one($conn, "SELECT MAX(id2) as max_id2 FROM pm WHERE id = ?", [$thread_id]);
            $next_id2 = ((int)($max_id2_row['max_id2'] ?? 1)) + 1;
            $now_time = time();

            // Insert reply
            db_query($conn, "INSERT INTO pm (id, id2, title, user1, user2, message, timestamp, user1read, user2read) VALUES (?, ?, '', ?, ?, ?, ?, '', '')", [
                $thread_id,
                $next_id2,
                $id,
                ($id === $u1 ? $u2 : $u1),
                $reply_text,
                $now_time
            ]);

            // Update thread root timestamp and mark unread for recipient
            if ($id === $u1) {
                db_query($conn, "UPDATE pm SET timestamp = ?, user1read = 'yes', user2read = 'no' WHERE id = ? AND id2 = 1", [$now_time, $thread_id]);
            } else {
                db_query($conn, "UPDATE pm SET timestamp = ?, user2read = 'yes', user1read = 'no' WHERE id = ? AND id2 = 1", [$now_time, $thread_id]);
            }

            $reply_feedback = "Reply sent successfully!";
            $reply_feedback_type = "success";
        }
    }
}

// Fetch all messages in this conversation
$messages = db_fetch_all($conn, "SELECT m.*, u.username, u.avatar, u.rank 
    FROM pm m 
    LEFT JOIN users u ON m.user1 = u.id 
    WHERE m.id = ? 
    ORDER BY m.id2 ASC", [$thread_id]);
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-comments"></i></span>
        <span>Conversation: <strong><?php echo e($thread_root['title']); ?></strong></span>
    </div>
    <span class="ch-badge">Thread #<?php echo $thread_id; ?></span>
</li>

<li class="main">
    <div style="max-width: 800px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <a href="list_pm.php" class="button" style="background: rgba(255,255,255,0.08); padding: 6px 14px; font-size: 13px;">
                <i class="fa-solid fa-arrow-left"></i> Back to Inbox
            </a>

            <form method="POST" action="read_pm.php?id=<?php echo $thread_id; ?>" onsubmit="return confirm('Are you sure you want to delete this entire conversation?');">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
                <button type="submit" name="delete_conversation" class="button" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 6px 14px; font-size: 12px; cursor: pointer;">
                    <i class="fa-solid fa-trash"></i> Delete Conversation
                </button>
            </form>
        </div>

        <?php if (!empty($reply_feedback)): ?>
            <div class="<?php echo $reply_feedback_type === 'success' ? 'card success-card' : 'error'; ?>" style="padding: 12px; margin-bottom: 20px; border-radius: var(--radius-sm);">
                <?php echo e($reply_feedback); ?>

            </div>
        <?php endif; ?>

        <!-- Messages Feed -->
        <div style="display: flex; flex-direction: column; gap: 16px; margin-bottom: 24px;">
            <?php foreach ($messages as $msg): 
                $is_me = ((int)$msg['user1'] === $id);
                $sender_name = $msg['username'] ?? 'Trainer';
                $sender_avatar = $msg['avatar'] ?? '0';
                $sender_rank = (int)($msg['rank'] ?? 1);
                $msg_time = date('M d, Y H:i:s', (int)$msg['timestamp']);
            ?>
                <div class="card" style="background: <?php echo $is_me ? 'rgba(30, 41, 59, 0.75)' : 'rgba(15, 23, 42, 0.75)'; ?>; border: 1px solid <?php echo $is_me ? 'rgba(59, 130, 246, 0.25)' : 'var(--border-subtle)'; ?>; padding: 18px; border-radius: var(--radius-md);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.06);">
                        <div style="display: flex; align-items: center; gap: 10px;">
                            <img src="images/avatars/<?php echo e($sender_avatar); ?>.png" style="width: 36px; height: 36px; border-radius: 50%;" alt="Avatar">
                            <div>
                                <div style="font-weight: 700; font-size: 14px; color: <?php echo $is_me ? '#60a5fa' : 'var(--text-main)'; ?>;">
                                    <a href="profile.php?id=<?php echo (int)$msg['user1']; ?>" style="text-decoration: none; color: inherit;">
                                        <?php echo e($sender_name); ?>

                                    </a>
                                    <?php if ($is_me): ?>
                                        <span style="font-size: 11px; font-weight: 500; color: var(--text-dim); margin-left: 4px;">(You)</span>
                                    <?php endif; ?>
                                </div>
                                <div style="font-size: 11px; color: var(--text-dim);"><?php echo $msg_time; ?></div>
                            </div>
                        </div>
                    </div>

                    <div style="color: var(--text-main); font-size: 14px; line-height: 1.6; white-space: pre-wrap; word-break: break-word;">
                        <?php echo e($msg['message']); ?>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Quick Reply Box -->
        <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 22px; border-radius: var(--radius-md);">
            <h4 style="margin: 0 0 12px; font-size: 15px; color: #60a5fa; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-reply"></i> Reply to Conversation
            </h4>

            <form method="POST" action="read_pm.php?id=<?php echo $thread_id; ?>">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">

                <div style="margin-bottom: 14px;">
                    <textarea name="message" rows="4" placeholder="Type your reply here..." style="width: 100%; box-sizing: border-box; padding: 10px; resize: vertical;" required></textarea>
                </div>

                <button type="submit" name="send_reply" class="button btn-cta-primary" style="padding: 10px 24px; font-size: 14px; cursor: pointer;">
                    <i class="fa-solid fa-paper-plane"></i> Send Reply
                </button>
            </form>
        </div>
    </div>
</li>

<?php include 'include/footer.php'; ?>