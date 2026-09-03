<?php 
require_once 'include/top_header.php';

$trade_action_feedback = '';
$trade_action_type = '';

// -------------------------------------------------------------
// POST Handler: Create Trade Offer
// -------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_trade'])) {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== ($_SESSION['csrf_token'] ?? '')) {
        $trade_action_feedback = "Security validation error (CSRF). Please reload and try again.";
        $trade_action_type = "error";
    } else {
        $partner_id = (int)($_POST['partner_id'] ?? 0);
        $starter_pokes_raw = $_POST['starter_pokemon'] ?? [];
        $partner_pokes_raw = $_POST['partner_pokemon'] ?? [];

        if ($partner_id <= 0 || $partner_id === $id) {
            $trade_action_feedback = "Invalid trade partner selected.";
            $trade_action_type = "error";
        } else {
            $partner_user = db_fetch_one($conn, "SELECT id, username FROM users WHERE id = ?", [$partner_id]);
            if (!$partner_user) {
                $trade_action_feedback = "Selected partner does not exist.";
                $trade_action_type = "error";
            } else {
                // Filter valid integer IDs
                $valid_starter_pokes = [];
                foreach ((array)$starter_pokes_raw as $pid) {
                    $pid = (int)$pid;
                    if ($pid > 0) {
                        // Verify ownership and availability in box
                        $check_own = db_fetch_one($conn, "SELECT id FROM pokemon WHERE id = ? AND owner_id = ? AND slot = 7 AND status = 1", [$pid, $id]);
                        if ($check_own) {
                            $valid_starter_pokes[] = $pid;
                        }
                    }
                }

                $valid_partner_pokes = [];
                foreach ((array)$partner_pokes_raw as $pid) {
                    $pid = (int)$pid;
                    if ($pid > 0) {
                        // Verify partner ownership and availability in box
                        $check_partner = db_fetch_one($conn, "SELECT id FROM pokemon WHERE id = ? AND owner_id = ? AND slot = 7 AND status = 1", [$pid, $partner_id]);
                        if ($check_partner) {
                            $valid_partner_pokes[] = $pid;
                        }
                    }
                }

                if (empty($valid_starter_pokes) && empty($valid_partner_pokes)) {
                    $trade_action_feedback = "You must select at least one Pokémon to trade or request!";
                    $trade_action_type = "error";
                } else {
                    $json_starter = json_encode(array_values(array_unique($valid_starter_pokes)));
                    $json_partner = json_encode(array_values(array_unique($valid_partner_pokes)));

                    db_query($conn, "INSERT INTO trades (starter_id, starter_pokemon, partner_id, partner_pokemon, status) VALUES (?, ?, ?, ?, 0)", [
                        $id,
                        $json_starter,
                        $partner_id,
                        $json_partner
                    ]);

                    $new_trade_id = mysqli_insert_id($conn);
                    $trade_action_feedback = "Trade offer successfully created and sent to " . e($partner_user['username']) . "! <a href='trading.php?id=" . $new_trade_id . "' class='button' style='padding: 4px 10px; font-size: 12px; margin-left: 8px;'>View Trade #" . $new_trade_id . "</a>";
                    $trade_action_type = "success";
                }
            }
        }
    }
}

