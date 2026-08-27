<?php
require_once "include/top_header.php";

if ($rank2 != 4) {
    echo '<li class="main"><div class="error">You do not have administrator permissions to perform this action.</div></li>';
    include "include/footer.php";
    exit();
}
?> 
<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-money-bill-wave"></i></span>
        <span>Add Money to Player (Admin)</span>
    </div>
    <span class="ch-badge">Management Panel</span>
</li>
<li class="main">
    <div style="max-width: 500px; margin: 15px auto;">
        <p style="color: var(--text-muted);">Use this panel to credit money to member accounts for tournament rewards, support, or special events.</p>

        <?php
        $feedback = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["submit"])) {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
                $feedback = "<div class='error' style='margin-bottom: 15px;'>Security validation error (CSRF).</div>";
            } else {
                $give_money = (int)($_POST['money'] ?? 0);
                $target_user_id = (int)($_POST['userid'] ?? 0);

                if ($give_money <= 0 || $target_user_id <= 0) {
                    $feedback = "<div class='error' style='margin-bottom: 15px;'>Please enter a valid user ID and an amount greater than 0.</div>";
                } else {
                    $target_exists = db_fetch_one($conn, "SELECT username, money FROM users WHERE id = ?", [$target_user_id]);
                    if (!$target_exists) {
                        $feedback = "<div class='error' style='margin-bottom: 15px;'>User with ID #$target_user_id does not exist.</div>";
                    } else {
                        db_query($conn, "UPDATE users SET money = money + ? WHERE id = ?", [$give_money, $target_user_id]);
                        $feedback = "<div class='card success-card' style='margin-bottom: 15px;'>Successfully credited $" . number_format($give_money) . " to user #" . $target_user_id . " (" . e($target_exists['username']) . ")!</div>";
                    }
                }
            }
        }
        echo $feedback;
        ?>

        <form method="POST" action="addmoney.php" style="background: rgba(14, 20, 34, 0.6); border: 1px solid var(--border-subtle); padding: 22px; border-radius: var(--radius-md); margin-top: 15px;">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
            
            <div style="margin-bottom: 14px;">
                <label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Target User ID:</label>
                <input type="number" name="userid" placeholder="e.g. 1" style="width: 100%; box-sizing: border-box;" required>
            </div>
            
            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Amount of Money (P$):</label>
                <input type="number" name="money" min="1" placeholder="e.g. 50000" style="width: 100%; box-sizing: border-box;" required>
            </div>
            
            <button type="submit" name="submit" class="button" style="width: 100%; padding: 10px; cursor: pointer;">
                <i class="fa-solid fa-money-bill-wave"></i> Credit Money
            </button>
        </form>
    </div>
</li>
<?php 
include 'include/footer.php';
?>