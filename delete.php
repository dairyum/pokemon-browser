<?php
require_once 'include/top_header.php';

$trade_id = (int)($_GET["id"] ?? 0);
$check = db_fetch_one($conn, "SELECT * FROM trades WHERE trade_id = ?", [$trade_id]);
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-handshake-slash"></i></span>
        <span>Trade Cancellation</span>
    </div>
    <span class="ch-badge">Trade #<?php echo $trade_id; ?></span>
</li>

<li class="main">
    <div style="max-width: 500px; margin: 30px auto; text-align: center;">
        <?php if ($check): ?>
            <?php if ((int)$check["partner_id"] === $id || (int)$check["starter_id"] === $id): ?>
                <?php 
                    db_query($conn, "UPDATE trades SET status = 2 WHERE trade_id = ?", [$trade_id]); 
                ?>
                <div class="card success-card" style="padding: 24px; border-radius: var(--radius-md); border: 1px solid rgba(239, 68, 68, 0.4); background: rgba(239, 68, 68, 0.1);">
                    <i class="fa-solid fa-circle-xmark" style="font-size: 36px; color: #f87171; margin-bottom: 12px;"></i>
                    <h3 style="color: #f87171; margin: 0 0 8px;">Trade Cancelled</h3>
                    <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 20px;">
                        The trade offer has been successfully cancelled and removed from active listings.
                    </p>
                    <a href="trading.php" class="button"><i class="fa-solid fa-arrow-left"></i> Return to Trading Hub</a>
                </div>
            <?php else: ?>
                <div class="error" style="padding: 20px; border-radius: var(--radius-md);">
                    <i class="fa-solid fa-lock" style="font-size: 32px; color: #ef4444; margin-bottom: 10px;"></i>
                    <h3 style="color: #ef4444; margin: 0 0 8px;">Permission Denied</h3>
                    <p style="font-size: 14px; margin-bottom: 16px;">You do not have permission to modify or cancel this trade.</p>
                    <a href="trading.php" class="button"><i class="fa-solid fa-arrow-left"></i> Back</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="error" style="padding: 20px; border-radius: var(--radius-md);">
                <i class="fa-solid fa-triangle-exclamation" style="font-size: 32px; color: #ef4444; margin-bottom: 10px;"></i>
                <h3 style="color: #ef4444; margin: 0 0 8px;">Trade Not Found</h3>
                <p style="font-size: 14px; margin-bottom: 16px;">The requested trade offer does not exist or has already been removed.</p>
                <a href="trading.php" class="button"><i class="fa-solid fa-arrow-left"></i> Back to Trading Hub</a>
            </div>
        <?php endif; ?>
    </div>
</li>

<?php include 'include/footer.php'; ?>
