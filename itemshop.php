<?php
require_once 'include/top_header.php';

// Catalog of items available in Poké Mart
$catalog = [
    'pokeball' => [
        'id' => 1,
        'name' => 'Poké Ball',
        'category' => 'Pokéballs',
        'cost' => 100,
        'icon' => 'images/items/pokeball.png',
        'badge' => 'Standard Catch',
        'desc' => 'A device for catching wild Pokémon. It is thrown like a ball at the target.',
        'color' => '#ef4444'
    ],
    'greatball' => [
        'id' => 2,
        'name' => 'Great Ball',
        'category' => 'Pokéballs',
        'cost' => 500,
        'icon' => 'images/items/pokeball.png',
        'badge' => '1.5x Catch Rate',
        'desc' => 'A good, high-performance Ball that provides a higher Pokémon catch rate than a Poké Ball.',
        'color' => '#3b82f6'
    ],
    'ultraball' => [
        'id' => 3,
        'name' => 'Ultra Ball',
        'category' => 'Pokéballs',
        'cost' => 1200,
        'icon' => 'images/items/pokeball.png',
        'badge' => '2.0x Catch Rate',
        'desc' => 'An ultra-performance Ball that provides a higher Pokémon catch rate than a Great Ball.',
        'color' => '#f59e0b'
    ],
    'masterball' => [
        'id' => 4,
        'name' => 'Master Ball',
        'category' => 'Pokéballs',
        'cost' => 25000,
        'icon' => 'images/items/pokeball.png',
        'badge' => '100% Guaranteed',
        'desc' => 'The ultimate Ball with maximum performance. Catches any wild Pokémon without fail.',
        'color' => '#8b5cf6'
    ],
    'thunderstone' => [
        'id' => 7,
        'name' => 'Thunder Stone',
        'category' => 'Evolution Stones',
        'cost' => 2500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Electric Evolution',
        'desc' => 'Makes certain species of Pokémon evolve (e.g., Pikachu -> Raichu, Eevee -> Jolteon).',
        'color' => '#eab308'
    ],
    'firestone' => [
        'id' => 8,
        'name' => 'Fire Stone',
        'category' => 'Evolution Stones',
        'cost' => 2500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Fire Evolution',
        'desc' => 'Makes certain species of Pokémon evolve (e.g., Vulpix -> Ninetales, Eevee -> Flareon).',
        'color' => '#f97316'
    ],
    'waterstone' => [
        'id' => 9,
        'name' => 'Water Stone',
        'category' => 'Evolution Stones',
        'cost' => 2500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Water Evolution',
        'desc' => 'Makes certain species of Pokémon evolve (e.g., Poliwhirl -> Poliwrath, Eevee -> Vaporeon).',
        'color' => '#06b6d4'
    ],
    'leafstone' => [
        'id' => 10,
        'name' => 'Leaf Stone',
        'category' => 'Evolution Stones',
        'cost' => 2500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Grass Evolution',
        'desc' => 'Makes certain species of Pokémon evolve (e.g., Gloom -> Vileplume, Weepinbell -> Victreebel).',
        'color' => '#22c55e'
    ],
    'moonstone' => [
        'id' => 11,
        'name' => 'Moon Stone',
        'category' => 'Evolution Stones',
        'cost' => 3000,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Lunar Evolution',
        'desc' => 'A peculiar stone that makes Nidorina, Nidorino, Clefairy, and Jigglypuff evolve.',
        'color' => '#a855f7'
    ],
    'sunstone' => [
        'id' => 12,
        'name' => 'Sun Stone',
        'category' => 'Evolution Stones',
        'cost' => 3000,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Solar Evolution',
        'desc' => 'A peculiar stone as red as the sun that makes Gloom, Sunkern, and Cottonee evolve.',
        'color' => '#f43f5e'
    ],
    'shinystone' => [
        'id' => 13,
        'name' => 'Shiny Stone',
        'category' => 'Evolution Stones',
        'cost' => 3500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Radiant Evolution',
        'desc' => 'Shines with dazzling light. Evolves Togetic, Roselia, Minccino, and Floette.',
        'color' => '#fbbf24'
    ],
    'duskstone' => [
        'id' => 14,
        'name' => 'Dusk Stone',
        'category' => 'Evolution Stones',
        'cost' => 3500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Shadow Evolution',
        'desc' => 'As dark as dark can be. Evolves Murkrow, Misdreavus, Lampent, and Doublade.',
        'color' => '#6366f1'
    ],
    'dawnstone' => [
        'id' => 15,
        'name' => 'Dawn Stone',
        'category' => 'Evolution Stones',
        'cost' => 3500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Dawn Evolution',
        'desc' => 'Sparkles like eyes. Evolves male Kirlia into Gallade and female Snorunt into Froslass.',
        'color' => '#38bdf8'
    ],
    'everstone' => [
        'id' => 16,
        'name' => 'Everstone',
        'category' => 'Evolution Stones',
        'cost' => 1500,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Evolution Inhibitor',
        'desc' => 'Prevents the Pokémon holding this stone from evolving when leveling up.',
        'color' => '#64748b'
    ],
    'expshare' => [
        'id' => 5,
        'name' => 'Exp Share',
        'category' => 'Held Items',
        'cost' => 5000,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Passive Experience',
        'desc' => 'The holding Pokémon receives a share of Exp. points from battles without active fighting.',
        'color' => '#10b981'
    ],
    'amuletcoin' => [
        'id' => 6,
        'name' => 'Amulet Coin',
        'category' => 'Held Items',
        'cost' => 5000,
        'icon' => 'images/items/empty-pokeball.png',
        'badge' => 'Double Prize Money',
        'desc' => 'Doubles battle prize money if the holding Pokémon participates in the battle.',
        'color' => '#eab308'
    ]
];

