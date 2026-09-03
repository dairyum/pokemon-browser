<?php
require_once 'include/top_header.php';

$trade_id = (int)($_GET['id'] ?? 0);
$trade = db_fetch_one($conn, "SELECT * FROM trades WHERE trade_id = ?", [$trade_id]);

if (!$trade) {
    echo "<li class='header'>
            <div class='content-header-title'>
                <span class='ch-icon'><i class='fa-solid fa-handshake'></i></span>
                <span>Trade Not Found</span>
            </div>
          </li>
          <li class='main'>
            <div class='error' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                <i class='fa-solid fa-triangle-exclamation' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
                <p>The specified trade does not exist.</p>
                <a href='trading.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Trading Hub</a>
            </div>
          </li>";
    include 'include/footer.php';
    exit();
}

$starter_id = (int)$trade['starter_id'];
$partner_id = (int)$trade['partner_id'];
$trade_status = (int)$trade['status'];

if ($trade_status !== 0) {
    echo "<li class='header'>
            <div class='content-header-title'>
                <span class='ch-icon'><i class='fa-solid fa-handshake'></i></span>
                <span>Trade Already Processed</span>
            </div>
          </li>
          <li class='main'>
            <div class='card' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                <i class='fa-solid fa-circle-info' style='font-size: 32px; color: #60a5fa; margin-bottom: 12px;'></i>
                <p>This trade has already been completed or cancelled.</p>
                <a href='trading.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Trading Hub</a>
            </div>
          </li>";
    include 'include/footer.php';
    exit();
}

if ($partner_id !== $id) {
    echo "<li class='header'>
            <div class='content-header-title'>
                <span class='ch-icon'><i class='fa-solid fa-shield-halved'></i></span>
                <span>Permission Denied</span>
            </div>
          </li>
          <li class='main'>
            <div class='error' style='max-width: 500px; margin: 30px auto; text-align: center;'>
                <i class='fa-solid fa-lock' style='font-size: 32px; color: #ef4444; margin-bottom: 12px;'></i>
                <p>Only the recipient of this trade offer can accept and complete it.</p>
                <a href='trading.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Trading Hub</a>
            </div>
          </li>";
    include 'include/footer.php';
    exit();
}

$starter_user = db_fetch_one($conn, "SELECT username FROM users WHERE id = ?", [$starter_id]);
$starter_pokes_ids = json_decode($trade['starter_pokemon'] ?? '[]', true) ?: [];
$partner_pokes_ids = json_decode($trade['partner_pokemon'] ?? '[]', true) ?: [];

$completion_error = '';
$completion_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $completion_error = "Security token mismatch (CSRF). Please try again.";
    } else {
        mysqli_begin_transaction($conn);
        try {
            // 1. Verify starter's pokemon availability
            foreach ($starter_pokes_ids as $pid) {
                $pid = (int)$pid;
                if ($pid > 0) {
                    $check = db_fetch_one($conn, "SELECT id FROM pokemon WHERE id = ? AND owner_id = ? AND slot = 7 AND status = 1 FOR UPDATE", [$pid, $starter_id]);
                    if (!$check) {
                        throw new Exception("One or more Pokémon offered by " . ($starter_user['username'] ?? 'the initiator') . " are no longer available in their PC Box.");
                    }
                }
            }

            // 2. Verify partner's pokemon availability
            foreach ($partner_pokes_ids as $pid) {
                $pid = (int)$pid;
                if ($pid > 0) {
                    $check = db_fetch_one($conn, "SELECT id FROM pokemon WHERE id = ? AND owner_id = ? AND slot = 7 AND status = 1 FOR UPDATE", [$pid, $partner_id]);
                    if (!$check) {
                        throw new Exception("One or more of your Pokémon requested in this trade are no longer available in your PC Box.");
                    }
                }
            }

            // 3. Execute transfers
            foreach ($starter_pokes_ids as $pid) {
                $pid = (int)$pid;
                if ($pid > 0) {
                    db_query($conn, "UPDATE pokemon SET owner_id = ?, slot = 7 WHERE id = ?", [$partner_id, $pid]);
                }
            }

            foreach ($partner_pokes_ids as $pid) {
                $pid = (int)$pid;
                if ($pid > 0) {
                    db_query($conn, "UPDATE pokemon SET owner_id = ?, slot = 7 WHERE id = ?", [$starter_id, $pid]);
                }
            }

            // 4. Mark trade as completed
            db_query($conn, "UPDATE trades SET status = 1 WHERE trade_id = ?", [$trade_id]);

            mysqli_commit($conn);
            $completion_success = true;
        } catch (Exception $e) {
            mysqli_rollback($conn);
            $completion_error = $e->getMessage();
        }
    }
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-handshake"></i></span>
        <span>Confirm Trade Exchange</span>
    </div>
    <span class="ch-badge">Trade #<?php echo $trade_id; ?></span>
</li>

<li class="main">
    <div style="max-width: 580px; margin: 20px auto; text-align: center;">
        <?php if ($completion_success): ?>
            <div class="card success-card" style="padding: 24px; border-radius: var(--radius-md); border: 1px solid #10b981; margin-bottom: 20px;">
                <i class="fa-solid fa-circle-check" style="font-size: 36px; color: #10b981; margin-bottom: 12px;"></i>
                <h3 style="color: #10b981; margin: 0 0 10px; font-size: 18px;">Trade Successfully Completed!</h3>
                <p style="color: var(--text-main); font-size: 14px; margin-bottom: 16px;">
                    All Pokémon have been securely transferred between your PC Box and <strong><?php echo e($starter_user['username'] ?? 'Trainer'); ?></strong>'s PC Box.
                </p>
                <div style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                    <a href="box.php" class="button"><i class="fa-solid fa-box"></i> View Your PC Box</a>
                    <a href="trading.php" class="button" style="background: rgba(255,255,255,0.08);"><i class="fa-solid fa-handshake"></i> Trading Hub</a>
                </div>
            </div>
        <?php else: ?>
            <?php if (!empty($completion_error)): ?>
                <div class="error" style="padding: 14px; margin-bottom: 20px; border-radius: var(--radius-md);">
                    <i class="fa-solid fa-triangle-exclamation"></i> <?php echo e($completion_error); ?>

                </div>
            <?php endif; ?>

            <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 24px; border-radius: var(--radius-md);">
                <i class="fa-solid fa-right-left" style="font-size: 36px; color: #60a5fa; margin-bottom: 14px;"></i>
                <h3 style="margin: 0 0 10px; font-size: 18px;">Accept Trade from <?php echo e($starter_user['username'] ?? 'Trainer'); ?>?</h3>
                <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 20px;">
                    By clicking Confirm, the trade will be executed immediately and the Pokémon will be swapped in your PC Boxes.
                </p>

                <form method="POST" action="complete.php?id=<?php echo $trade_id; ?>" style="display: flex; justify-content: center; gap: 12px; flex-wrap: wrap;">
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
                    <button type="submit" name="complete" class="button btn-cta-primary" style="padding: 10px 24px; font-size: 14px; cursor: pointer;">
                        <i class="fa-solid fa-check"></i> Confirm & Swap Pokémon
                    </button>
                    <a href="trading.php?id=<?php echo $trade_id; ?>" class="button" style="background: rgba(255,255,255,0.08); padding: 10px 20px; font-size: 14px;">
                        <i class="fa-solid fa-arrow-left"></i> Review Offer
                    </a>
                </form>
            </div>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>