<?php
require_once "include/top_header.php";

if ($rank2 != 4) {
    echo '<li class="main"><div class="error">You do not have administrator permissions to perform this action.</div></li>';
    include "include/footer.php";
    exit();
}
?> 

<li class='header'>
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-trash-can"></i></span>
        <span>Delete User (Staff Admin)</span>
    </div>
    <span class="ch-badge">Admin Danger Zone</span>
</li>
<li class='main'>
    <div style="max-width: 500px; margin: 15px auto;">
        <p style="color: #f87171; font-weight: 500;"><i class="fa-solid fa-triangle-exclamation"></i> Warning: This action will permanently delete the account and all associated Pokémon.</p>

        <?php
        $feedback = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['click'])) {
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
                $feedback = "<div class='error' style='margin-bottom: 15px;'>Security validation error (CSRF).</div>";
            } else {
                $target_id = (int)($_POST["userid"] ?? 0);
                if ($target_id <= 0) {
                    $feedback = "<div class='error' style='margin-bottom: 15px;'>Please enter a valid user ID.</div>";
                } elseif ($target_id === $id) {
                    $feedback = "<div class='error' style='margin-bottom: 15px;'>You cannot delete your own administrator account!</div>";
                } else {
                    $target_exists = db_fetch_one($conn, "SELECT username FROM users WHERE id = ?", [$target_id]);
                    if (!$target_exists) {
                        $feedback = "<div class='error' style='margin-bottom: 15px;'>User #$target_id does not exist.</div>";
                    } else {
                        db_query($conn, "DELETE FROM users WHERE id = ?", [$target_id]);
                        db_query($conn, "DELETE FROM pokemon WHERE owner_id = ?", [$target_id]);
                        db_query($conn, "DELETE FROM bag WHERE owner_id = ?", [$target_id]);
                        $feedback = "<div class='card success-card' style='margin-bottom: 15px;'>Successfully deleted user #" . $target_id . " (" . e($target_exists['username']) . ") and all associated data.</div>";
                    }
                }
            }
        }
        echo $feedback;
        ?>

        <form action="deleteuser.php" method="POST" style="background: rgba(14, 20, 34, 0.6); border: 1px solid var(--border-subtle); padding: 22px; border-radius: var(--radius-md); margin-top: 15px;">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
            <label style="display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">User ID to Delete:</label>
            <input type="number" name="userid" placeholder="User ID" style="width: 100%; box-sizing: border-box; margin-bottom: 18px;" required>
            <button type="submit" name="click" class="button" style="background: #ef4444 !important; width: 100%; cursor: pointer;" onclick="return confirm('Are you sure you want to delete this user? This action cannot be undone.');">
                <i class="fa-solid fa-trash-can"></i> Permanently Delete
            </button>
        </form>
    </div>
</li>
<?php
include("include/footer.php");
?>