// Fetch fresh user balance
$user_info = db_fetch_one($conn, "SELECT money FROM users WHERE id = ?", [$id]);
$current_money = (int)($user_info['money'] ?? 0);
$_SESSION['money'] = $current_money;

$notice_msg = '';
$notice_type = '';

// Handle Item Purchase
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'buy_item') {
    $item_key = trim($_POST['item_key'] ?? '');
    $quantity = max(1, min(999, (int)($_POST['quantity'] ?? 1)));

    if (!isset($catalog[$item_key])) {
        $notice_msg = "Invalid item selected for purchase.";
        $notice_type = 'error';
    } else {
        $item = $catalog[$item_key];
        $total_cost = (int)$item['cost'] * $quantity;

        if ($current_money < $total_cost) {
            $notice_msg = "Insufficient funds! You need <strong>$" . number_format($total_cost) . " P$</strong> to purchase " . $quantity . "x " . e($item['name']) . ", but you only have <strong>$" . number_format($current_money) . " P$</strong>.";
            $notice_type = 'error';
        } else {
            // Deduct money from player
            $current_money -= $total_cost;
            $_SESSION['money'] = $current_money;
            db_query($conn, "UPDATE users SET money = ? WHERE id = ?", [$current_money, $id]);

            // Check if item already exists in player's bag
            $existing = db_fetch_one($conn, "SELECT id, amount FROM bag WHERE owner_id = ? AND item_name = ?", [$id, $item_key]);

            if ($existing) {
                db_query($conn, "UPDATE bag SET amount = amount + ? WHERE id = ?", [$quantity, (int)$existing['id']]);
            } else {
                db_query($conn, "INSERT INTO bag (owner_id, item_id, item_name, amount) VALUES (?, ?, ?, ?)", [
                    $id,
                    (int)$item['id'],
                    $item_key,
                    $quantity
                ]);
            }

            $notice_msg = "Purchase Successful! You acquired <strong>" . $quantity . "x " . e($item['name']) . "</strong> for <strong>$" . number_format($total_cost) . " P$</strong>. Check your bag below!";
            $notice_type = 'success';
        }
    }
}

