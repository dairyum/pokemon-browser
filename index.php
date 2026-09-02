<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/db.php';
require_once 'include/bbcode.php';

if (isset($_SESSION["id"])) {
    header("Location: members.php");
    exit();
}

// Fetch active promo
$promo_row = db_fetch_one($conn, "SELECT * FROM promos ORDER BY promo_id DESC LIMIT 1");
$promo_name = $promo_row["name"] ?? 'Arceus';
$promo_type = $promo_row["type_name"] ?? 'Normal';
$promo_type_id = (int)($promo_row["type_id"] ?? 1);
$promo_type_info = db_fetch_one($conn, "SELECT name FROM types WHERE id = ?", [$promo_type_id]);
$promo_folder = $promo_type_info['name'] ?? 'Normal';

// Fetch current champion
$champ = db_fetch_one($conn, "SELECT * FROM users ORDER BY battle DESC LIMIT 1");

// Fetch counts for HUD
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
	<title>Pokémon Legion RPG - The Ultimate Online Pokémon MMO</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="layout/layout.css">
	<link rel="stylesheet" type="text/css" href="layout/modern.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<meta name="description" content="Join Pokémon Legion RPG! Catch rare Pokémon, challenge gym leaders, battle live champions, and trade with trainers worldwide." />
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
			<a href="login.php" class="button" style="padding: 6px 14px; font-size: 12px; margin-left: 6px;">
				<i class="fa-solid fa-right-to-bracket"></i> Login
			</a>
			<a href="register.php" class="button" style="background: linear-gradient(135deg, #10b981, #059669) !important; padding: 6px 14px; font-size: 12px;">
				<i class="fa-solid fa-user-plus"></i> Join Free
			</a>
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
				<a href="register.php" class="btn-hero btn-explore">
					<i class="fa-solid fa-rocket"></i> Create Account
				</a>
				<a href="login.php" class="btn-hero btn-heal">
					<i class="fa-solid fa-key"></i> Trainer Login
				</a>
			</div>
		</div>
	</div>

	<!-- Main 3-Column Centralized Grid -->
	<div class="content-wrapper">
		<!-- Left Sidebar -->
		<aside class="left-nav">
			<!-- Promo Showcase Widget -->
			<div class="nav-card promo-nav-card" style="text-align: center; border-color: rgba(245, 158, 11, 0.4);">
				<div class="nav-card-header" style="background: linear-gradient(135deg, #78350f, #b45309); color: #fff;">
					<span><i class="fa-solid fa-star"></i> Monthly Promo</span>
				</div>
				<div style="padding: 16px 12px;">
					<div class="sc-img-wrap" style="height: 90px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
						<img src="images/Pokemon/<?php echo e($promo_folder); ?>/<?php echo e($promo_name); ?>.png" alt="<?php echo e($promo_name); ?>" onerror="this.src='images/pokeball.gif';" style="max-height: 85px; filter: drop-shadow(0 4px 10px rgba(0,0,0,0.5));">
					</div>
					<h4 style="font-size: 14px; font-weight: 700; color: #fff; margin-bottom: 6px;">
						<?php echo ($promo_type !== 'Normal' ? e($promo_type) . ' ' : '') . e($promo_name); ?>
					</h4>
					<span class="type-pill type-electric" style="font-size: 10px; margin-bottom: 12px; display: inline-block;">Special Event</span>
					<br>
					<a href="register.php" class="button" style="width: 100%; font-size: 12px; padding: 7px 10px; margin-top: 6px;">
						<i class="fa-solid fa-gift"></i> Register to Claim
					</a>
				</div>
			</div>

			<!-- Public Navigation -->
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
					<li><a href="legal.php"><i class="fa-solid fa-shield-halved"></i> Legal Notice</a></li>
				</ul>
			</div>

			<!-- Game Features Summary -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-bolt"></i> Game Highlights</span>
				</div>
				<ul class="nav-links" style="font-size: 12px;">
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-wand-magic-sparkles"></i> 1/100 Shiny Encounter Chance</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-shield-halved"></i> Real-Time Turn Battles</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-landmark"></i> 5 Regions & Gym Badges</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-handshake"></i> Player-to-Player Market</li>
					<li style="padding: 6px 12px; color: var(--text-muted);"><i class="fa-solid fa-rocket"></i> Team Rocket Secret Hideout</li>
				</ul>
			</div>
		</aside>

		<!-- Central Main Column -->
		<main class="content">
			<ul class="content-list">
				<li class="header">
					<div class="content-header-title">
						<span class="ch-icon"><i class="fa-solid fa-trophy"></i></span>
						<span>Welcome to Pokémon Legion Online RPG</span>
					</div>
					<span class="ch-badge">MMORPG</span>
				</li>

				<li class="main">
					<!-- Hero Showcase Card -->
					<div class="landing-hero-card">
						<h2 class="landing-title">
							<span><i class="fa-solid fa-gamepad"></i> Step into the Next Generation Pokémon MMO</span>
						</h2>
						<p class="landing-subtitle">
							Pokémon Legion RPG is an immersive, free-to-play browser Pokémon MMORPG built for competitive trainers and collectors. Explore 8 diverse wilderness maps, catch over 600+ Pokémon including Shinies and Legendaries, battle authentic Gym Leaders, and climb the player leaderboard to become the world champion!
						</p>

						<!-- 4 Core Feature Cards -->
						<div class="features-grid">
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-shield-halved"></i></div>
								<h4 class="feature-title">Dynamic Combat</h4>
								<p class="feature-desc">Engage in fast, animated turn-based Pokémon battles with real-time damage calculations and typing advantages.</p>
							</div>
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-map-location-dot"></i></div>
								<h4 class="feature-title">Wild Exploration</h4>
								<p class="feature-desc">Search through active maps, discover hidden Team Rocket passages, collect Poké money, and find rare Pokémon.</p>
							</div>
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-briefcase"></i></div>
								<h4 class="feature-title">Live Economy</h4>
								<p class="feature-desc">Buy, sell, trade, and send Pokémon and money securely between trainers in an active global player economy.</p>
							</div>
							<div class="feature-box">
								<div class="feature-icon-badge"><i class="fa-solid fa-landmark"></i></div>
								<h4 class="feature-title">Gym Challenges</h4>
								<p class="feature-desc">Travel across Kanto, Johto, Hoenn, Sinnoh, and Unova to defeat Gym Leaders and earn authentic badges.</p>
							</div>
						</div>

						<!-- Direct Action Buttons -->
						<div class="landing-cta-row">
							<a href="register.php" class="button btn-cta-primary">
								<i class="fa-solid fa-rocket"></i> Start Your Journey — Free Register
							</a>
							<a href="login.php" class="button btn-cta-secondary">
								<i class="fa-solid fa-key"></i> Trainer Login
							</a>
						</div>
					</div>

					<!-- Server News & Announcements Section -->
					<section class="news-board">
						<div class="news-board-header">
							<span class="nb-icon"><i class="fa-solid fa-newspaper"></i></span>
							<h3>Server News & Updates</h3>
						</div>

						<?php
							$all_news = db_fetch_all($conn, "SELECT * FROM news ORDER BY newsid DESC LIMIT 3");
							if (empty($all_news)) {
								echo '<div class="empty-news-box">No announcements posted at this time. Stay tuned!</div>';
							} else {
								foreach ($all_news as $news) {
									$poster_id = (int)($news['poster_id'] ?? 0);
									$user = db_fetch_one($conn, "SELECT * FROM users WHERE id = ?", [$poster_id]);
									$avatar = $user['avatar'] ?? '0';
									$rank = (int)($user['rank'] ?? 1);
									$rank_title = match ($rank) {
										4 => "Administrator",
										3 => "Moderator",
										2 => "Contributor",
										5 => "VIP",
										default => "Trainer",
									};
									$colour = match ($rank) {
										4 => "red",
										3 => "blue",
										2 => "pink",
										5 => "gold",
										default => "trainer",
									};
									$af = time();
									$last_act = isset($user['last_active']) ? (int)$user['last_active'] : 0;
									$is_online = ($user && $last_act > 0 && ($af - $last_act) <= 600);
						?>
							<article class="news-item-card">
								<div class="news-card-author-sidebar">
									<div class="author-avatar-wrap">
										<img class="author-avatar" src="images/avatars/<?php echo e($avatar); ?>.png" alt="Author">
										<span class="author-status-dot <?php echo $is_online ? 'online' : 'offline'; ?>" title="<?php echo $is_online ? 'Online' : 'Offline'; ?>"></span>
									</div>
									<span class="author-name-link <?php echo $colour; ?>">
										<?php echo e($user['username'] ?? ($news['poster_name'] ?? 'Admin')); ?>
									</span>
									<span class="author-rank-badge rank-<?php echo $colour; ?>"><?php echo $rank_title; ?></span>
									<div class="author-userbar">
										<img src="images/Userbars/<?php echo $rank; ?>.png" alt="Rank">
									</div>
								</div>
								<div class="news-card-body">
									<div class="news-meta-header">
										<h3 class="news-title"><?php echo e($news['title'] ?? 'Update'); ?></h3>
										<span class="news-date"><i class="fa-solid fa-calendar-days"></i> <?php echo e($news['dtime'] ?? ''); ?></span>
									</div>
									<div class="news-content-text">
										<?php 
											$text = $news['text'] ?? ''; 
											echo bb($text);
										?>
									</div>
								</div>
							</article>
						<?php
								}
							}
						?>
					</section>
				</li>
			</ul>
		</main>

		<!-- Right Sidebar -->
		<aside class="right-nav">
			<!-- Current Champion Showcase Widget -->
			<div class="trainer-card-widget" style="border-color: rgba(234, 179, 8, 0.4);">
				<span class="sc-badge champ-badge" style="margin-bottom: 12px;"><i class="fa-solid fa-crown"></i> Reigning Champion</span>
				<?php if ($champ): ?>
					<div class="trainer-avatar-frame" style="background: linear-gradient(135deg, #f59e0b, #eab308);">
						<img class="trainer-avatar-img" src="images/avatars/<?php echo e($champ['avatar'] ?? '0'); ?>.png" alt="Champion Avatar">
					</div>
					<div class="trainer-card-info">
						<h3 class="trainer-username"><?php echo e($champ['username'] ?? 'Trainer'); ?></h3>
						<span class="trainer-id-pill">Champion #<?php echo (int)$champ['id']; ?></span>
					</div>
					<div class="trainer-finances" style="grid-template-columns: 1fr 1fr;">
						<div class="finance-pill">
							<span class="f-label"><i class="fa-solid fa-shield-halved"></i> Battles</span>
							<span class="f-value" style="color: #34d399;"><?php echo (int)($champ['battle'] ?? 0); ?></span>
						</div>
						<div class="finance-pill">
							<span class="f-label"><i class="fa-solid fa-star"></i> Total EXP</span>
							<span class="f-value" style="color: #fbbf24;"><?php echo number_format((int)($champ['experience'] ?? 0)); ?></span>
						</div>
					</div>
					<a href="register.php" class="button" style="width: 100%; font-size: 11px; padding: 6px 10px;">
						<i class="fa-solid fa-bolt"></i> Challenge Champion!
					</a>
				<?php else: ?>
					<p style="color: var(--text-muted); font-size: 13px;">No reigning champion currently. Sign up to claim the throne!</p>
				<?php endif; ?>
			</div>

			<!-- Explore Regions Preview -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-map-location-dot"></i> Wilderness Maps</span>
				</div>
				<ul class="nav-links map-links">
					<li><a href="register.php"><i class="fa-solid fa-tree"></i> Enchanted Forest (Grass / Bug)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-volcano"></i> Active Volcano (Fire / Rock)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-gem"></i> Fortune Cave (Ground / Dark)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-city"></i> Andvari City (Normal / Steel)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-ghost"></i> Ghost Town (Ghost / Psychic)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-leaf"></i> Autumn Dream (Fairy / Dragon)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-industry"></i> Steel Factory (Electric / Poison)</a></li>
					<li><a href="register.php"><i class="fa-solid fa-bolt"></i> Power Plant (Electric / Legendary)</a></li>
				</ul>
			</div>

			<!-- Community & Info -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span><i class="fa-solid fa-users"></i> Community Links</span>
				</div>
				<ul class="nav-links">
					<li><a href="about.php"><i class="fa-solid fa-circle-question"></i> FAQ & Game Guide</a></li>
					<li><a href="rules.php"><i class="fa-solid fa-gavel"></i> Rules & Fair Play</a></li>
					<li><a href="legal.php"><i class="fa-solid fa-file-contract"></i> Terms & Disclaimer</a></li>
					<li><a href="login.php"><i class="fa-solid fa-right-to-bracket"></i> Trainer Sign In</a></li>
				</ul>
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
			<p class="footer-disclaimer">Pokémon and all respective names are copyright of Nintendo, Creatures Inc., and Game Freak. This fan project is not affiliated with or endorsed by official copyright holders.</p>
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