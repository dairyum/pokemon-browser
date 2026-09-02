<?php 
require_once 'include/top_header.php';

$page = "Promotional Pokemon";
$date = time();
db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [$date, $page, $id]);

$user_record = db_fetch_one($conn, "SELECT money, username FROM users WHERE id = ?", [$id]);
$current_money = (int)($user_record['money'] ?? 0);
$username = $user_record['username'] ?? ($_SESSION['user'] ?? '');

// Fetch latest active promo
$promo = db_fetch_one($conn, "SELECT * FROM promos ORDER BY promo_id DESC LIMIT 1");

// Auto-seed default promo if database table is empty
if (!$promo) {
    db_query($conn, "INSERT INTO promos (pokedex_id, type_id, type_name, name, price) VALUES (25, 2, 'Shiny', 'Pikachu', 15000)");
    $promo = db_fetch_one($conn, "SELECT * FROM promos ORDER BY promo_id DESC LIMIT 1");
}

$promo_name = $promo['name'] ?? 'Pikachu';
$promo_price = (int)($promo['price'] ?? 15000);
$pokedex_id = (int)($promo['pokedex_id'] ?? 25);
$type_name = $promo['type_name'] ?? 'Shiny';
$type_id = (int)($promo['type_id'] ?? 2);

// Check if user already claimed today's promo
$has_claimed = (bool)db_fetch_one($conn, "SELECT 1 FROM promo WHERE username = ?", [$username]);

$purchase_msg = '';
$purchase_success = false;

// Handle Purchase Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['buy_promo'])) {
    if ($has_claimed) {
        $purchase_msg = "You have already claimed this promotional Pokémon! Only one purchase is allowed per promotion rotation.";
    } elseif ($current_money < $promo_price) {
        $purchase_msg = "Insufficient funds! You need $" . number_format($promo_price) . " P$ but only have $" . number_format($current_money) . " P$.";
    } else {
        // Calculate Level 5 stats
        $level = 5;
        $exp = 125;
        $pokedex = $pokedex_id;
        $Type = $type_id;

        include 'include/gender.php';
        include 'include/stats.php';

        // Insert into player's box (slot 7)
        db_query($conn, "INSERT INTO pokemon (
            pokedex_id, original_owner, owner_id, nickname, type, 
            experience, level, gender, slot, attack, defense, 
            hp, spattack, spdeffense, speed, move_slot_1, move_slot_2, move_slot_3, move_slot_4
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 7, ?, ?, ?, ?, ?, ?, 1, 2, 3, 4)", [
            $pokedex, $id, $id, $promo_name, $Type,
            $exp, $level, $gender, $attack, $defence,
            $hp, $SpAttack, $SpDefence, $speed
        ]);

        // Deduct money and record claim
        $current_money -= $promo_price;
        $_SESSION['money'] = $current_money;
        db_query($conn, "UPDATE users SET money = ? WHERE id = ?", [$current_money, $id]);
        db_query($conn, "INSERT INTO promo (username) VALUES (?)", [$username]);

        $has_claimed = true;
        $purchase_success = true;
        $purchase_msg = "Congratulations! You purchased <strong>" . e($type_name . ' ' . $promo_name) . "</strong>! It has been safely delivered to your <a href='box.php' style='color:#60a5fa; text-decoration:underline;'>Pokémon Box</a>.";
    }
}

$can_afford = ($current_money >= $promo_price);
$sprite_path = "images/Pokemon/{$type_name}/{$promo_name}.png";
$fallback_sprite = "images/Pokemon/Normal/{$promo_name}.png";
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-gift"></i></span>
        <span>Promotional Pokémon</span>
    </div>
    <span class="ch-badge">Special Edition</span>
</li>

