<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION = array();
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pokémon Legion RPG - Logout</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="layout/layout.css">
	<link rel="stylesheet" type="text/css" href="layout/modern.css">
	<meta http-equiv="Refresh" content="3; url=index.php">
</head>
<body>
	<div class="wrapper">
		<div class="banner"></div>
		<div class="content-wrapper">
			<div class="left-nav">
				<div class="nav-card">
					<div class="nav-card-header">
						<span><i class="fa-solid fa-compass"></i> Navigation</span>
					</div>
					<ul class="nav-links">
						<li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
						<li><a href="login.php"><i class="fa-solid fa-key"></i> Login</a></li>
						<li><a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a></li>
						<li><a href="about.php"><i class="fa-solid fa-circle-info"></i> About Us</a></li>
					</ul>
				</div>
			</div>
			<div class="content">
				<ul class="content-list">
					<li class="header">
						<div class="content-header-title">
							<span class="ch-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></span>
							<span>Session Ended</span>
						</div>
						<span class="ch-badge">Logout</span>
					</li>
					<li class="main" style="text-align: center; padding: 35px 20px;">
						<img src="images/avatars/121.png" style="border-radius: 50%; border: 2px solid #3b82f6; padding: 2px; margin-bottom: 15px;" alt="Goodbye"><br>
						<h3 style="color: #fff; margin-bottom: 8px;">You have logged out successfully.</h3>
						<p style="color: var(--text-muted);">You will be redirected to <a href="index.php" style="color: #60a5fa; font-weight: bold;">Pokémon Legion</a> in 3 seconds...</p>
					</li>
				</ul>
			</div>
			<div class="right-nav">
				<div class="nav-card">
					<div class="nav-card-header">
						<span><i class="fa-solid fa-link"></i> Quick Links</span>
					</div>
					<ul class="nav-links">
						<li><a href="index.php"><i class="fa-solid fa-house"></i> Home</a></li>
						<li><a href="login.php"><i class="fa-solid fa-key"></i> Login</a></li>
						<li><a href="register.php"><i class="fa-solid fa-user-plus"></i> Register</a></li>
						<li><a href="about.php"><i class="fa-solid fa-circle-info"></i> About Us</a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</body>
</html>