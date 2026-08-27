<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "include/db.php";
if (isset($_SESSION["id"])) {
    header("Location: members.php");
    exit();
}

$total_users = db_fetch_one($conn, "SELECT COUNT(*) as c FROM users");
$user_count = (int)($total_users['c'] ?? 0);
$total_pokes = db_fetch_one($conn, "SELECT COUNT(*) as c FROM pokemon");
$poke_count = (int)($total_pokes['c'] ?? 0);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register as a Trainer - Pokémon Legion RPG</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="layout/layout.css">
	<link rel="stylesheet" type="text/css" href="layout/modern.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<meta name="description" content="Register your free trainer account on Pokémon Legion RPG. Choose your starter Pokémon and begin your journey." />
</head>
<body>
<div class="wrapper">
	<!-- Top Bar HUD -->
	<header class="game-topbar">
		<div class="topbar-left">
			<a href="index.php" class="brand-badge" style="text-decoration: none;">
				<img class="brand-logo-img" src="layout/game_logo_badge.jpg" alt="Pokémon Legion Logo">
				<span class="brand-title">POKÉMON LEGION</span>
			</a>
			<span class="topbar-sep">|</span>
			<span class="status-indicator" title="Server Online"></span>
			<span class="welcome-text" style="color: #34d399; font-weight: 700; font-size: 12px;">REGISTRATION OPEN</span>
		</div>
		<div class="topbar-right">
			<div class="quick-stat" title="Total Registered Trainers">
				<span class="stat-icon"><i class="fa-solid fa-users"></i></span>
				<span class="stat-val"><?php echo number_format($user_count); ?> Trainers</span>
			</div>
			<div class="quick-stat" title="Circulating Pokémon">
				<span class="stat-icon"><i class="fa-solid fa-paw"></i></span>
				<span class="stat-val"><?php echo number_format($poke_count); ?> Pokémon</span>
			</div>
			<a href="login.php" class="button" style="padding: 6px 14px; font-size: 12px; margin-left: 8px;">
				<i class="fa-solid fa-right-to-bracket"></i> Login
			</a>
		</div>
	</header>

	<!-- Cinematic Hero Banner -->
	<div class="banner-hero">
		<div class="banner-overlay">
			<div class="banner-title-wrap">
				<h1 class="banner-main-title">BEGIN YOUR ODYSSEY</h1>
				<p class="banner-subtitle">Register your identity, select your starter Pokémon, and join the arena!</p>
			</div>
			<div class="banner-quick-actions">
				<a href="login.php" class="btn-hero btn-heal">
					<i class="fa-solid fa-key"></i> Trainer Login
				</a>
			</div>
		</div>
	</div>

	<!-- Content Wrapper (3-Columns) -->
	<div class="content-wrapper">
		<!-- Left Sidebar -->
		<aside class="left-nav">
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-compass"></i> Navigation</span>
				</div>
				<ul class="nav-links">
					<li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
					<li><a href="login.php"><i class="fa-solid fa-key"></i> Login</a></li>
					<li><a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a></li>
					<li><a href="about.php"><i class="fa-solid fa-circle-info"></i> About Us</a></li>
					<li><a href="rules.php"><i class="fa-solid fa-book-bookmark"></i> Game Rules</a></li>
				</ul>
			</div>

			<!-- Starter Pokémon Guide -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-shield-cat"></i> Starter Elements</span>
				</div>
				<ul class="nav-links" style="font-size: 12px;">
					<li style="padding: 6px 12px; color: #4ade80;"><i class="fa-solid fa-leaf"></i> <strong>Grass:</strong> High Sp. Def, Bulbasaur, Chikorita, Treecko, Turtwig, Snivy</li>
					<li style="padding: 6px 12px; color: #f87171;"><i class="fa-solid fa-fire"></i> <strong>Fire:</strong> High Sp. Atk, Charmander, Cyndaquil, Torchic, Chimchar, Tepig</li>
					<li style="padding: 6px 12px; color: #60a5fa;"><i class="fa-solid fa-droplet"></i> <strong>Water:</strong> High Balanced, Squirtle, Totodile, Mudkip, Piplup, Oshawott</li>
				</ul>
			</div>
		</aside>

		<!-- Main Registration Section -->
		<main class="content">
			<ul class="content-list">
				<li class="header">
					<div class="content-header-title">
						<span class="ch-icon"><i class="fa-solid fa-user-plus"></i></span>
						<span>New Trainer Registration</span>
					</div>
					<span class="ch-badge">Free Sign Up</span>
				</li>

				<li class="main">
					<script type="text/javascript">
						function swapStarter() {
							var image = document.getElementById("starterSwap");
							var dropd = document.getElementById("starter");
							if (image && dropd) {
								image.src = 'images/Pokemon/Normal/' + dropd.value + '.png';
							}
						}
						function swapAvatar() {
							var image = document.getElementById("avatarSwap");
							var dropd = document.getElementById("avatar");
							if (image && dropd) {
								image.src = 'images/avatars/' + dropd.value + '.png';
							}
						}
					</script>

					<?php
						if (isset($_POST['action'])) {
							$clean_username = trim(preg_replace("/[^A-Za-z0-9_ ]/", '', $_POST['username'] ?? ''));
							$pass = $_POST['pass'] ?? '';
							$cpass = $_POST['cpass'] ?? '';
							$email = trim($_POST['email'] ?? '');
							$avatar = trim($_POST['avatar'] ?? '1');
							$gender_input = trim($_POST['gender'] ?? 'Male');
							$starter_input = trim($_POST['starter'] ?? 'Bulbasaur');
							$ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

							$valid_starters = array("Bulbasaur", "Charmander", "Squirtle", "Chikorita", "Cyndaquil", "Totodile", "Treecko", "Torchic", "Mudkip", "Turtwig", "Chimchar", "Piplup", "Snivy", "Tepig", "Oshawott");

							if (empty($clean_username) || empty($pass) || empty($cpass) || empty($email)) {
								echo '<div class="error" style="margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);">Please fill in all required fields.</div>';
								include 'r.php';
							} elseif (isset($_SESSION['captcha_code']) && (!isset($_POST['code']) || $_POST['code'] !== $_SESSION['captcha_code'])) {
								echo "<div class='error' style='margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);'>The verification code (CAPTCHA) does not match.</div>";
								include 'r.php';
							} else {
								$existing_user = db_fetch_one($conn, "SELECT id FROM users WHERE username = ?", [$clean_username]);
								$ip_count = db_fetch_one($conn, "SELECT COUNT(*) as c FROM users WHERE IP = ?", [$ip]);

								if ($existing_user) {
									echo '<div class="error" style="margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);">Sorry, that username is already taken.</div>';
									include 'r.php';
								} elseif (($ip_count['c'] ?? 0) >= 5) {
									echo "<div class='error' style='margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);'>Sorry, there are already 5 accounts registered under this IP address.</div>";
								} elseif ($pass !== $cpass) {
									echo '<div class="error" style="margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);">Passwords do not match.</div>';
									include 'r.php';
								} elseif (strlen($pass) < 6) {
									echo '<div class="error" style="margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);">Password must be at least 6 characters long.</div>';
									include 'r.php';
								} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
									echo '<div class="error" style="margin-bottom: 20px; color: #f87171; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.4); padding: 14px; border-radius: var(--radius-md);">Email address is not valid.</div>';
									include 'r.php';
								} else {
									$password_hash = password_hash($pass, PASSWORD_BCRYPT);
									
									db_query($conn, "INSERT INTO users (username, password, gender, email, money, rank, mg_coins, avatar, ip) VALUES (?, ?, ?, ?, '20000', '1', '10000', ?, ?)", [
										$clean_username,
										$password_hash,
										$gender_input,
										$email,
										$avatar,
										$ip
									]);

									$now = db_fetch_one($conn, "SELECT * FROM users WHERE username = ?", [$clean_username]);
									$owner_id = (int)$now['id'];
									$Type = 1;
									$level = 5;
									$exp = 125;
									$pokename = $starter_input;
									$dex = db_fetch_one($conn, "SELECT * FROM pokedex WHERE name = ?", [$pokename]);
									$pokedex = (int)($dex['id'] ?? 1);

									include 'include/gender.php';
									include 'include/stats.php';

									db_query($conn, "INSERT INTO pokemon (pokedex_id, original_owner, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, '1', ?, ?, ?, ?, ?, ?)", [
										$pokedex,
										$owner_id,
										$owner_id,
										$pokename,
										$Type,
										$exp,
										$level,
										$gender,
										$attack,
										$defence,
										$hp,
										$SpAttack,
										$SpDefence,
										$speed
									]);

									echo "<div class='card success-card' style='padding: 32px 24px; text-align: center; background: rgba(14,20,34,0.7); border: 1px solid #10b981; border-radius: var(--radius-lg); max-width: 520px; margin: 20px auto; box-shadow: 0 10px 30px rgba(16, 185, 129, 0.2);'>";
									echo "<div style='font-size: 42px; margin-bottom: 10px; color: #34d399;'><i class='fa-solid fa-circle-check'></i></div>";
									echo "<h3 style='color: #34d399; font-size: 22px; margin-bottom: 8px; font-weight: 800;'>You have registered successfully!</h3>";
									echo "<p style='font-size: 15px; color: #fff;'>Trainer #" . (int)$now['id'] . " &bull; <strong>" . e($now['username']) . "</strong></p>";
									echo '<img src="images/avatars/' . e($now['avatar']) . '.png" style="border-radius: 50%; border: 3px solid #3b82f6; padding: 3px; margin: 16px 0; width: 80px; height: 80px;"><br>';
									echo "<span class='trainer-id-pill'>Gender: " . e($now['gender']) . " &bull; Starting Cash: $20,000 P$</span><br><br>";
									echo "<strong style='color: #60a5fa; font-size: 14px;'>Your Chosen Starter Pokémon:</strong><br>";
									echo "<div style='margin: 14px 0;'><img src='images/Pokemon/Normal/" . e($pokename) . ".png' style='max-height: 100px; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.5));'></div>";
									echo "<strong style='font-size: 18px; color: #fff;'>" . e($pokename) . "</strong> <span style='color: #34d399;'>(Level: 5 &bull; Exp: 125)</span><br><br>";
									echo "<a href='login.php' class='button btn-cta-primary' style='display: inline-flex; padding: 12px 28px;'><i class='fa-solid fa-right-to-bracket'></i> Login to Your Account Now!</a>";
									echo "</div>";
								}
							}
						} else {
							include 'r.php';
						}
					?>
				</li>
			</ul>
		</main>

		<!-- Right Sidebar -->
		<aside class="right-nav">
			<!-- Starter Package Perks -->
			<div class="nav-card" style="border-color: rgba(59, 130, 246, 0.4);">
				<div class="nav-card-header" style="background: linear-gradient(135deg, #1e3a8a, #2563eb);">
					<span><i class="fa-solid fa-gift"></i> Starter Bonus Pack</span>
				</div>
				<ul class="nav-links" style="font-size: 12px;">
					<li style="padding: 8px 12px; color: #fff;"><i class="fa-solid fa-money-bill-wave" style="color: #34d399;"></i> <strong>$20,000 P$</strong> Starting Cash</li>
					<li style="padding: 8px 12px; color: #fff;"><i class="fa-solid fa-coins" style="color: #fbbf24;"></i> <strong>10,000 MG Coins</strong> Special Tokens</li>
					<li style="padding: 8px 12px; color: #fff;"><i class="fa-solid fa-paw" style="color: #60a5fa;"></i> <strong>Level 5 Starter Pokémon</strong></li>
					<li style="padding: 8px 12px; color: #fff;"><i class="fa-solid fa-map-location-dot" style="color: #a78bfa;"></i> <strong>Immediate Access</strong> to 8 Maps</li>
					<li style="padding: 8px 12px; color: #fff;"><i class="fa-solid fa-shield-halved" style="color: #f87171;"></i> <strong>Gym Badges</strong> Ready to Challenge</li>
				</ul>
			</div>

			<!-- Security Advice -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-shield-halved"></i> Fair Play Rules</span>
				</div>
				<p style="font-size: 12px; color: var(--text-muted); line-height: 1.5; padding: 12px;">
					Multi-accounting, macros, auto-clickers, and exploiting glitches are strictly prohibited and result in permanent IP bans. Keep the game fun and fair for everyone!
				</p>
			</div>
		</aside>
	</div> <!-- end .content-wrapper -->

	<!-- Global Centralized Footer -->
	<footer class="game-footer">
		<div class="footer-stats-row">
			<div class="footer-stat-card">
				<span class="fstat-num"><?php echo number_format($user_count); ?></span>
				<span class="fstat-text">Registered Trainers</span>
			</div>
			<div class="footer-stat-card">
				<span class="fstat-num"><?php echo number_format($poke_count); ?></span>
				<span class="fstat-text">Circulating Pokémon</span>
			</div>
			<div class="footer-stat-card">
				<span class="fstat-num">V1.5</span>
				<span class="fstat-text">Game Engine Version</span>
			</div>
		</div>

		<div class="footer-bottom-info">
			<p class="footer-copyright">&copy; <?php echo date('Y'); ?> <strong>Pokémon Legion RPG</strong>. Community-built Online RPG Project.</p>
			<div class="footer-links">
				<a href="rules.php">Game Rules</a> &bull; 
				<a href="about.php">About Us</a> &bull; 
				<a href="legal.php">Legal Notice</a>
			</div>
		</div>
	</footer>
</div>
</body>
</html>