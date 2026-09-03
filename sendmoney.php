<?php 
require_once 'include/top_header.php'; 

$feedback = '';
$feedback_type = '';

$current_user = db_fetch_one($conn, "SELECT money FROM users WHERE id = ?", [$id]);
$money = (int)($current_user['money'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send'])) {
    // CSRF check
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $feedback = "Security validation error (CSRF). Please reload and try again.";
        $feedback_type = "error";
    } else {
        $amount = (int)($_POST['amount'] ?? 0);
        $target_username = trim($_POST['user'] ?? '');

        if ($amount <= 0) {
            $feedback = "You cannot send an amount less than or equal to 0!";
            $feedback_type = "error";
        } elseif (strtolower($target_username) === strtolower($_SESSION['user'])) {
            $feedback = "You cannot send money to yourself!";
            $feedback_type = "error";
        } else {
            $target_user = db_fetch_one($conn, "SELECT id, username FROM users WHERE username = ?", [$target_username]);
            if (!$target_user) {
                $feedback = "That username does not exist in the system.";
                $feedback_type = "error";
            } else {
                // Begin atomic transaction to prevent race conditions
                mysqli_begin_transaction($conn);
                try {
                    $sender_locked = db_fetch_one($conn, "SELECT money FROM users WHERE id = ? FOR UPDATE", [$id]);
                    $current_sender_money = (int)($sender_locked['money'] ?? 0);

                    if ($current_sender_money < $amount) {
                        mysqli_rollback($conn);
                        $feedback = "You do not have enough money to send that amount!";
                        $feedback_type = "error";
                    } else {
                        db_query($conn, "UPDATE users SET money = money - ? WHERE id = ?", [$amount, $id]);
                        db_query($conn, "UPDATE users SET money = money + ? WHERE id = ?", [$amount, (int)$target_user['id']]);
                        mysqli_commit($conn);

                        $_SESSION['money'] = $current_sender_money - $amount;
                        $money = $_SESSION['money'];
                        $feedback = "Successfully sent $" . number_format($amount) . " to " . e($target_user['username']) . "!";
                        $feedback_type = "success";
                    }
                } catch (Exception $ex) {
                    mysqli_rollback($conn);
                    $feedback = "An error occurred while processing the transfer. Please try again later.";
                    $feedback_type = "error";
                }
            }
        }
    }
}
?>
<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class='fa-solid fa-money-bill-wave'></i></span>
        <span>Money Transfer Center</span>
    </div>
    <span class="ch-badge">Bank & Wire</span>
</li>

<li class="main">          
    <div style="max-width: 600px; margin: 15px auto; text-align: center;">
        <img src="images/avatars/194.png" style="width: 80px; height: 80px; border-radius: 50%; margin-bottom: 10px;" alt="Cashier"/>
        <p style="font-size: 15px;">Your current balance: <strong style="color: #10b981;"><?php echo number_format($money); ?> P$</strong></p>
        <p style="color: var(--text-muted);">Transfer money to any trainer. If you wish to send Pokémon instead, click <a href="sendpokemon.php"><strong>Here</strong></a>.</p>

        <?php if (!empty($feedback)): ?>
            <div class="<?php echo $feedback_type === 'success' ? 'card success-card' : 'error'; ?>" style="padding: 12px; margin: 15px auto; border-radius: 6px;">
                <?php echo $feedback; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="sendmoney.php" style="background: rgba(14, 20, 34, 0.6); border: 1px solid var(--border-subtle); padding: 22px; border-radius: var(--radius-md); max-width: 420px; margin: 20px auto; text-align: left;">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
            
            <div style="margin-bottom: 14px;">
                <label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Recipient (Username):</label>
                <?php 
                    $prefill_user = $_POST['user'] ?? $_GET['user'] ?? '';
                    if (empty($prefill_user) && !empty($_GET['id'])) {
                        $target_user_info = db_fetch_one($conn, "SELECT username FROM users WHERE id = ?", [(int)$_GET['id']]);
                        $prefill_user = $target_user_info['username'] ?? '';
                    }
                ?>
                <input type="text" name="user" placeholder="Username" value="<?php echo e($prefill_user); ?>" style="width: 100%; box-sizing: border-box;" required>
            </div>
            
            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Amount to Send (P$):</label>
                <input type="number" name="amount" min="1" max="<?php echo $money; ?>" placeholder="Amount" style="width: 100%; box-sizing: border-box;" required>
            </div>
            
            <button type="submit" name="send" class="button" style="width: 100%; padding: 10px; cursor: pointer;"><i class='fa-solid fa-money-bill-wave'></i> Send Money</button>
        </form>

        <p style="font-size: 12px; color: var(--text-dim);">*Note: Please double check the username and amount before sending.</p>
    </div>
</li>
<?php include 'include/footer.php'; ?>