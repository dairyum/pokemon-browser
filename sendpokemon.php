<?php 
require_once 'include/top_header.php'; 

$feedback = '';
$feedback_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pokemon'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $feedback = "Security validation error (CSRF). Please reload the page.";
        $feedback_type = "error";
    } else {
        $target_user_id = (int)($_POST['target_user_id'] ?? 0);
        $pokemon_id = (int)($_POST['poke'] ?? 0);

        if ($target_user_id <= 0 || $pokemon_id <= 0) {
            $feedback = "Please select a Pokémon and a valid user ID.";
            $feedback_type = "error";
        } elseif ($target_user_id === $id) {
            $feedback = "You cannot send a Pokémon to yourself!";
            $feedback_type = "error";
        } else {
            $target_user = db_fetch_one($conn, "SELECT id, username FROM users WHERE id = ?", [$target_user_id]);
            if (!$target_user) {
                $feedback = "The specified user ID does not exist.";
                $feedback_type = "error";
            } else {
                $poke = db_fetch_one($conn, "SELECT * FROM pokemon WHERE id = ? AND owner_id = ?", [$pokemon_id, $id]);
                if (!$poke) {
                    $feedback = "That Pokémon does not belong to you or is not available.";
                    $feedback_type = "error";
                } else {
                    // Transfer pokemon and move to target's box (slot 7)
                    db_query($conn, "UPDATE pokemon SET owner_id = ?, slot = 7 WHERE id = ?", [$target_user_id, $pokemon_id]);
                    $feedback = "Successfully sent " . e($poke['nickname']) . " to Trainer #" . $target_user_id . " (" . e($target_user['username']) . ")!";
                    $feedback_type = "success";
                }
            }
        }
    }
}

// Fetch user's boxed pokemon with a single JOIN query
$boxed_pokemon = db_fetch_all($conn, "SELECT p.id, p.nickname, p.level, p.gender, t.name as type_name, d.name as poke_name 
    FROM pokemon p 
    LEFT JOIN types t ON p.type = t.id 
    LEFT JOIN pokedex d ON p.pokedex_id = d.id 
    WHERE p.owner_id = ? AND p.slot = 7 AND p.status = 1 
    ORDER BY p.level DESC", [$id]);
?>
<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class='fa-solid fa-paper-plane'></i></span>
        <span>Pokémon Transfer Center</span>
    </div>
    <span class="ch-badge">Gifts & Trades</span>
</li>

<li class="main">
    <div style="max-width: 600px; margin: 15px auto; text-align: center;">
        <img src="images/avatars/363.png" style="width: 80px; height: 80px; border-radius: 50%; margin-bottom: 10px;" alt="Professor"/>
        <p style="color: var(--text-muted);">Gift one of your boxed Pokémon to another trainer. If you wish to send money instead, click <a href="sendmoney.php"><strong>Here</strong></a>.</p>

        <?php if (!empty($feedback)): ?>
            <div class="<?php echo $feedback_type === 'success' ? 'card success-card' : 'error'; ?>" style="padding: 12px; margin: 15px auto; border-radius: 6px;">
                <?php echo $feedback; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="sendpokemon.php" style="background: rgba(14, 20, 34, 0.6); border: 1px solid var(--border-subtle); padding: 22px; border-radius: var(--radius-md); max-width: 440px; margin: 20px auto; text-align: left;">
            <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
            
            <div style="margin-bottom: 14px;">
                <label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Recipient Trainer ID:</label>
                <input type="number" name="target_user_id" placeholder="e.g. 42" value="<?php echo e($_GET['target_user_id'] ?? $_GET['id'] ?? ''); ?>" style="width: 100%; box-sizing: border-box;" required>
            </div>
            
            <div style="margin-bottom: 18px;">
                <label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Select Pokémon (from your Box):</label>
                <?php if (empty($boxed_pokemon)): ?>
                    <p style="color: #f87171; font-size: 13px;">No Pokémon available in your box to send. Move a Pokémon from your party to your box first.</p>
                <?php else: ?>
                    <select name="poke" style="width: 100%; padding: 10px; box-sizing: border-box;" required>
                        <?php foreach ($boxed_pokemon as $bp): 
                            $prefix = ($bp['type_name'] && $bp['type_name'] !== 'Normal') ? $bp['type_name'] . ' ' : '';
                            $display_name = $prefix . ($bp['poke_name'] ?? $bp['nickname']);
                        ?>
                            <option value="<?php echo (int)$bp['id']; ?>">
                                <?php echo e($display_name); ?> - Level: <?php echo (int)$bp['level']; ?> (<?php echo e($bp['gender']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>
            
            <button type="submit" name="pokemon" class="button" style="width: 100%; padding: 10px; cursor: pointer;" <?php echo empty($boxed_pokemon) ? 'disabled' : ''; ?>><i class='fa-solid fa-gift'></i> Send Pokémon as Gift</button>
        </form>

        <p style="font-size: 12px; color: var(--text-dim);">*Note: Once sent, the Pokémon cannot be recovered without mutual agreement with the other trainer.</p>
    </div>
</li>
<?php include 'include/footer.php'; ?>