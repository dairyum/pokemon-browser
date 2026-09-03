<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/bbcode.php';

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['id'];
$get_info = db_fetch_one($conn, "SELECT * FROM users WHERE id = ?", [$id]);

if (!$get_info) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// Generate CSRF token if not set
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$hideout = (int)($get_info['hideout'] ?? 0);
$_SESSION['rules'] = $get_info['rules'] ?? 'Yes';
$_SESSION['user'] = $get_info['username'] ?? '';
$_SESSION['money'] = $get_info['money'] ?? 0;
$_SESSION['coins'] = $get_info['mg_coins'] ?? 0;
$_SESSION['experience'] = $get_info['experience'] ?? 0;
$style = (int)($get_info['style'] ?? 1);
$rank2 = (int)($get_info['rank'] ?? 1);

if ($rank2 == 6) {
    header("Location: banned.php");
    exit();
}

// Query party pokemon
$party_query = "SELECT p.*, t.name AS type_name, d.name AS poke_name 
                FROM pokemon p 
                LEFT JOIN types t ON p.type = t.id 
                LEFT JOIN pokedex d ON p.pokedex_id = d.id 
                WHERE p.owner_id = ? AND p.slot BETWEEN 1 AND 6 
                ORDER BY p.slot ASC";
$party_rows = db_fetch_all($conn, $party_query, [$id]);
$slots = array_fill(1, 6, "Empty");
foreach ($party_rows as $row) {
    $slot_idx = (int)$row['slot'];
    $row['type'] = $row['type_name'] ?? 'Normal';
    $row['name'] = $row['poke_name'] ?? $row['nickname'];
    $slots[$slot_idx] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pokémon Legion RPG - Online World</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800;900&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="layout/layout.css">
	<link rel="stylesheet" type="text/css" href="layout/modern.css">
	<meta name="description" content="Pokémon Legion RPG - Online Pokémon MMORPG" />
</head>
<body>
<div id="spa-progress-bar"></div>
<div class="wrapper">
	<!-- Top Notification & Quick Bar (HUD) -->
	<header class="game-topbar">
		<div class="topbar-left">
			<div class="brand-badge">
				<img class="brand-logo-img" src="layout/game_logo_badge.jpg" alt="Pokémon Legion Logo">
				<span class="brand-title">Pokémon Legion</span>
			</div>
			<span class="status-indicator" title="Server Online"></span>
			<span class="topbar-sep">|</span>
			<span class="welcome-text">Trainer: <strong><?php echo e($_SESSION['user']); ?></strong></span>
		</div>
		<div class="topbar-right">
			<div class="quick-stat money-stat" title="Pokémon Dollars (P$)">
				<span class="stat-icon"><i class='fa-solid fa-money-bill-1'></i></span>
				<span class="stat-val"><?php echo number_format((int)$_SESSION['money']); ?> P$</span>
			</div>
			<div class="quick-stat coins-stat" title="Minigame Coins (MG)">
				<span class="stat-icon"><i class='fa-solid fa-coins'></i></span>
				<span class="stat-val"><?php echo number_format((int)$_SESSION['coins']); ?> MG</span>
			</div>
			<div class="quick-stat time-stat" title="Server Time">
				<span class="stat-icon"><i class='fa-solid fa-clock'></i></span>
				<span class="stat-val"><?php echo date('H:i:s'); ?></span>
			</div>
		</div>
	</header>

	<!-- Cinematic Hero Banner -->
	<div class="banner-hero">
		<div class="banner-overlay">
			<div class="banner-title-wrap">
				<h1 class="banner-main-title">POKÉMON LEGION</h1>
				<p class="banner-subtitle">Adventure, Epic Battles & Legends in Real Time</p>
			</div>
			<div class="banner-quick-actions">
				<a href="maps.php" class="btn-hero btn-explore"><i class='fa-solid fa-map-location-dot'></i> Explore Maps</a>
				<a href="pokemoncenter.php" class="btn-hero btn-heal"><i class='fa-solid fa-heart'></i> Heal Team</a>
				<a href="gym.php" class="btn-hero btn-gym"><i class='fa-solid fa-landmark'></i> Gyms</a>
			</div>
		</div>
	</div>

	<!-- Interactive 6-Party Slot Bar -->
	<section class="party-section" id="global-party-hud">
		<div class="party-header-bar">
			<div class="party-title">
				<span class="party-icon"><i class='fa-solid fa-bolt'></i></span>
				<span>Your Pokémon Team</span>
			</div>
			<a href="box.php" class="party-manage-link">Manage Pokémon Box &rarr;</a>
		</div>

		<div class="party-grid">
			<?php for ($i = 1; $i <= 6; $i++): ?>
				<?php if ($slots[$i] !== "Empty"): 
					$slot = $slots[$i];
					$dexid = sprintf("%03d", (int)$slot["pokedex_id"]);
					$type = $slot["type"];
					$pokename = $slot["name"];
					$nickname = $slot["nickname"];
					$level = (int)$slot["level"];
					$hp = (int)$slot["hp"];
					$gender = $slot["gender"] ?? 'Unknown';
					$gender_symbol = ($gender === 'Male' ? "<i class='fa-solid fa-mars'></i> Male" : ($gender === 'Female' ? "<i class='fa-solid fa-venus'></i> Female" : "<i class='fa-solid fa-genderless'></i> Genderless"));
				?>
					<div class="party-slot active-slot">
						<div class="slot-badge-lvl">Lv. <?php echo $level; ?></div>
						<div class="slot-sprite-wrap">
							<img class="slot-sprite" src="images/icons/Normal/<?php echo $dexid; ?>.gif" alt="<?php echo e($pokename); ?>">
						</div>
						<div class="slot-info">
							<span class="slot-nickname"><?php echo e($nickname); ?></span>
							<div class="slot-hp-bar-bg" title="HP: <?php echo $hp; ?>">
								<div class="slot-hp-fill" style="width: 100%;"></div>
							</div>
							<span class="slot-type-badge type-<?php echo strtolower($type); ?>"><?php echo e($type); ?></span>
						</div>

						<!-- Rich Tooltip Details on Hover -->
						<div class="party-popover">
							<div class="popover-header">
								<img class="popover-img" src="images/Pokemon/<?php echo e($type); ?>/<?php echo e($pokename); ?>.png" alt="<?php echo e($pokename); ?>" onerror="this.src='images/Pokemon/Normal/<?php echo e($pokename); ?>.png';">
								<div class="popover-titles">
									<h4 class="popover-name"><?php echo e($nickname); ?></h4>
									<span class="popover-species"><?php echo e($pokename); ?></span>
									<span class="popover-gender"><?php echo $gender_symbol; ?></span>
								</div>
							</div>
							<div class="popover-stats-grid">
								<div class="stat-pill"><span>Level:</span> <strong><?php echo $level; ?></strong></div>
								<div class="stat-pill"><span>HP:</span> <strong><?php echo $hp; ?></strong></div>
								<div class="stat-pill"><span>Attack:</span> <strong><?php echo (int)$slot['attack']; ?></strong></div>
								<div class="stat-pill"><span>Defense:</span> <strong><?php echo (int)$slot['defense']; ?></strong></div>
								<div class="stat-pill"><span>Sp. Atk:</span> <strong><?php echo (int)$slot['spattack']; ?></strong></div>
								<div class="stat-pill"><span>Sp. Def:</span> <strong><?php echo (int)$slot['spdeffense']; ?></strong></div>
								<div class="stat-pill"><span>Speed:</span> <strong><?php echo (int)$slot['speed']; ?></strong></div>
								<div class="stat-pill"><span>EXP:</span> <strong><?php echo number_format((int)$slot['experience']); ?></strong></div>
							</div>
						</div>
					</div>
				<?php else: ?>
					<div class="party-slot empty-slot" onclick="location.href='box.php';" title="Click to add a Pokémon from your Box">
						<div class="empty-pokeball">
							<img src="images/pokeball.gif" alt="Empty Pokéball">
						</div>
						<span class="empty-label">+ Empty (Slot <?php echo $i; ?>)</span>
					</div>
				<?php endif; ?>
			<?php endfor; ?>
		</div>
	</section>

	<!-- Main 3-Column Cohesive Layout -->
	<div class="content-wrapper">
		<!-- Left Sidebar: Main Game Navigation -->
		<aside class="left-nav">
			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-gamepad'></i></span>
					<span><?php echo ($rank2 === 4 ? 'Admin CP' : ($rank2 >= 2 && $rank2 <= 5 ? 'Staff CP' : 'Player CP')); ?></span>
				</div>
				<ul class="nav-links">
					<?php if ($rank2 === 4): ?>
						<li><a href="admin_cp.php" style="color: #f87171; font-weight: 700;"><i class='fa-solid fa-screwdriver-wrench'></i> Admin CP</a></li>
					<?php elseif ($rank2 >= 2 && $rank2 <= 5): ?>
						<li><a href="staff_cp.php" style="color: #60a5fa; font-weight: 700;"><i class='fa-solid fa-shield-halved'></i> Staff CP</a></li>
					<?php endif; ?>
					<li><a href="members.php"><i class='fa-solid fa-house'></i> Home / Dashboard</a></li>
					<li><a href="profile.php?id=<?php echo $id; ?>"><i class='fa-solid fa-user'></i> My Profile</a></li>
					<li><a href="list_pm.php"><i class='fa-solid fa-envelope'></i> Messages / Inbox</a></li>
					<li><a href="box.php"><i class='fa-solid fa-box'></i> Pokémon Box</a></li>
					<li><a href="evolution.php"><i class='fa-solid fa-wand-magic-sparkles'></i> Evolution</a></li>
					<li><a href="changemoves.php"><i class='fa-solid fa-rotate'></i> Change Moves</a></li>
					<li><a href="pokemoncenter.php"><i class='fa-solid fa-heart'></i> Pokémon Center</a></li>
					<li><a href="itemshop.php"><i class='fa-solid fa-store'></i> Poké Mart</a></li>
					<li><a href="daily_gift.php"><i class='fa-solid fa-gift'></i> Daily Gift</a></li>
					<li><a href="search.php"><i class='fa-solid fa-magnifying-glass'></i> Search Trainer</a></li>
				</ul>
			</div>

			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-shield-halved'></i></span>
					<span>Gyms & Battle</span>
				</div>
				<ul class="nav-links">
					<li><a href="gym.php?region=kanto"><i class='fa-solid fa-landmark'></i> Kanto</a></li>
					<li><a href="gym.php?region=johto"><i class='fa-solid fa-landmark'></i> Johto</a></li>
					<li><a href="gym.php?region=hoenn"><i class='fa-solid fa-landmark'></i> Hoenn</a></li>
					<li><a href="gym.php?region=sinnoh"><i class='fa-solid fa-landmark'></i> Sinnoh</a></li>
					<li><a href="gym.php?region=unova"><i class='fa-solid fa-landmark'></i> Unova</a></li>
					<li><a href="battle_trainer.php"><i class='fa-solid fa-bolt'></i> Player Battles</a></li>
					<?php if ($hideout === 1 || $rank2 === 4): ?>
						<li><a href="hideout.php" style="color: #f87171; font-weight: 600;"><i class='fa-solid fa-user-secret'></i> Rocket Hideout</a></li>
					<?php endif; ?>
				</ul>
			</div>

			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-trophy'></i></span>
					<span>Global Rankings</span>
				</div>
				<ul class="nav-links">
					<li><a href="poke_rank.php"><i class='fa-solid fa-star'></i> Top Pokémon</a></li>
					<li><a href="top_trainer.php?id=2"><i class='fa-solid fa-money-bill-1'></i> Richest (P$)</a></li>
					<li><a href="top_trainer.php?id=1"><i class='fa-solid fa-chart-line'></i> Top Trainer EXP</a></li>
					<li><a href="top_trainer.php?id=3"><i class='fa-solid fa-coins'></i> Top MG Coins</a></li>
				</ul>
			</div>

			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-dice'></i></span>
					<span>Arcade Zone</span>
				</div>
				<ul class="nav-links">
					<li><a href="slots.php"><i class='fa-solid fa-dice'></i> Slot Machine</a></li>
					<li><a href="scramble.php"><i class='fa-solid fa-puzzle-piece'></i> Scramble</a></li>
					<li><a href="minigames.php"><i class='fa-solid fa-bullseye'></i> More Minigames</a></li>
				</ul>
			</div>

			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-book-open'></i></span>
					<span>Info & Extras</span>
				</div>
				<ul class="nav-links">
					<li><a href="pokedex.php"><i class='fa-solid fa-book'></i> National Pokédex</a></li>
					<li><a href="rarity.php"><i class='fa-solid fa-gem'></i> Rarities</a></li>
					<li><a href="lottery.php"><i class='fa-solid fa-ticket'></i> Weekly Lottery</a></li>
					<li><a href="staff.php"><i class='fa-solid fa-users'></i> Staff Team</a></li>
					<li><a href="donation.php"><i class='fa-solid fa-heart'></i> Shop & Donation</a></li>
					<li><a href="logout.php" class="link-logout"><i class='fa-solid fa-door-open'></i> Logout</a></li>
				</ul>
			</div>
		</aside>

		<!-- Center Main Content Column -->
		<main class="content" id="main-content-region">
			<ul class="content-list">