<li class="main">
    <div style="max-width: 680px; margin: 15px auto;">
        <!-- Notification Alert -->
        <?php if ($purchase_msg !== ''): ?>
            <div class="<?php echo $purchase_success ? 'card' : 'error'; ?>" style="margin-bottom: 18px; text-align: center; <?php echo $purchase_success ? 'border: 1px solid #10b981; background: rgba(16, 185, 129, 0.1);' : ''; ?>">
                <?php if ($purchase_success): ?>
                    <i class="fa-solid fa-circle-check" style="color: #34d399; font-size: 24px; margin-bottom: 6px; display: block;"></i>
                    <p style="color: #fff; margin: 0; font-size: 14px;"><?php echo $purchase_msg; ?></p>
                <?php else: ?>
                    <i class="fa-solid fa-circle-exclamation" style="font-size: 20px; margin-bottom: 6px; display: block;"></i>
                    <p style="margin: 0; font-size: 14px;"><?php echo e($purchase_msg); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Featured Promo Showcase Card -->
        <div style="background: radial-gradient(circle at 50% 30%, rgba(30, 41, 59, 0.7) 0%, rgba(15, 23, 42, 0.95) 100%); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 28px 20px; text-align: center; box-shadow: 0 12px 36px rgba(0,0,0,0.5); position: relative; overflow: hidden;">
            <!-- Ribbon Badge -->
            <div style="position: absolute; top: 14px; left: 16px; display: inline-flex; align-items: center; gap: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; background: rgba(251, 191, 36, 0.15); color: #fbbf24; border: 1px solid rgba(251, 191, 36, 0.3); padding: 3px 10px; border-radius: 999px;">
                <i class="fa-solid fa-sparkles"></i> Limited Daily Promo
            </div>

            <?php if ($rank2 === 4): ?>
                <div style="position: absolute; top: 12px; right: 16px;">
                    <a href="change_promo.php" style="font-size: 11px; font-weight: 700; color: #60a5fa; text-decoration: none; padding: 4px 8px; border-radius: 4px; background: rgba(96, 165, 250, 0.1); border: 1px solid rgba(96, 165, 250, 0.3);">
                        <i class="fa-solid fa-pen-to-square"></i> Change Promo
                    </a>
                </div>
            <?php endif; ?>

            <!-- Pokemon Animated / High-Res Sprite -->
            <div style="width: 140px; height: 140px; margin: 25px auto 14px; display: flex; align-items: center; justify-content: center; background: radial-gradient(circle, rgba(251, 191, 36, 0.15) 0%, transparent 70%); border-radius: 50%;">
                <img src="<?php echo e($sprite_path); ?>" 
                     style="max-width: 115px; max-height: 115px; object-fit: contain; filter: drop-shadow(0 8px 16px rgba(0,0,0,0.6));" 
                     alt="<?php echo e($promo_name); ?>"
                     onerror="this.src='<?php echo e($fallback_sprite); ?>';">
            </div>

            <!-- Title & Variant Badge -->
            <h2 style="color: #fff; font-family: var(--font-heading); font-size: 22px; margin: 0 0 6px;">
                <?php echo e($type_name . ' ' . $promo_name); ?>
            </h2>

            <div style="display: flex; justify-content: center; gap: 8px; margin-bottom: 20px;">
                <span style="background: rgba(251, 191, 36, 0.2); color: #fbbf24; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(251, 191, 36, 0.4);">
                    <?php echo e($type_name); ?> Variant
                </span>
                <span style="background: rgba(16, 185, 129, 0.15); color: #34d399; font-size: 11px; font-weight: 800; padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(16, 185, 129, 0.3);">
                    Level 5 Starter
                </span>
            </div>

            <!-- Price & Balance Comparison Box -->
            <div style="background: rgba(10, 15, 29, 0.75); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 14px; max-width: 440px; margin: 0 auto 24px; display: flex; justify-content: space-around; align-items: center;">
                <div>
                    <span style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 2px;">Promo Price</span>
                    <strong style="color: #34d399; font-size: 18px; font-weight: 800;">
                        <i class="fa-solid fa-money-bill-wave"></i> $<?php echo number_format($promo_price); ?> P$
                    </strong>
                </div>
                <div style="width: 1px; height: 35px; background: rgba(255,255,255,0.1);"></div>
                <div>
                    <span style="font-size: 11px; color: var(--text-muted); display: block; margin-bottom: 2px;">Your Balance</span>
                    <strong style="color: <?php echo $can_afford ? '#60a5fa' : '#f87171'; ?>; font-size: 18px; font-weight: 800;">
                        $<?php echo number_format($current_money); ?> P$
                    </strong>
                </div>
            </div>

            <!-- Claim / Action State -->
            <?php if ($has_claimed): ?>
                <div style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: var(--radius-sm); padding: 12px; max-width: 440px; margin: 0 auto;">
                    <span style="color: #34d399; font-weight: 700; font-size: 14px;">
                        <i class="fa-solid fa-circle-check"></i> Already Purchased Today
                    </span>
                    <p style="color: var(--text-muted); font-size: 12px; margin: 4px 0 0;">
                        Only 1 promotional Pokémon is permitted per promotion cycle. Check back tomorrow for the next rotation!
                    </p>
                </div>
            <?php elseif (!$can_afford): ?>
                <div style="max-width: 440px; margin: 0 auto;">
                    <button class="button" disabled style="width: 100%; opacity: 0.55; cursor: not-allowed; padding: 12px; font-size: 14px;">
                        <i class="fa-solid fa-ban"></i> Insufficient Funds ($<?php echo number_format($promo_price); ?> P$ Required)
                    </button>
                    <p style="color: var(--text-muted); font-size: 12px; margin: 8px 0 0;">
                        Win battles in gyms or explore maps to earn more cash!
                    </p>
                </div>
            <?php else: ?>
                <form method="POST" action="" style="max-width: 440px; margin: 0 auto;">
                    <button type="submit" name="buy_promo" class="button" style="width: 100%; padding: 12px; font-size: 15px; font-weight: 700; background: linear-gradient(135deg, #10b981 0%, #059669 100%); box-shadow: 0 4px 16px rgba(16, 185, 129, 0.4);">
                        <i class="fa-solid fa-cart-shopping"></i> Purchase Promo Pokémon ($<?php echo number_format($promo_price); ?>)
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</li>

<?php include 'include/footer.php'; ?>