// -------------------------------------------------------------
// View State 1: Specific Trade Inspection (trading.php?id=...)
// -------------------------------------------------------------
if (isset($_GET["id"]) && !isset($_GET["p"])) {
    $trade_id = (int)$_GET["id"];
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
                    <p>That trade offer does not exist or has already been removed.</p>
                    <a href='trading.php' class='button'><i class='fa-solid fa-arrow-left'></i> Return to Trading Hub</a>
                </div>
              </li>";
        include 'include/footer.php';
        exit();
    }

    $starter_user = db_fetch_one($conn, "SELECT id, username, avatar, rank FROM users WHERE id = ?", [(int)$trade['starter_id']]);
    $partner_user = db_fetch_one($conn, "SELECT id, username, avatar, rank FROM users WHERE id = ?", [(int)$trade['partner_id']]);

    $starter_pokes_ids = json_decode($trade['starter_pokemon'] ?? '[]', true) ?: [];
    $partner_pokes_ids = json_decode($trade['partner_pokemon'] ?? '[]', true) ?: [];

    // Helper to fetch pokemon details
    $fetch_pokes_details = function(array $pids) use ($conn): array {
        if (empty($pids)) return [];
        $sanitized_ids = array_map('intval', array_filter($pids, fn($v) => (int)$v > 0));
        if (empty($sanitized_ids)) return [];
        $placeholders = implode(',', array_fill(0, count($sanitized_ids), '?'));
        return db_fetch_all($conn, "SELECT p.*, t.name AS type_name, d.name AS poke_name 
            FROM pokemon p 
            LEFT JOIN types t ON p.type = t.id 
            LEFT JOIN pokedex d ON p.pokedex_id = d.id 
            WHERE p.id IN ($placeholders)", $sanitized_ids);
    };

    $starter_pokemon_list = $fetch_pokes_details($starter_pokes_ids);
    $partner_pokemon_list = $fetch_pokes_details($partner_pokes_ids);

    $is_starter = ($id === (int)$trade['starter_id']);
    $is_partner = ($id === (int)$trade['partner_id']);
    $trade_status = (int)$trade['status'];
    ?>
    <li class="header">
        <div class="content-header-title">
            <span class="ch-icon"><i class="fa-solid fa-handshake"></i></span>
            <span>Trade Proposal #<?php echo $trade_id; ?></span>
        </div>
        <span class="ch-badge" style="background: <?php echo $trade_status === 0 ? 'rgba(59, 130, 246, 0.2)' : ($trade_status === 1 ? 'rgba(16, 185, 129, 0.2)' : 'rgba(239, 68, 68, 0.2)'); ?>;">
            <?php echo $trade_status === 0 ? 'Pending Offer' : ($trade_status === 1 ? 'Completed' : 'Cancelled'); ?>
        </span>
    </li>

    <li class="main">
        <div style="max-width: 900px; margin: 0 auto;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <a href="trading.php" class="button" style="background: rgba(255,255,255,0.08); padding: 6px 14px; font-size: 13px;">
                    <i class="fa-solid fa-arrow-left"></i> Back to Trading Hub
                </a>
                <span style="font-size: 13px; color: var(--text-dim);">
                    Initiator: <strong><?php echo e($starter_user['username'] ?? 'Unknown'); ?></strong> &rarr; Recipient: <strong><?php echo e($partner_user['username'] ?? 'Unknown'); ?></strong>
                </span>
            </div>

            <!-- 2-Column Trade Exchange Visualizer -->
            <div style="display: grid; grid-template-columns: 1fr auto 1fr; gap: 16px; align-items: stretch; margin-bottom: 24px;">
                <!-- Left: Initiator's Offer -->
                <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md);">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.08);">
                        <img src="images/avatars/<?php echo e($starter_user['avatar'] ?? '0'); ?>.png" style="width: 40px; height: 40px; border-radius: 50%;" alt="Avatar">
                        <div>
                            <h4 style="margin: 0; font-size: 15px;"><?php echo e($starter_user['username'] ?? 'Trainer'); ?> Offers:</h4>
                            <span style="font-size: 11px; color: var(--text-dim);"><?php echo $is_starter ? '(You)' : '(Initiator)'; ?></span>
                        </div>
                    </div>

                    <?php if (empty($starter_pokemon_list)): ?>
                        <p style="color: var(--text-muted); font-size: 13px; text-align: center; margin: 30px 0;">(No Pokémon offered)</p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($starter_pokemon_list as $sp): 
                                $sptype = $sp['type_name'] ?? 'Normal';
                                $spname = $sp['poke_name'] ?? $sp['nickname'];
                                $dexid = sprintf("%03d", (int)$sp['pokedex_id']);
                            ?>
                                <div style="display: flex; align-items: center; gap: 12px; background: rgba(30, 41, 59, 0.6); padding: 10px; border-radius: var(--radius-sm); border: 1px solid rgba(255,255,255,0.05);">
                                    <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 36px; height: 36px;" alt="<?php echo e($spname); ?>" onerror="this.src='images/pokeball.gif';">
                                    <div style="flex: 1;">
                                        <div style="font-weight: 700; font-size: 13px; color: var(--text-main);"><?php echo e($sp['nickname']); ?></div>
                                        <div style="font-size: 11px; color: var(--text-muted);"><?php echo e($spname); ?> &bull; Lv. <?php echo (int)$sp['level']; ?></div>
                                    </div>
                                    <span class="slot-type-badge type-<?php echo strtolower($sptype); ?>" style="font-size: 10px;"><?php echo e($sptype); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Center: Exchange Arrow Icon -->
                <div style="display: flex; align-items: center; justify-content: center; padding: 10px;">
                    <div style="width: 44px; height: 44px; border-radius: 50%; background: rgba(59, 130, 246, 0.2); border: 1px solid #3b82f6; display: flex; align-items: center; justify-content: center; color: #60a5fa; font-size: 18px;">
                        <i class="fa-solid fa-right-left"></i>
                    </div>
                </div>

                <!-- Right: Partner's Offer / Request -->
                <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md);">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px; padding-bottom: 10px; border-bottom: 1px solid rgba(255,255,255,0.08);">
                        <img src="images/avatars/<?php echo e($partner_user['avatar'] ?? '0'); ?>.png" style="width: 40px; height: 40px; border-radius: 50%;" alt="Avatar">
                        <div>
                            <h4 style="margin: 0; font-size: 15px;"><?php echo e($partner_user['username'] ?? 'Partner'); ?> Gives:</h4>
                            <span style="font-size: 11px; color: var(--text-dim);"><?php echo $is_partner ? '(You)' : '(Partner)'; ?></span>
                        </div>
                    </div>

                    <?php if (empty($partner_pokemon_list)): ?>
                        <p style="color: var(--text-muted); font-size: 13px; text-align: center; margin: 30px 0;">(No Pokémon requested)</p>
                    <?php else: ?>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <?php foreach ($partner_pokemon_list as $pp): 
                                $pptype = $pp['type_name'] ?? 'Normal';
                                $ppname = $pp['poke_name'] ?? $pp['nickname'];
                                $dexid = sprintf("%03d", (int)$pp['pokedex_id']);
                            ?>
                                <div style="display: flex; align-items: center; gap: 12px; background: rgba(30, 41, 59, 0.6); padding: 10px; border-radius: var(--radius-sm); border: 1px solid rgba(255,255,255,0.05);">
                                    <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 36px; height: 36px;" alt="<?php echo e($ppname); ?>" onerror="this.src='images/pokeball.gif';">
                                    <div style="flex: 1;">
                                        <div style="font-weight: 700; font-size: 13px; color: var(--text-main);"><?php echo e($pp['nickname']); ?></div>
                                        <div style="font-size: 11px; color: var(--text-muted);"><?php echo e($ppname); ?> &bull; Lv. <?php echo (int)$pp['level']; ?></div>
                                    </div>
                                    <span class="slot-type-badge type-<?php echo strtolower($pptype); ?>" style="font-size: 10px;"><?php echo e($pptype); ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Action Controls -->
            <div class="card" style="background: rgba(15, 23, 42, 0.5); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md); text-align: center;">
                <?php if ($trade_status === 0): ?>
                    <?php if ($is_partner): ?>
                        <p style="color: #60a5fa; font-size: 14px; margin-bottom: 16px;">
                            <strong><?php echo e($starter_user['username']); ?></strong> has proposed this trade offer to you. Do you accept this exchange?
                        </p>
                        <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
                            <form method="POST" action="complete.php?id=<?php echo $trade_id; ?>" style="display: inline;">
                                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
                                <button type="submit" name="complete" class="button" style="background: linear-gradient(135deg, #10b981, #059669) !important; padding: 10px 24px; font-size: 14px; cursor: pointer;">
                                    <i class="fa-solid fa-check"></i> Accept & Complete Trade
                                </button>
                            </form>
                            <a href="delete.php?id=<?php echo $trade_id; ?>" class="button" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #f87171; padding: 10px 24px; font-size: 14px;">
                                <i class="fa-solid fa-xmark"></i> Decline Trade
                            </a>
                        </div>
                    <?php elseif ($is_starter): ?>
                        <p style="color: var(--text-muted); font-size: 14px; margin-bottom: 16px;">
                            You created this trade offer. It is currently awaiting review by <strong><?php echo e($partner_user['username']); ?></strong>.
                        </p>
                        <a href="delete.php?id=<?php echo $trade_id; ?>" class="button" style="background: rgba(239, 68, 68, 0.2); border: 1px solid rgba(239, 68, 68, 0.4); color: #f87171; padding: 10px 24px; font-size: 14px;">
                            <i class="fa-solid fa-trash"></i> Cancel & Remove Trade Offer
                        </a>
                    <?php else: ?>
                        <p style="color: var(--text-muted); font-size: 14px;">You are viewing a public trade overview.</p>
                    <?php endif; ?>
                <?php elseif ($trade_status === 1): ?>
                    <p style="color: #34d399; font-weight: 700; font-size: 15px; margin: 0;">
                        <i class="fa-solid fa-circle-check"></i> This trade exchange was completed successfully!
                    </p>
                <?php else: ?>
                    <p style="color: #94a3b8; font-size: 14px; margin: 0;">
                        <i class="fa-solid fa-ban"></i> This trade was cancelled or removed.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </li>
    <?php
    include 'include/footer.php';
    exit();
}

