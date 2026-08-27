<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "include/db.php";

$is_logged_in = isset($_SESSION["id"]);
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
	<title>About Us & FAQ - Pokémon Legion RPG</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="layout/layout.css">
	<link rel="stylesheet" type="text/css" href="layout/modern.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<meta name="description" content="Learn all about Pokémon Legion RPG, game mechanics, frequently asked questions, privacy policies, and credits." />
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
			<span class="welcome-text" style="color: #34d399; font-weight: 700; font-size: 12px;">ONLINE</span>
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
			<div class="quick-stat" title="Game Version">
				<span class="stat-icon"><i class="fa-solid fa-code-branch"></i></span>
				<span class="stat-val" style="color: #60a5fa;">V1.5</span>
			</div>
			<?php if ($is_logged_in): ?>
				<a href="members.php" class="button" style="padding: 6px 14px; font-size: 12px; margin-left: 8px;">
					<i class="fa-solid fa-gamepad"></i> Dashboard
				</a>
			<?php else: ?>
				<a href="login.php" class="button" style="padding: 6px 14px; font-size: 12px; margin-left: 8px;">
					<i class="fa-solid fa-right-to-bracket"></i> Login
				</a>
				<a href="register.php" class="button" style="background: linear-gradient(135deg, #10b981, #059669) !important; padding: 6px 14px; font-size: 12px;">
					<i class="fa-solid fa-user-plus"></i> Join Free
				</a>
			<?php endif; ?>
		</div>
	</header>

	<!-- Cinematic Hero Banner -->
	<div class="banner-hero">
		<div class="banner-overlay">
			<div class="banner-title-wrap">
				<h1 class="banner-main-title">ABOUT POKÉMON LEGION</h1>
				<p class="banner-subtitle">Game features, trainer guide, frequently asked questions & policies</p>
			</div>
			<div class="banner-quick-actions">
				<a href="register.php" class="btn-hero btn-explore">
					<i class="fa-solid fa-rocket"></i> Register Free
				</a>
				<a href="rules.php" class="btn-hero btn-heal">
					<i class="fa-solid fa-book-bookmark"></i> Read Game Rules
				</a>
			</div>
		</div>
	</div>

	<!-- Main 3-Column Centralized Grid -->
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
					<li><a href="rules.php"><i class="fa-solid fa-gavel"></i> Game Rules</a></li>
					<li><a href="legal.php"><i class="fa-solid fa-scale-balanced"></i> Legal Notice</a></li>
				</ul>
			</div>

			<!-- Quick Server Highlights -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-server"></i> System Specs</span>
				</div>
				<ul class="nav-links" style="font-size: 12px;">
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-bolt"></i> <strong>Engine:</strong> Custom PHP 8.2</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-lock"></i> <strong>Security:</strong> Bcrypt & CSRF</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-palette"></i> <strong>Design:</strong> Dark Glassmorphic</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-mobile-screen"></i> <strong>Layout:</strong> Mobile Responsive</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-circle-check"></i> <strong>Access:</strong> 100% Free to Play</li>
				</ul>
			</div>
		</aside>

		<!-- Central Main Column -->
		<main class="content">
			<ul class="content-list">
				<li class="header">
					<div class="content-header-title">
						<span class="ch-icon"><i class="fa-solid fa-circle-info"></i></span>
						<span>About Us, Game Guide & FAQ</span>
					</div>
					<span class="ch-badge">Information Center</span>
				</li>

				<li class="main">
					<!-- Project Overview Card -->
					<div class="landing-hero-card" style="margin-bottom: 20px;">
						<div style="display: flex; gap: 20px; align-items: center; flex-wrap: wrap;">
							<div style="width: 80px; height: 80px; border-radius: 50%; border: 3px solid #3b82f6; overflow: hidden; background: #0f172a; flex-shrink: 0; display: flex; align-items: center; justify-content: center; box-shadow: 0 0 15px rgba(59,130,246,0.3);">
								<img src="images/avatars/363.png" alt="Professor" style="width: 100%; height: 100%; object-fit: cover;">
							</div>
							<div style="flex: 1; min-width: 240px;">
								<h3 style="font-size: 20px; color: #fff; font-weight: 700; margin-bottom: 6px;">The Pokémon Legion RPG Experience</h3>
								<p style="font-size: 14px; color: var(--text-muted); line-height: 1.5; margin: 0;">
									<strong>Pokémon Legion RPG</strong> is an online browser-based Pokémon MMORPG developed and maintained by passionate community fans. Our goal is to provide a nostalgic, fast-paced, and modern gaming experience where trainers from all around the globe can catch, raise, battle, and trade their favorite Pokémon without pay-to-win barriers.
								</p>
							</div>
						</div>

						<hr style="border: 0; border-top: 1px solid var(--border-subtle); margin: 20px 0;">

						<!-- Core Pillars -->
						<div class="features-grid" style="margin-bottom: 0;">
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-paw"></i></div>
								<h4 class="feature-title">600+ Catchable Pokémon</h4>
								<p class="feature-desc">From Gen 1 to Gen 5, explore maps to find common, rare, shiny, and mythical species.</p>
							</div>
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-bolt"></i></div>
								<h4 class="feature-title">Animated Battles</h4>
								<p class="feature-desc">Experience real-time combat calculations with floating damage numbers and animated sprite feedback.</p>
							</div>
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-trophy"></i></div>
								<h4 class="feature-title">League Gym System</h4>
								<p class="feature-desc">Conquer official regional gyms across Kanto, Johto, Hoenn, Sinnoh, and Unova for Medals.</p>
							</div>
						</div>
					</div>

					<!-- Frequently Asked Questions (FAQ) Section -->
					<div class="nav-card" style="margin-bottom: 20px; padding: 20px;">
						<h3 style="color: #60a5fa; font-size: 18px; font-weight: 700; margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
							<i class="fa-solid fa-circle-question"></i> Frequently Asked Questions (FAQ)
						</h3>

						<div style="display: flex; flex-direction: column; gap: 14px;">
							<div style="background: rgba(10, 15, 29, 0.6); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 16px;">
								<strong style="color: #fff; font-size: 15px; display: block; margin-bottom: 6px;">
									<i class="fa-solid fa-circle-question" style="color: #60a5fa;"></i> What is Pokémon Legion RPG?
								</strong>
								<p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">
									Pokémon Legion is a free-to-play browser Pokémon RPG. You start as a novice trainer with a Level 5 starter Pokémon of your choice, explore diverse wilderness maps to catch wild Pokémon, battle gym leaders, participate in player auctions, and compete for the top champion rank.
								</p>
							</div>

							<div style="background: rgba(10, 15, 29, 0.6); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 16px;">
								<strong style="color: #fff; font-size: 15px; display: block; margin-bottom: 6px;">
									<i class="fa-solid fa-wand-magic-sparkles" style="color: #fbbf24;"></i> How rare are Shiny Pokémon?
								</strong>
								<p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">
									Unlike standard games where shiny odds are 1 in 4096, in Pokémon Legion every wild encounter has a generous <strong>1 in 100 chance</strong> to spawn as a sparkling Shiny Pokémon with boosted aesthetic prestige!
								</p>
							</div>

							<div style="background: rgba(10, 15, 29, 0.6); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 16px;">
								<strong style="color: #fff; font-size: 15px; display: block; margin-bottom: 6px;">
									<i class="fa-solid fa-key" style="color: #34d399;"></i> What if I forget my password?
								</strong>
								<p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">
									Passwords are encrypted with one-way cryptographic Bcrypt hashing algorithms and cannot be retrieved in plaintext by anyone (including administrators). Please keep a safe record of your password. If you lose access, reach out to an administrator with proof of account ownership.
								</p>
							</div>

							<div style="background: rgba(10, 15, 29, 0.6); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 16px;">
								<strong style="color: #fff; font-size: 15px; display: block; margin-bottom: 6px;">
									<i class="fa-solid fa-bug" style="color: #f87171;"></i> I discovered a bug or glitch, what should I do?
								</strong>
								<p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">
									Please report any glitches or bugs immediately to a staff member. Exploiting bugs for personal gain is strictly against game rules and results in permanent account suspension. Responsible bug reporters may be rewarded with in-game perks!
								</p>
							</div>

							<div style="background: rgba(10, 15, 29, 0.6); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 16px;">
								<strong style="color: #fff; font-size: 15px; display: block; margin-bottom: 6px;">
									<i class="fa-solid fa-shield-halved" style="color: #a78bfa;"></i> Are bots, auto-clickers, or multi-accounting permitted?
								</strong>
								<p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin: 0;">
									<strong>No.</strong> Auto-clickers, macros, multi-accounting (more than 5 per household), and botting scripts are strictly prohibited. The game utilizes server-side activity monitors and CAPTCHA verifications to ensure fair play for all trainers.
								</p>
							</div>
						</div>
					</div>

					<!-- Privacy & Security Policy Card -->
					<div class="nav-card" style="margin-bottom: 20px; padding: 20px;">
						<h3 style="color: #34d399; font-size: 18px; font-weight: 700; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
							<i class="fa-solid fa-shield-halved"></i> Privacy & Data Security
						</h3>
						<p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 10px;">
							Pokémon Legion respects your privacy. We use standard browser sessions and security cookies to authenticate your account and ensure session integrity.
						</p>
						<ul style="color: var(--text-muted); font-size: 13px; line-height: 1.6; padding-left: 20px;">
							<li><strong>Passwords:</strong> Secured using enterprise-grade Bcrypt salt hashing algorithms.</li>
							<li><strong>Data Storage:</strong> IP addresses and registration timestamps are recorded solely for fraud prevention and bot filtering.</li>
							<li><strong>Third Parties:</strong> We do not sell, share, or monetize any user data with external advertisers.</li>
						</ul>
					</div>

					<!-- Community Credits Card -->
					<div class="nav-card" style="padding: 20px;">
						<h3 style="color: #f59e0b; font-size: 18px; font-weight: 700; margin-bottom: 12px; display: flex; align-items: center; gap: 8px;">
							<i class="fa-solid fa-award"></i> Credits & Acknowledgements
						</h3>
						<p style="color: var(--text-muted); font-size: 13px; line-height: 1.6; margin-bottom: 10px;">
							Special thanks to everyone who has supported the continuous evolution of Pokémon Legion:
						</p>
						<ul style="color: var(--text-muted); font-size: 13px; line-height: 1.6; padding-left: 20px;">
							<li><strong>Gregoyle & Predator:</strong> Original project creators and early developers.</li>
							<li><strong>Development & Modernization Team:</strong> Complete UI/UX overhaul, modern dark fantasy theme, responsive redesign, and security hardening.</li>
							<li><strong>Community Trainers:</strong> To every trainer who battles, explores, and makes Pokémon Legion an exciting place to play!</li>
						</ul>
					</div>
				</li>
			</ul>
		</main>

		<!-- Right Sidebar -->
		<aside class="right-nav">
			<!-- Join The Adventure CTA Card -->
			<div class="trainer-card-widget" style="border-color: rgba(59, 130, 246, 0.4); text-align: center;">
				<div style="font-size: 32px; margin-bottom: 8px; color: #38bdf8;"><i class="fa-solid fa-rocket"></i></div>
				<h3 style="color: #fff; font-size: 16px; font-weight: 700; margin-bottom: 6px;">Ready to Play?</h3>
				<p style="font-size: 12px; color: var(--text-muted); line-height: 1.5; margin-bottom: 14px;">
					Create your trainer profile in less than 30 seconds and receive a complimentary $20,000 P$ starter bonus!
				</p>
				<a href="register.php" class="button btn-cta-primary" style="width: 100%; font-size: 13px; padding: 10px;">
					<i class="fa-solid fa-user-plus"></i> Join Free Today
				</a>
				<a href="login.php" class="button btn-cta-secondary" style="width: 100%; font-size: 13px; padding: 10px; margin-top: 8px;">
					<i class="fa-solid fa-key"></i> Trainer Login
				</a>
			</div>

			<!-- Starter Perks -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-gift"></i> Starter Rewards</span>
				</div>
				<ul class="nav-links" style="font-size: 12px;">
					<li style="padding: 6px 12px; color: #fff;"><i class="fa-solid fa-money-bill-wave" style="color: #34d399;"></i> $20,000 P$ In-Game Cash</li>
					<li style="padding: 6px 12px; color: #fff;"><i class="fa-solid fa-coins" style="color: #fbbf24;"></i> 10,000 MG Game Coins</li>
					<li style="padding: 6px 12px; color: #fff;"><i class="fa-solid fa-paw" style="color: #60a5fa;"></i> Starter Pokémon of Choice</li>
					<li style="padding: 6px 12px; color: #fff;"><i class="fa-solid fa-circle-dot" style="color: #f87171;"></i> 10 Free Pokéballs</li>
				</ul>
			</div>

			<!-- Legal Disclaimer Card -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-scale-balanced"></i> Fair Use Notice</span>
				</div>
				<p style="font-size: 11px; color: var(--text-muted); line-height: 1.5; padding: 12px;">
					Pokémon and Pokémon character names are trademarks of Nintendo, Creatures Inc., and Game Freak Inc. Pokémon Legion is a non-profit fan-created project for entertainment purposes only.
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
