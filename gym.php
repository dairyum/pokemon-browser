<?php
	include 'include/top_header.php';

	if (isset($_SESSION['catch']) && (int)$_SESSION['catch'] >= 2) {
		echo "Do not refresh!";
		die();
	}

	$mapid = isset($_GET['id']) ? (int)$_GET['id'] : 1;
	if ($mapid == 9) {
		$mapid = 1;
	}

	$region = isset($_GET['region']) ? strtolower(trim($_GET['region'])) : "kanto";
	$region_map = [
		'kanto' => 1,
		'johto' => 2,
		'hoenn' => 3,
		'sinnoh' => 4,
		'unova' => 5
	];
	$r = $region_map[$region] ?? 1;
?>
<li class="header">
	<div class="content-header-title">
		<span class="ch-icon"><i class='fa-solid fa-landmark'></i></span>
		<span>Pokémon Gyms</span>
	</div>
	<span class="ch-badge">Gym Badge Challenge</span>
</li>

<li class="main">
	<!-- Region Selector Tabs -->
	<div style="display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap;">
		<a href="gym.php?region=kanto" class="button" style="<?php echo $region === 'kanto' ? 'background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;' : 'opacity: 0.75;'; ?>"><i class='fa-solid fa-landmark'></i> Kanto</a>
		<a href="gym.php?region=johto" class="button" style="<?php echo $region === 'johto' ? 'background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;' : 'opacity: 0.75;'; ?>"><i class='fa-solid fa-landmark'></i> Johto</a>
		<a href="gym.php?region=hoenn" class="button" style="<?php echo $region === 'hoenn' ? 'background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;' : 'opacity: 0.75;'; ?>"><i class='fa-solid fa-landmark'></i> Hoenn</a>
		<a href="gym.php?region=sinnoh" class="button" style="<?php echo $region === 'sinnoh' ? 'background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;' : 'opacity: 0.75;'; ?>"><i class='fa-solid fa-landmark'></i> Sinnoh</a>
		<a href="gym.php?region=unova" class="button" style="<?php echo $region === 'unova' ? 'background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;' : 'opacity: 0.75;'; ?>"><i class='fa-solid fa-landmark'></i> Unova</a>
	</div>

	<div style="background: rgba(14, 20, 34, 0.5); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 18px;">
		<h3 style="margin-bottom: 16px; font-size: 16px; color: #fff; text-transform: uppercase;">
			Gym Leaders - <?php echo ucfirst($region); ?> Region
		</h3>
		<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 16px;">
		<?php
			$gyms = db_fetch_all($conn, "SELECT * FROM gym WHERE region_id = ?", [$r]);
			if (empty($gyms)) {
				echo '<p style="color: var(--text-muted); grid-column: 1/-1; text-align: center; padding: 20px;">No gym leaders available in this region at the moment.</p>';
			} else {
				foreach ($gyms as $region_gym) {
					$leader_name = e($region_gym['name']);
					$owner_id = (int)$region_gym['owner_id'];
		?>
					<div style="background: rgba(20, 29, 48, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 14px 10px; display: flex; flex-direction: column; align-items: center; text-align: center; transition: transform 0.2s ease;">
						<div style="width: 70px; height: 70px; display: flex; align-items: center; justify-content: center; margin-bottom: 8px;">
							<img src="images/mugshots/<?php echo $leader_name; ?>.png" alt="<?php echo $leader_name; ?>" onerror="this.src='images/avatars/0.png';" style="max-width: 100%; max-height: 100%; border-radius: 8px;">
						</div>
						<h4 style="font-size: 13px; font-weight: 700; color: #fff; margin-bottom: 8px;"><?php echo $leader_name; ?></h4>
						<a href="battle.php?type=gym&id=<?php echo $owner_id; ?>&region=<?php echo e($region); ?>" class="button" style="width: 100%; font-size: 11px; padding: 6px 8px; min-height: 28px;">
							<i class='fa-solid fa-shield-halved'></i> Challenge
						</a>
					</div>
		<?php
				}
			}
		?>
		</div>
	</div>
</li>
<?php include 'include/footer.php'; ?>