// -------------------------------------------------------------
// View State 2: Create Trade Form (trading.php?p=...)
// -------------------------------------------------------------
if (isset($_GET["p"]) && !empty($_GET["p"])) {
    $raw_p = trim($_GET["p"]);
    if (is_numeric($raw_p)) {
        $partner = db_fetch_one($conn, "SELECT id, username, avatar FROM users WHERE id = ?", [(int)$raw_p]);
    } else {
        $partner = db_fetch_one($conn, "SELECT id, username, avatar FROM users WHERE username = ?", [$raw_p]);
    }

    if (!$partner) {
        $trade_action_feedback = "The specified trade partner '$raw_p' does not exist.";
        $trade_action_type = "error";
    } elseif ((int)$partner['id'] === $id) {
        $trade_action_feedback = "You cannot create a trade with yourself!";
        $trade_action_type = "error";
    } else {
        $partner_id = (int)$partner['id'];

        // Fetch User's Boxed Pokemon (slot 7, status 1)
        $my_boxed = db_fetch_all($conn, "SELECT p.*, t.name AS type_name, d.name AS poke_name 
            FROM pokemon p 
            LEFT JOIN types t ON p.type = t.id 
            LEFT JOIN pokedex d ON p.pokedex_id = d.id 
            WHERE p.owner_id = ? AND p.slot = 7 AND p.status = 1 
            ORDER BY p.level DESC", [$id]);

        // Fetch Partner's Boxed Pokemon (slot 7, status 1)
        $partner_boxed = db_fetch_all($conn, "SELECT p.*, t.name AS type_name, d.name AS poke_name 
            FROM pokemon p 
            LEFT JOIN types t ON p.type = t.id 
            LEFT JOIN pokedex d ON p.pokedex_id = d.id 
            WHERE p.owner_id = ? AND p.slot = 7 AND p.status = 1 
            ORDER BY p.level DESC", [$partner_id]);
        ?>
        <li class="header">
            <div class="content-header-title">
                <span class="ch-icon"><i class="fa-solid fa-handshake"></i></span>
                <span>Propose Trade to: <strong><?php echo e($partner['username']); ?></strong></span>
            </div>
            <span class="ch-badge">Create Trade</span>
        </li>

        <li class="main">
            <div style="max-width: 900px; margin: 0 auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <a href="trading.php" class="button" style="background: rgba(255,255,255,0.08); padding: 6px 14px; font-size: 13px;">
                        <i class="fa-solid fa-arrow-left"></i> Cancel & Return
                    </a>
                    <span style="font-size: 13px; color: var(--text-dim);">
                        Trading with: <strong style="color: #60a5fa;"><?php echo e($partner['username']); ?></strong> (#<?php echo $partner_id; ?>)
                    </span>
                </div>

                <form method="POST" action="trading.php">
                    <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token'] ?? ''); ?>">
                    <input type="hidden" name="partner_id" value="<?php echo $partner_id; ?>">

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                        <!-- Column 1: Your Boxed Pokémon -->
                        <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md);">
                            <h3 style="margin: 0 0 8px; font-size: 16px; color: #34d399; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-box-open"></i> Your Boxed Pokémon (Offer)
                            </h3>
                            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 14px;">Select the Pokémon you want to send in exchange:</p>

                            <?php if (empty($my_boxed)): ?>
                                <div style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); padding: 14px; border-radius: var(--radius-sm); text-align: center; color: #f87171; font-size: 13px;">
                                    <p style="margin: 0 0 8px;">You have no Pokémon available in your PC Box (Slot 7).</p>
                                    <a href="box.php" class="button" style="padding: 4px 12px; font-size: 12px;">Move Pokémon to Box &rarr;</a>
                                </div>
                            <?php else: ?>
                                <div style="max-height: 380px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; padding-right: 4px;">
                                    <?php foreach ($my_boxed as $mb): 
                                        $mbtype = $mb['type_name'] ?? 'Normal';
                                        $mbname = $mb['poke_name'] ?? $mb['nickname'];
                                        $dexid = sprintf("%03d", (int)$mb['pokedex_id']);
                                    ?>
                                        <label style="display: flex; align-items: center; gap: 10px; background: rgba(30, 41, 59, 0.5); padding: 8px 12px; border-radius: var(--radius-sm); border: 1px solid rgba(255,255,255,0.06); cursor: pointer; transition: all 0.2s ease;">
                                            <input type="checkbox" name="starter_pokemon[]" value="<?php echo (int)$mb['id']; ?>" style="width: 16px; height: 16px; cursor: pointer;">
                                            <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 32px; height: 32px;" alt="<?php echo e($mbname); ?>" onerror="this.src='images/pokeball.gif';">
                                            <div style="flex: 1; min-width: 0;">
                                                <div style="font-weight: 700; font-size: 13px; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo e($mb['nickname']); ?></div>
                                                <div style="font-size: 11px; color: var(--text-muted);"><?php echo e($mbname); ?> &bull; Lv. <?php echo (int)$mb['level']; ?></div>
                                            </div>
                                            <span class="slot-type-badge type-<?php echo strtolower($mbtype); ?>" style="font-size: 9px; padding: 2px 6px;"><?php echo e($mbtype); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Column 2: Partner's Boxed Pokémon -->
                        <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md);">
                            <h3 style="margin: 0 0 8px; font-size: 16px; color: #60a5fa; display: flex; align-items: center; gap: 8px;">
                                <i class="fa-solid fa-box"></i> <?php echo e($partner['username']); ?>'s Box (Request)
                            </h3>
                            <p style="font-size: 12px; color: var(--text-muted); margin-bottom: 14px;">Select the Pokémon you want to receive from them:</p>

                            <?php if (empty($partner_boxed)): ?>
                                <div style="background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.1); padding: 14px; border-radius: var(--radius-sm); text-align: center; color: var(--text-muted); font-size: 13px;">
                                    <?php echo e($partner['username']); ?> currently has no Pokémon stored in their PC Box.
                                </div>
                            <?php else: ?>
                                <div style="max-height: 380px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; padding-right: 4px;">
                                    <?php foreach ($partner_boxed as $pb): 
                                        $pbtype = $pb['type_name'] ?? 'Normal';
                                        $pbname = $pb['poke_name'] ?? $pb['nickname'];
                                        $dexid = sprintf("%03d", (int)$pb['pokedex_id']);
                                    ?>
                                        <label style="display: flex; align-items: center; gap: 10px; background: rgba(30, 41, 59, 0.5); padding: 8px 12px; border-radius: var(--radius-sm); border: 1px solid rgba(255,255,255,0.06); cursor: pointer; transition: all 0.2s ease;">
                                            <input type="checkbox" name="partner_pokemon[]" value="<?php echo (int)$pb['id']; ?>" style="width: 16px; height: 16px; cursor: pointer;">
                                            <img src="images/icons/Normal/<?php echo $dexid; ?>.gif" style="width: 32px; height: 32px;" alt="<?php echo e($pbname); ?>" onerror="this.src='images/pokeball.gif';">
                                            <div style="flex: 1; min-width: 0;">
                                                <div style="font-weight: 700; font-size: 13px; color: var(--text-main); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo e($pb['nickname']); ?></div>
                                                <div style="font-size: 11px; color: var(--text-muted);"><?php echo e($pbname); ?> &bull; Lv. <?php echo (int)$pb['level']; ?></div>
                                            </div>
                                            <span class="slot-type-badge type-<?php echo strtolower($pbtype); ?>" style="font-size: 9px; padding: 2px 6px;"><?php echo e($pbtype); ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div style="text-align: center;">
                        <button type="submit" name="submit_trade" class="button btn-cta-primary" style="padding: 12px 32px; font-size: 15px;">
                            <i class="fa-solid fa-paper-plane"></i> Send Trade Proposal
                        </button>
                    </div>
                </form>
            </div>
        </li>
        <?php
        include 'include/footer.php';
        exit();
    }
}

