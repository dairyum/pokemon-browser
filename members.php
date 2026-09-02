<?php 
	include 'include/top_header.php';
	$page = "Index";
	$date = time();
	if (isset($_SESSION['id'])) {
		$id = (int)$_SESSION['id'];
		db_query($conn, "UPDATE users SET last_active = ?, page = ? WHERE id = ?", [(string)$date, $page, $id]);
	} else {
		header("Location: login.php");
		exit();
	}
?>
<li class="header">
	<div class="content-header-title">
		<span class="ch-icon"><i class='fa-solid fa-gamepad'></i></span>
		<span>Pokémon Command Center</span>
	</div>
	<span class="ch-badge">Main Dashboard</span>
</li>

<li class="main">
	<!-- Featured Showcase Hub: 3 Cards Grid -->
	<section class="showcase-hub">
		<!-- Card 1: Active Promo -->
		<div class="showcase-card promo-card">
			<div class="sc-badge"><i class='fa-solid fa-star'></i> Active Event</div>
			<?php
				$promo_row = db_fetch_one($conn, "SELECT * FROM promos ORDER BY promo_id DESC LIMIT 1");
				if ($promo_row) {
					$promo_name = $promo_row["name"] ?? 'Pokémon';
					$promo_type = $promo_row["type_name"] ?? 'Normal';
					$promo_type_id = (int)($promo_row["type_id"] ?? 1);
					$p_type_info = db_fetch_one($conn, "SELECT * FROM types WHERE id = ?", [$promo_type_id]);
					$promo_folder = $p_type_info['name'] ?? 'Normal';
			?>
				<div class="sc-img-wrap">
					<img src="images/Pokemon/<?php echo e($promo_folder); ?>/<?php echo e($promo_name); ?>.png" alt="<?php echo e($promo_name); ?>" onerror="this.src='images/Pokemon/Normal/<?php echo e($promo_name); ?>.png';">
				</div>
				<h4 class="sc-name"><?php echo ($promo_type !== 'Normal' ? e($promo_type) . ' ' : '') . e($promo_name); ?></h4>
				<a href="promo.php" class="sc-btn btn-promo"><i class='fa-solid fa-gift'></i> Claim Promo</a>
			<?php } else { ?>
				<div class="sc-img-wrap"><img src="images/pokeball.gif" alt="Promo"></div>
				<h4 class="sc-name">Coming Soon</h4>
				<p class="sc-sub">No active promo</p>
			<?php } ?>
		</div>

		<!-- Card 2: Current Champion Arena -->
		<div class="showcase-card champion-card">
			<div class="sc-badge champ-badge"><i class='fa-solid fa-crown'></i> Current Champion</div>
			<?php
				$champ = db_fetch_one($conn, "SELECT * FROM users ORDER BY battle DESC LIMIT 1");
				if ($champ) {
			?>
				<div class="sc-img-wrap champ-avatar-wrap">
					<img src="images/avatars/<?php echo e($champ['avatar'] ?? '0'); ?>.png" alt="Champion Avatar">
				</div>
				<h4 class="sc-name"><?php echo e($champ['username'] ?? 'Trainer'); ?></h4>
				<div class="champ-meta">
					<span><i class='fa-solid fa-shield-halved'></i> Victories: <strong><?php echo (int)($champ['battle'] ?? 0); ?></strong></span>
					<span><i class='fa-solid fa-chart-line'></i> EXP: <strong><?php echo number_format((int)($champ['experience'] ?? 0)); ?></strong></span>
				</div>
				<a href="gym.php" class="sc-btn btn-champ"><i class='fa-solid fa-bolt'></i> Challenge Champion!</a>
			<?php } else { ?>
				<div class="sc-img-wrap"><img src="images/avatars/0.png" alt="Champion"></div>
				<h4 class="sc-name">Open Arena</h4>
				<p class="sc-sub">Be the first champion</p>
			<?php } ?>
		</div>

		<!-- Card 3: Featured Donation -->
		<div class="showcase-card donation-card">
			<div class="sc-badge donate-badge"><i class='fa-solid fa-gem'></i> Featured Donation</div>
			<?php
				$donate_row = db_fetch_one($conn, "SELECT * FROM donation ORDER BY donation_id DESC LIMIT 1");
				if ($donate_row) {
					$d_name = $donate_row["name"] ?? 'Lugia';
					$d_type = $donate_row["type_name"] ?? 'Golden';
					$d_type_id = (int)($donate_row["type_id"] ?? 1);
					$d_type_info = db_fetch_one($conn, "SELECT * FROM types WHERE id = ?", [$d_type_id]);
					$d_folder = $d_type_info['name'] ?? 'Normal';
			?>
				<div class="sc-img-wrap">
					<img src="images/Pokemon/<?php echo e($d_folder); ?>/<?php echo e($d_name); ?>.png" alt="<?php echo e($d_name); ?>" onerror="this.src='images/Pokemon/Normal/<?php echo e($d_name); ?>.png';">
				</div>
				<h4 class="sc-name"><?php echo e($d_type . ' ' . $d_name); ?></h4>
				<a href="donation.php" class="sc-btn btn-donate"><i class='fa-solid fa-heart'></i> Donate & Claim</a>
			<?php } else { ?>
				<div class="sc-img-wrap"><img src="images/pokeball.gif" alt="Donation"></div>
				<h4 class="sc-name">Donations</h4>
				<a href="donation.php" class="sc-btn btn-donate"><i class='fa-solid fa-heart'></i> Support Project</a>
			<?php } ?>
		</div>
	</section>

	<!-- Official News & Announcements Board -->
	<section class="news-board">
		<div class="news-board-header">
			<span class="nb-icon"><i class='fa-solid fa-newspaper'></i></span>
			<h3>Server News & Announcements</h3>
		</div>

		<?php
			$all_news = db_fetch_all($conn, "SELECT * FROM news ORDER BY newsid DESC LIMIT 5");
			if (empty($all_news)) {
				echo '<div class="empty-news-box">No news published at this moment.</div>';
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
						<img class="author-avatar" src="images/avatars/<?php echo e($avatar); ?>.png" alt="Author Avatar">
						<span class="author-status-dot <?php echo $is_online ? 'online' : 'offline'; ?>" title="<?php echo $is_online ? 'Online' : 'Offline'; ?>"></span>
					</div>
					<a href="profile.php?id=<?php echo $poster_id; ?>" class="author-name-link <?php echo $colour; ?>">
						<?php echo e($user['username'] ?? ($news['poster_name'] ?? 'Admin')); ?>
					</a>
					<span class="author-rank-badge rank-<?php echo $colour; ?>"><?php echo $rank_title; ?></span>
					<div class="author-userbar">
						<img src="images/Userbars/<?php echo $rank; ?>.png" alt="Userbar">
					</div>
				</div>
				<div class="news-card-body">
					<div class="news-meta-header">
						<h3 class="news-title"><?php echo e($news['title'] ?? 'Update'); ?></h3>
						<span class="news-date"><i class='fa-solid fa-calendar-days'></i> <?php echo e($news['dtime'] ?? ''); ?></span>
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
<?php include 'include/footer.php'; ?>
