<?php 
require_once 'include/top_header.php';

$error = '';
$success = '';
$form = true;

$otitle = '';
$orecip = '';
$omessage = '';

// Pre-fill recipient from query parameters if available
if (!empty($_GET['id'])) {
    $target_user = db_fetch_one($conn, "SELECT username FROM users WHERE id = ?", [(int)$_GET['id']]);
    if ($target_user) {
        $orecip = $target_user['username'];
    }
} elseif (!empty($_GET['recip'])) {
    $orecip = trim($_GET['recip']);
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_pm'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $error = 'Security validation error (CSRF). Please reload and try again.';
    } else {
        $otitle = trim($_POST['title'] ?? '');
        $orecip = trim($_POST['recip'] ?? '');
        $omessage = trim($_POST['message'] ?? '');

        if ($otitle === '' || $orecip === '' || $omessage === '') {
            $error = 'All fields (Recipient, Title, and Message) are required.';
        } else {
            $recipient_user = db_fetch_one($conn, "SELECT id, username FROM users WHERE username = ?", [$orecip]);
            if (!$recipient_user) {
                $error = 'The recipient username "' . e($orecip) . '" does not exist.';
            } elseif ((int)$recipient_user['id'] === $id) {
                $error = 'You cannot send a private message to yourself.';
            } else {
                // Get next conversation thread id
                $max_id_row = db_fetch_one($conn, "SELECT MAX(id) as max_id FROM pm");
                $next_thread_id = ((int)($max_id_row['max_id'] ?? 0)) + 1;
                $timestamp = time();

                db_query($conn, "INSERT INTO pm (id, id2, title, user1, user2, message, timestamp, user1read, user2read) VALUES (?, 1, ?, ?, ?, ?, ?, 'yes', 'no')", [
                    $next_thread_id,
                    $otitle,
                    $id,
                    (int)$recipient_user['id'],
                    $omessage,
                    $timestamp
                ]);

                $success = 'Your message has been successfully sent to <strong>' . e($recipient_user['username']) . '</strong>!';
                $form = false;
            }
        }
    }
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-envelope-open-text"></i></span>
        <span>Compose Private Message</span>
    </div>
    <span class="ch-badge">Messages</span>
</li>

<li class="main">
    <div style="max-width: 650px; margin: 20px auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <a href="list_pm.php" class="button" style="background: rgba(255,255,255,0.08); padding: 6px 14px; font-size: 13px;">
                <i class="fa-solid fa-inbox"></i> Back to Inbox
            </a>
            <span style="font-size: 13px; color: var(--text-dim);">
                Sender: <strong><?php echo e($_SESSION['user'] ?? 'Trainer'); ?></strong>
            </span>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error" style="padding: 14px; margin-bottom: 20px; border-radius: var(--radius-md);">
                <i class="fa-solid fa-triangle-exclamation"></i> <?php echo e($error); ?>

            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="card success-card" style="padding: 24px; border-radius: var(--radius-md); text-align: center; border: 1px solid #10b981; margin-bottom: 20px;">
                <i class="fa-solid fa-paper-plane" style="font-size: 36px; color: #10b981; margin-bottom: 12px;"></i>
                <h3 style="color: #10b981; margin: 0 0 10px; font-size: 18px;">Message Sent!</h3>
                <p style="color: var(--text-main); font-size: 14px; margin-bottom: 18px;"><?php echo $success; ?></p>
                <div style="display: flex; justify-content: center; gap: 12px;">
                    <a href="list_pm.php" class="button"><i class="fa-solid fa-inbox"></i> Return to Inbox</a>
                    <a href="new_pm.php" class="button" style="background: rgba(255,255,255,0.08);"><i class="fa-solid fa-pen-to-square"></i> Send Another Message</a>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($form): ?>
            <form method="POST" action="new_pm.php" class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 24px; border-radius: var(--radius-md);">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: var(--text-main);">
                        <i class="fa-solid fa-user" style="color: #60a5fa;"></i> Recipient Username:
                    </label>
                    <input type="text" name="recip" value="<?php echo e($orecip); ?>" placeholder="Enter trainer's exact username" style="width: 100%; box-sizing: border-box; padding: 10px;" required>
                </div>

                <div style="margin-bottom: 16px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: var(--text-main);">
                        <i class="fa-solid fa-heading" style="color: #fbbf24;"></i> Subject / Title:
                    </label>
                    <input type="text" name="title" value="<?php echo e($otitle); ?>" placeholder="Brief subject of your message" maxlength="100" style="width: 100%; box-sizing: border-box; padding: 10px;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 6px; font-weight: 700; font-size: 13px; color: var(--text-main);">
                        <i class="fa-solid fa-comment-dots" style="color: #34d399;"></i> Message Content:
                    </label>
                    <textarea name="message" rows="6" placeholder="Write your message here..." style="width: 100%; box-sizing: border-box; padding: 10px; resize: vertical;" required><?php echo e($omessage); ?></textarea>
                </div>

                <button type="submit" name="submit_pm" class="button btn-cta-primary" style="width: 100%; padding: 12px; font-size: 15px; cursor: pointer;">
                    <i class="fa-solid fa-paper-plane"></i> Send Private Message
                </button>
            </form>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>