// -------------------------------------------------------------
// View State 3: Main Trading Hub Dashboard
// -------------------------------------------------------------
$incoming_trades = db_fetch_all($conn, "SELECT t.*, u.username AS starter_name, u.avatar AS starter_avatar 
    FROM trades t 
    LEFT JOIN users u ON t.starter_id = u.id 
    WHERE t.partner_id = ? AND t.status = 0 
    ORDER BY t.trade_id DESC", [$id]);

$outgoing_trades = db_fetch_all($conn, "SELECT t.*, u.username AS partner_name, u.avatar AS partner_avatar 
    FROM trades t 
    LEFT JOIN users u ON t.partner_id = u.id 
    WHERE t.starter_id = ? AND t.status = 0 
    ORDER BY t.trade_id DESC", [$id]);
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-handshake"></i></span>
        <span>Secure Trading Hub</span>
    </div>
    <span class="ch-badge">P2P Exchange</span>
</li>

<li class="main">
    <div style="max-width: 800px; margin: 0 auto;">
        <?php if (!empty($trade_action_feedback)): ?>
            <div class="<?php echo $trade_action_type === 'success' ? 'card success-card' : 'error'; ?>" style="padding: 14px; margin-bottom: 20px; border-radius: var(--radius-md);">
                <?php echo $trade_action_feedback; ?>
            </div>
        <?php endif; ?>

        <!-- Initiate New Trade Card -->
        <div class="card" style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); padding: 22px; border-radius: var(--radius-md); margin-bottom: 24px;">
            <h3 style="margin: 0 0 8px; font-size: 16px; color: #fbbf24; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-plus-circle"></i> Create New Trade Proposal
            </h3>
            <p style="color: var(--text-muted); font-size: 13px; margin-bottom: 16px;">
                Enter the username or Trainer ID of the person you would like to trade with:
            </p>

            <form method="GET" action="trading.php" style="display: flex; gap: 10px; max-width: 480px;">
                <input type="text" name="p" placeholder="Enter Username or Trainer ID (e.g. Ash or 42)" style="flex: 1; padding: 10px; box-sizing: border-box;" required>
                <button type="submit" class="button" style="padding: 10px 20px; white-space: nowrap;">
                    <i class="fa-solid fa-magnifying-glass"></i> Select Partner
                </button>
            </form>
        </div>

        <!-- Section 1: Offers Received (Pending Action) -->
        <div class="card" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md); margin-bottom: 24px;">
            <h3 style="margin: 0 0 14px; font-size: 16px; color: #60a5fa; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-inbox"></i> Trade Offers Received (<?php echo count($incoming_trades); ?>)
            </h3>

            <?php if (empty($incoming_trades)): ?>
                <p style="color: var(--text-dim); font-size: 13px; margin: 10px 0;">You have no open trade proposals from other trainers.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($incoming_trades as $in_trade): 
                        $starter_pokes_count = count(json_decode($in_trade['starter_pokemon'] ?? '[]', true) ?: []);
                        $partner_pokes_count = count(json_decode($in_trade['partner_pokemon'] ?? '[]', true) ?: []);
                    ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255,255,255,0.06); padding: 12px 16px; border-radius: var(--radius-sm); flex-wrap: wrap; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="images/avatars/<?php echo e($in_trade['starter_avatar'] ?? '0'); ?>.png" style="width: 36px; height: 36px; border-radius: 50%;" alt="Avatar">
                                <div>
                                    <div style="font-weight: 700; font-size: 14px; color: var(--text-main);">
                                        Offer from <a href="profile.php?id=<?php echo (int)$in_trade['starter_id']; ?>" style="color: #60a5fa;"><?php echo e($in_trade['starter_name'] ?? 'Trainer'); ?></a>
                                    </div>
                                    <div style="font-size: 11px; color: var(--text-muted);">
                                        Trade #<?php echo (int)$in_trade['trade_id']; ?> &bull; Offers <?php echo $starter_pokes_count; ?> Pokémon &bull; Requests <?php echo $partner_pokes_count; ?> Pokémon
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; gap: 8px;">
                                <a href="trading.php?id=<?php echo (int)$in_trade['trade_id']; ?>" class="button" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important; padding: 6px 14px; font-size: 12px;">
                                    <i class="fa-solid fa-eye"></i> View & Respond
                                </a>
                                <a href="delete.php?id=<?php echo (int)$in_trade['trade_id']; ?>" class="button" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 6px 12px; font-size: 12px;" onclick="return confirm('Are you sure you want to decline this trade?');">
                                    <i class="fa-solid fa-xmark"></i> Decline
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Section 2: Your Sent Proposals -->
        <div class="card" style="background: rgba(15, 23, 42, 0.6); border: 1px solid var(--border-subtle); padding: 20px; border-radius: var(--radius-md);">
            <h3 style="margin: 0 0 14px; font-size: 16px; color: #34d399; display: flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-paper-plane"></i> Your Active Sent Offers (<?php echo count($outgoing_trades); ?>)
            </h3>

            <?php if (empty($outgoing_trades)): ?>
                <p style="color: var(--text-dim); font-size: 13px; margin: 10px 0;">You have not sent any pending trade offers.</p>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <?php foreach ($outgoing_trades as $out_trade): 
                        $starter_pokes_count = count(json_decode($out_trade['starter_pokemon'] ?? '[]', true) ?: []);
                        $partner_pokes_count = count(json_decode($out_trade['partner_pokemon'] ?? '[]', true) ?: []);
                    ?>
                        <div style="display: flex; align-items: center; justify-content: space-between; background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(255,255,255,0.06); padding: 12px 16px; border-radius: var(--radius-sm); flex-wrap: wrap; gap: 10px;">
                            <div style="display: flex; align-items: center; gap: 12px;">
                                <img src="images/avatars/<?php echo e($out_trade['partner_avatar'] ?? '0'); ?>.png" style="width: 36px; height: 36px; border-radius: 50%;" alt="Avatar">
                                <div>
                                    <div style="font-weight: 700; font-size: 14px; color: var(--text-main);">
                                        Sent to <a href="profile.php?id=<?php echo (int)$out_trade['partner_id']; ?>" style="color: #34d399;"><?php echo e($out_trade['partner_name'] ?? 'Trainer'); ?></a>
                                    </div>
                                    <div style="font-size: 11px; color: var(--text-muted);">
                                        Trade #<?php echo (int)$out_trade['trade_id']; ?> &bull; You offer <?php echo $starter_pokes_count; ?> &bull; You request <?php echo $partner_pokes_count; ?>
                                    </div>
                                </div>
                            </div>

                            <div style="display: flex; gap: 8px;">
                                <a href="trading.php?id=<?php echo (int)$out_trade['trade_id']; ?>" class="button" style="background: rgba(255,255,255,0.08); padding: 6px 14px; font-size: 12px;">
                                    <i class="fa-solid fa-eye"></i> View Details
                                </a>
                                <a href="delete.php?id=<?php echo (int)$out_trade['trade_id']; ?>" class="button" style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); color: #f87171; padding: 6px 12px; font-size: 12px;" onclick="return confirm('Are you sure you want to cancel this trade proposal?');">
                                    <i class="fa-solid fa-trash"></i> Cancel
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</li>

<?php include 'include/footer.php'; ?>
