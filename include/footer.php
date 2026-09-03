			</ul>
		</main>

		<!-- Right Sidebar: Trainer Card & Exploration Shortcuts -->
		<aside class="right-nav">
			<!-- Trainer Card Widget -->
			<div class="trainer-card-widget" id="trainer-card-hud">
				<div class="trainer-avatar-frame">
					<img class="trainer-avatar-img" src="images/avatars/<?php echo e($get_info['avatar'] ?? '0'); ?>.png" alt="Avatar">
				</div>
				<div class="trainer-card-info">
					<h3 class="trainer-username"><?php echo e($_SESSION['user']); ?></h3>
					<span class="trainer-id-pill">Trainer #<?php echo $id; ?></span>
					<div class="trainer-userbar">
						<img src="images/Userbars/<?php echo (int)($get_info['rank'] ?? 1); ?>.png" alt="Rank">
					</div>
				</div>
				<div class="trainer-finances">
					<div class="finance-pill">
						<span class="f-label">Money (P$)</span>
						<span class="f-value"><?php echo number_format((int)$_SESSION['money']); ?></span>
					</div>
					<div class="finance-pill">
						<span class="f-label">MG Coins</span>
						<span class="f-value"><?php echo number_format((int)$_SESSION['coins']); ?></span>
					</div>
				</div>
				<div class="trainer-stats-row">
					<div class="stat-badge">
						<span class="sb-title">Level</span>
						<span class="sb-val"><?php echo (int)($get_info['level'] ?? 1); ?></span>
					</div>
					<div class="stat-badge">
						<span class="sb-title">Total EXP</span>
						<span class="sb-val"><?php echo number_format((int)$_SESSION['experience']); ?></span>
					</div>
				</div>
			</div>

			<!-- Quick Maps Exploration -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-map-location-dot'></i></span>
					<span>Explore Maps</span>
				</div>
				<ul class="nav-links map-links">
					<li><a href="maps.php?id=1"><i class='fa-solid fa-tree'></i> Enchanted Forest</a></li>
					<li><a href="maps.php?id=2"><i class='fa-solid fa-volcano'></i> Active Volcano</a></li>
					<li><a href="maps.php?id=3"><i class='fa-solid fa-gem'></i> Fortune Cave</a></li>
					<li><a href="maps.php?id=4"><i class='fa-solid fa-city'></i> Andvari City</a></li>
					<li><a href="maps.php?id=5"><i class='fa-solid fa-ghost'></i> Ghost Town</a></li>
					<li><a href="maps.php?id=6"><i class='fa-solid fa-leaf'></i> Autumn Dream</a></li>
					<li><a href="maps.php?id=7"><i class='fa-solid fa-industry'></i> Steel Factory</a></li>
					<li><a href="maps.php?id=8"><i class='fa-solid fa-bolt'></i> Power Plant</a></li>
				</ul>
			</div>

			<!-- Economy & Trade -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-briefcase'></i></span>
					<span>Market & Economy</span>
				</div>
				<ul class="nav-links">
					<li><a href="itemshop.php"><i class='fa-solid fa-store'></i> Poké Mart (Items & Balls)</a></li>
					<li><a href="buy.php"><i class='fa-solid fa-cart-shopping'></i> Buy Pokémon</a></li>
					<li><a href="sell.php"><i class='fa-solid fa-tag'></i> Sell Pokémon</a></li>
					<li><a href="trading.php"><i class='fa-solid fa-handshake'></i> Secure Trade</a></li>
					<li><a href="sendmoney.php"><i class='fa-solid fa-money-bill-wave'></i> Send Money</a></li>
					<li><a href="sendpokemon.php"><i class='fa-solid fa-paper-plane'></i> Send Pokémon</a></li>
					<li><a href="promo.php"><i class='fa-solid fa-gift'></i> Promo Code</a></li>
				</ul>
			</div>

			<?php if ((int)($get_info['hideout'] ?? 0) === 1): ?>
			<!-- Team Rocket Secret Menu -->
			<div class="nav-card rocket-card">
				<div class="nav-card-header rocket-header">
					<span class="nav-icon"><i class='fa-solid fa-rocket'></i></span>
					<span>Team Rocket Hideout</span>
				</div>
				<ul class="nav-links">
					<li><a href="machine.php"><i class='fa-solid fa-gear'></i> Golden Machine</a></li>
					<li><a href="swap.php"><i class='fa-solid fa-shuffle'></i> Mystery Swap</a></li>
				</ul>
			</div>
			<?php endif; ?>

			<!-- Community & Settings -->
			<div class="nav-card">
				<div class="nav-card-header">
					<span class="nav-icon"><i class='fa-solid fa-comments'></i></span>
					<span>Community & Settings</span>
				</div>
				<ul class="nav-links">
					<li><a href="list_pm.php"><i class='fa-solid fa-envelope'></i> Private Messages</a></li>
					<li><a href="rchat.php"><i class='fa-solid fa-comments'></i> Chat Room</a></li>
					<li><a href="online.php"><i class='fa-solid fa-circle' style='color:#22c55e'></i> Online Trainers</a></li>
					<li><a href="settings.php"><i class='fa-solid fa-gear'></i> Account Settings</a></li>
					<li><a href="donation.php"><i class='fa-solid fa-heart'></i> Donate to Game</a></li>
				</ul>
			</div>
		</aside>
	</div> <!-- end .content-wrapper -->

	<!-- Global Centralized Footer -->
	<footer class="game-footer">
		<div class="footer-stats-row">
			<div class="footer-stat-card">
				<span class="fstat-num"><?php
					$user_count = db_fetch_one($conn, "SELECT COUNT(*) as c FROM users");
					echo number_format((int)($user_count['c'] ?? 0));
				?></span>
				<span class="fstat-text">Registered Trainers</span>
			</div>
			<div class="footer-stat-card">
				<span class="fstat-num"><?php
					$poke_count = db_fetch_one($conn, "SELECT COUNT(*) as c FROM pokemon");
					echo number_format((int)($poke_count['c'] ?? 0));
				?></span>
				<span class="fstat-text">Circulating Pokémon</span>
			</div>
			<div class="footer-stat-card">
				<span class="fstat-num">V1.5</span>
				<span class="fstat-text">Game Version</span>
			</div>
		</div>

		<div class="footer-bottom-info">
			<p class="footer-copyright">&copy; <?php echo date('Y'); ?> <strong>Pokémon Legion RPG</strong>. Community-created project.</p>
			<p class="footer-disclaimer">This website is not affiliated with Nintendo, The Pokémon Company, Creatures Inc., or Game Freak. All rights reserved to their respective owners.</p>
			<div class="footer-links">
				<a href="rules.php">Game Rules</a> &bull; 
				<a href="rchat.php">Chat Rules</a> &bull; 
				<a href="legal.php">Legal Notice</a>
			</div>
		</div>
	</footer>
</div> <!-- end .wrapper -->
<script src="js/spa_router.js" defer></script>
</body>
</html>