// Fetch Player Bag Inventory
$user_bag = db_fetch_all($conn, "SELECT * FROM bag WHERE owner_id = ? AND amount > 0 ORDER BY amount DESC", [$id]);
$bag_map = [];
$total_balls = 0;
foreach ($user_bag as $b_item) {
    $bag_map[$b_item['item_name']] = (int)$b_item['amount'];
    if (in_array($b_item['item_name'], ['pokeball', 'greatball', 'ultraball', 'masterball'])) {
        $total_balls += (int)$b_item['amount'];
    }
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-store"></i></span>
        <span>Poké Mart & Item Shop</span>
    </div>
    <span class="ch-badge">League Supplier</span>
</li>

<li class="main">
    <div style="max-width: 960px; margin: 15px auto;">

        <!-- Alert Notification -->
        <?php if ($notice_msg !== ''): ?>
            <div class="<?php echo $notice_type === 'success' ? 'card' : 'error'; ?>" style="margin-bottom: 20px; text-align: center; <?php echo $notice_type === 'success' ? 'border: 1px solid #10b981; background: rgba(16, 185, 129, 0.15);' : ''; ?>">
                <?php if ($notice_type === 'success'): ?>
                    <i class="fa-solid fa-circle-check" style="color: #34d399; font-size: 24px; margin-bottom: 6px; display: block;"></i>
                <?php else: ?>
                    <i class="fa-solid fa-triangle-exclamation" style="font-size: 24px; margin-bottom: 6px; display: block;"></i>
                <?php endif; ?>
                <p style="color: #fff; margin: 0; font-size: 14px;"><?php echo $notice_msg; ?></p>
            </div>
        <?php endif; ?>

        <!-- Trainer Balance & Quick Bag Overview HUD -->
        <div style="background: radial-gradient(circle at 50% 10%, rgba(30, 41, 59, 0.8) 0%, rgba(15, 23, 42, 0.95) 100%); border: 1px solid var(--border-subtle); border-radius: var(--radius-lg); padding: 20px; margin-bottom: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.5);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px;">
                <div>
                    <h2 style="color: #fff; margin: 0 0 4px; font-size: 20px; font-family: var(--font-heading);">
                        <i class="fa-solid fa-shop" style="color: #38bdf8; margin-right: 8px;"></i> Silph Co. Poké Mart
                    </h2>
                    <p style="color: var(--text-muted); font-size: 13px; margin: 0;">
                        Stock up on essential Pokéballs for map exploration, evolution stones, and tactical items.
                    </p>
                </div>

                <div style="display: flex; align-items: center; gap: 12px; flex-wrap: wrap;">
                    <!-- Available Money -->
                    <div style="background: rgba(10, 15, 29, 0.8); border: 1px solid rgba(16, 185, 129, 0.3); border-radius: var(--radius-sm); padding: 8px 16px; text-align: right;">
                        <span style="font-size: 11px; color: #94a3b8; display: block; text-transform: uppercase;">Trainer Balance</span>
                        <strong style="color: #34d399; font-size: 17px;">
                            <i class="fa-solid fa-money-bill-wave"></i> $<?php echo number_format($current_money); ?> P$
                        </strong>
                    </div>

                    <!-- Total Balls in Bag -->
                    <div style="background: rgba(10, 15, 29, 0.8); border: 1px solid rgba(59, 130, 246, 0.3); border-radius: var(--radius-sm); padding: 8px 16px; text-align: right;">
                        <span style="font-size: 11px; color: #94a3b8; display: block; text-transform: uppercase;">Pokéballs in Bag</span>
                        <strong style="color: #60a5fa; font-size: 17px;">
                            <i class="fa-solid fa-baseball"></i> <?php echo number_format($total_balls); ?>
                        </strong>
                    </div>

                    <!-- Quick Link to Map -->
                    <a href="maps.php?id=1" class="button" style="padding: 10px 18px; font-size: 13px; font-weight: 700; background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                        <i class="fa-solid fa-map-location-dot"></i> Go Catching
                    </a>
                </div>
            </div>

            <!-- Current Bag Inventory Pills -->
            <div style="margin-top: 16px; padding-top: 14px; border-top: 1px solid rgba(255,255,255,0.08);">
                <div style="font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; margin-bottom: 8px;">
                    <i class="fa-solid fa-backpack"></i> Your Bag Inventory:
                </div>
                <?php if (empty($user_bag)): ?>
                    <span style="color: #f87171; font-size: 13px;">
                        <i class="fa-solid fa-circle-exclamation"></i> Your bag is currently empty. Purchase some Pokéballs below to start catching wild Pokémon!
                    </span>
                <?php else: ?>
                    <div style="display: flex; flex-wrap: wrap; gap: 8px;">
                        <?php foreach ($user_bag as $b_item): 
                            $b_key = $b_item['item_name'];
                            $b_name = $catalog[$b_key]['name'] ?? ucfirst($b_key);
                            $b_color = $catalog[$b_key]['color'] ?? '#38bdf8';
                        ?>
                            <div style="display: inline-flex; align-items: center; gap: 6px; background: rgba(15, 23, 42, 0.9); border: 1px solid rgba(255,255,255,0.1); padding: 4px 10px; border-radius: 999px; font-size: 12px;">
                                <span style="width: 8px; height: 8px; border-radius: 50%; background: <?php echo $b_color; ?>;"></span>
                                <span style="color: #e2e8f0; font-weight: 600;"><?php echo e($b_name); ?>:</span>
                                <strong style="color: #38bdf8;"><?php echo number_format((int)$b_item['amount']); ?></strong>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Section 1: Pokéballs -->
        <div style="margin-bottom: 30px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h3 style="color: #fff; font-size: 18px; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-baseball" style="color: #ef4444;"></i> Pokéballs & Catching Devices
                </h3>
                <span style="font-size: 12px; color: var(--text-muted);">Required to catch wild Pokémon on maps</span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <?php foreach ($catalog as $key => $item): 
                    if ($item['category'] !== 'Pokéballs') continue;
                    $owned_count = $bag_map[$key] ?? 0;
                ?>
                    <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 18px; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.2s ease, border-color 0.2s ease; box-shadow: 0 4px 16px rgba(0,0,0,0.3);">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 48px; height: 48px; border-radius: 50%; background: rgba(255,255,255,0.05); border: 1px solid <?php echo $item['color']; ?>44; display: flex; align-items: center; justify-content: center;">
                                        <img src="<?php echo e($item['icon']); ?>" alt="<?php echo e($item['name']); ?>" style="max-width: 32px; max-height: 32px; filter: drop-shadow(0 2px 4px rgba(0,0,0,0.5));">
                                    </div>
                                    <div>
                                        <h4 style="color: #fff; margin: 0 0 2px; font-size: 16px;"><?php echo e($item['name']); ?></h4>
                                        <span style="font-size: 11px; font-weight: 700; color: <?php echo $item['color']; ?>;"><?php echo e($item['badge']); ?></span>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="color: #34d399; font-size: 16px; display: block;">$<?php echo number_format($item['cost']); ?> P$</strong>
                                    <span style="font-size: 11px; color: #94a3b8;">Owned: <strong style="color: #fff;"><?php echo number_format($owned_count); ?></strong></span>
                                </div>
                            </div>
                            <p style="color: var(--text-muted); font-size: 12px; line-height: 1.4; margin: 0 0 16px; min-height: 34px;">
                                <?php echo e($item['desc']); ?>
                            </p>
                        </div>

                        <!-- Purchase Form -->
                        <form method="POST" action="itemshop.php" style="margin: 0;">
                            <input type="hidden" name="action" value="buy_item">
                            <input type="hidden" name="item_key" value="<?php echo e($key); ?>">
                            
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <div style="flex: 1; display: flex; align-items: center; background: rgba(10, 15, 29, 0.8); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-sm); padding: 4px 8px;">
                                    <span style="font-size: 11px; color: #94a3b8; margin-right: 6px;">Qty:</span>
                                    <select name="quantity" style="width: 100%; background: transparent; border: none; color: #fff; font-size: 13px; font-weight: 700; outline: none; cursor: pointer;">
                                        <option value="1" style="background:#0f172a;">1 ($<?php echo number_format($item['cost']); ?>)</option>
                                        <option value="5" style="background:#0f172a;">5 ($<?php echo number_format($item['cost'] * 5); ?>)</option>
                                        <option value="10" selected style="background:#0f172a;">10 ($<?php echo number_format($item['cost'] * 10); ?>)</option>
                                        <option value="25" style="background:#0f172a;">25 ($<?php echo number_format($item['cost'] * 25); ?>)</option>
                                        <option value="50" style="background:#0f172a;">50 ($<?php echo number_format($item['cost'] * 50); ?>)</option>
                                    </select>
                                </div>
                                <button type="submit" class="button" style="padding: 8px 16px; font-size: 13px; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                    <i class="fa-solid fa-cart-plus"></i> Buy
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section 2: Evolution Stones -->
        <div style="margin-bottom: 30px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h3 style="color: #fff; font-size: 18px; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-wand-magic-sparkles" style="color: #a855f7;"></i> Evolution Stones
                </h3>
                <span style="font-size: 12px; color: var(--text-muted);">Used in the Evolution Center to metamorphose Pokémon</span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <?php foreach ($catalog as $key => $item): 
                    if ($item['category'] !== 'Evolution Stones') continue;
                    $owned_count = $bag_map[$key] ?? 0;
                ?>
                    <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 18px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 16px rgba(0,0,0,0.3);">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: <?php echo $item['color']; ?>15; border: 1px solid <?php echo $item['color']; ?>44; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa-solid fa-gem" style="color: <?php echo $item['color']; ?>; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <h4 style="color: #fff; margin: 0 0 2px; font-size: 15px;"><?php echo e($item['name']); ?></h4>
                                        <span style="font-size: 10px; font-weight: 700; color: <?php echo $item['color']; ?>;"><?php echo e($item['badge']); ?></span>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="color: #34d399; font-size: 15px; display: block;">$<?php echo number_format($item['cost']); ?> P$</strong>
                                    <span style="font-size: 11px; color: #94a3b8;">Owned: <strong style="color: #fff;"><?php echo number_format($owned_count); ?></strong></span>
                                </div>
                            </div>
                            <p style="color: var(--text-muted); font-size: 12px; line-height: 1.4; margin: 0 0 16px; min-height: 34px;">
                                <?php echo e($item['desc']); ?>
                            </p>
                        </div>

                        <!-- Purchase Form -->
                        <form method="POST" action="itemshop.php" style="margin: 0;">
                            <input type="hidden" name="action" value="buy_item">
                            <input type="hidden" name="item_key" value="<?php echo e($key); ?>">
                            
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <div style="flex: 1; display: flex; align-items: center; background: rgba(10, 15, 29, 0.8); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-sm); padding: 4px 8px;">
                                    <span style="font-size: 11px; color: #94a3b8; margin-right: 6px;">Qty:</span>
                                    <select name="quantity" style="width: 100%; background: transparent; border: none; color: #fff; font-size: 13px; font-weight: 700; outline: none; cursor: pointer;">
                                        <option value="1" selected style="background:#0f172a;">1 ($<?php echo number_format($item['cost']); ?>)</option>
                                        <option value="2" style="background:#0f172a;">2 ($<?php echo number_format($item['cost'] * 2); ?>)</option>
                                        <option value="5" style="background:#0f172a;">5 ($<?php echo number_format($item['cost'] * 5); ?>)</option>
                                        <option value="10" style="background:#0f172a;">10 ($<?php echo number_format($item['cost'] * 10); ?>)</option>
                                    </select>
                                </div>
                                <button type="submit" class="button" style="padding: 8px 16px; font-size: 13px; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                    <i class="fa-solid fa-cart-plus"></i> Buy
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section 3: Tactical Held Items -->
        <div style="margin-bottom: 20px;">
            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px;">
                <h3 style="color: #fff; font-size: 18px; margin: 0; display: flex; align-items: center; gap: 8px;">
                    <i class="fa-solid fa-shield-halved" style="color: #10b981;"></i> Battle & Hold Items
                </h3>
                <span style="font-size: 12px; color: var(--text-muted);">Equip onto Pokémon for passive battle bonuses</span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
                <?php foreach ($catalog as $key => $item): 
                    if ($item['category'] !== 'Held Items') continue;
                    $owned_count = $bag_map[$key] ?? 0;
                ?>
                    <div style="background: rgba(15, 23, 42, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 18px; display: flex; flex-direction: column; justify-content: space-between; box-shadow: 0 4px 16px rgba(0,0,0,0.3);">
                        <div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                                <div style="display: flex; align-items: center; gap: 12px;">
                                    <div style="width: 44px; height: 44px; border-radius: var(--radius-sm); background: <?php echo $item['color']; ?>15; border: 1px solid <?php echo $item['color']; ?>44; display: flex; align-items: center; justify-content: center;">
                                        <i class="fa-solid fa-star" style="color: <?php echo $item['color']; ?>; font-size: 20px;"></i>
                                    </div>
                                    <div>
                                        <h4 style="color: #fff; margin: 0 0 2px; font-size: 15px;"><?php echo e($item['name']); ?></h4>
                                        <span style="font-size: 10px; font-weight: 700; color: <?php echo $item['color']; ?>;"><?php echo e($item['badge']); ?></span>
                                    </div>
                                </div>
                                <div style="text-align: right;">
                                    <strong style="color: #34d399; font-size: 15px; display: block;">$<?php echo number_format($item['cost']); ?> P$</strong>
                                    <span style="font-size: 11px; color: #94a3b8;">Owned: <strong style="color: #fff;"><?php echo number_format($owned_count); ?></strong></span>
                                </div>
                            </div>
                            <p style="color: var(--text-muted); font-size: 12px; line-height: 1.4; margin: 0 0 16px; min-height: 34px;">
                                <?php echo e($item['desc']); ?>
                            </p>
                        </div>

                        <!-- Purchase Form -->
                        <form method="POST" action="itemshop.php" style="margin: 0;">
                            <input type="hidden" name="action" value="buy_item">
                            <input type="hidden" name="item_key" value="<?php echo e($key); ?>">
                            
                            <div style="display: flex; gap: 8px; align-items: center;">
                                <div style="flex: 1; display: flex; align-items: center; background: rgba(10, 15, 29, 0.8); border: 1px solid rgba(255,255,255,0.1); border-radius: var(--radius-sm); padding: 4px 8px;">
                                    <span style="font-size: 11px; color: #94a3b8; margin-right: 6px;">Qty:</span>
                                    <select name="quantity" style="width: 100%; background: transparent; border: none; color: #fff; font-size: 13px; font-weight: 700; outline: none; cursor: pointer;">
                                        <option value="1" selected style="background:#0f172a;">1 ($<?php echo number_format($item['cost']); ?>)</option>
                                        <option value="2" style="background:#0f172a;">2 ($<?php echo number_format($item['cost'] * 2); ?>)</option>
                                        <option value="5" style="background:#0f172a;">5 ($<?php echo number_format($item['cost'] * 5); ?>)</option>
                                    </select>
                                </div>
                                <button type="submit" class="button" style="padding: 8px 16px; font-size: 13px; font-weight: 800; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                                    <i class="fa-solid fa-cart-plus"></i> Buy
                                </button>
                            </div>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</li>

<?php include 'include/footer.php'; ?>