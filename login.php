<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "include/db.php";

if (isset($_SESSION["id"])) {
    header("Location: members.php");
    exit();
}

$error_msg = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'Login') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $ip = $_SERVER["REMOTE_ADDR"] ?? '127.0.0.1';

    if (empty($username) || empty($password)) {
        $error_msg = "Please fill in all required fields.";
    } else {
        // Check failed attempts for this IP in the last 15 minutes
        $failed_attempts = db_fetch_one($conn, "SELECT COUNT(*) as c FROM logins WHERE ip = ? AND success = 'No'", [$ip]);
        if (($failed_attempts['c'] ?? 0) >= 10) {
            $error_msg = "This IP has too many failed login attempts. Please contact support.";
        } else {
            $user = db_fetch_one($conn, "SELECT * FROM users WHERE username = ?", [$username]);
            if (!$user) {
                $error_msg = "User does not exist in our database. <a href='register.php'>Register here</a>.";
            } else {
                $is_valid = false;

                // 1. Try standard password_verify (Bcrypt)
                if (password_verify($password, $user['password'])) {
                    $is_valid = true;
                    // Rehash if algorithm cost changed
                    if (password_needs_rehash($user['password'], PASSWORD_BCRYPT)) {
                        $new_hash = password_hash($password, PASSWORD_BCRYPT);
                        db_query($conn, "UPDATE users SET password = ? WHERE id = ?", [$new_hash, (int)$user['id']]);
                    }
                } 
                // 2. Fallback to legacy sha1(md5()) and auto-upgrade to bcrypt
                elseif (sha1(md5($password)) === $user['password']) {
                    $is_valid = true;
                    $new_hash = password_hash($password, PASSWORD_BCRYPT);
                    db_query($conn, "UPDATE users SET password = ? WHERE id = ?", [$new_hash, (int)$user['id']]);
                }

                if ($is_valid) {
                    $_SESSION['id'] = (int)$user['id'];
                    $_SESSION['user'] = $user['username'];
                    db_query($conn, "INSERT INTO logins (account, ip, success) VALUES (?, ?, 'Yes')", [$username, $ip]);
                    header("Location: members.php");
                    exit();
                } else {
                    db_query($conn, "INSERT INTO logins (account, ip, success) VALUES (?, ?, 'No')", [$username, $ip]);
                    $error_msg = "Incorrect password. Please try again.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Pokémon Legion RPG - Login</title>
	<link rel="icon" href="favicon.ico" type="image/x-icon">
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="layout/layout.css">
	<link rel="stylesheet" type="text/css" href="layout/modern.css">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
	<meta name="description" content="Pokémon Legion - Online Pokémon RPG" />
</head>
<body>
	<div class="wrapper">
		<div class="banner"></div>
		<div class="content-wrapper">
			<div class="left-nav">
				<div class="nav-card">
					<div class="nav-card-header">
						<span><i class='fa-solid fa-gamepad'></i> Navigation</span>
					</div>
					<ul class="nav-links">
						<li><a href="index.php"><i class='fa-solid fa-house'></i> Home</a></li>
						<li><a href="login.php"><i class='fa-solid fa-key'></i> Login</a></li>
						<li><a href="register.php"><i class='fa-solid fa-pen-to-square'></i> Register</a></li>
						<li><a href="about.php"><i class='fa-solid fa-circle-info'></i> About Us</a></li>
					</ul>
				</div>
			</div>
			<div class="content">
				<ul class="content-list">
					<li class="header">
						<div class="content-header-title">
							<span class="ch-icon"><i class='fa-solid fa-key'></i></span>
							<span>Trainer Login</span>
						</div>
						<span class="ch-badge">Access</span>
					</li>
					<li class="main">
						<?php if (!empty($error_msg)): ?>
							<div class="error" style="margin-bottom: 15px; color: #f87171; background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.4); padding: 12px; border-radius: 8px;"><?php echo $error_msg; ?></div>
						<?php endif; ?>

						<p style="text-align: center; color: var(--text-muted); font-size: 15px;">Log in to continue your Pokémon adventure!</p>
						
						<form action="login.php" method="POST" style="max-width: 380px; margin: 20px auto; text-align: left; background: rgba(14, 20, 34, 0.6); border: 1px solid var(--border-subtle); padding: 24px; border-radius: var(--radius-md);">
							<input type="hidden" name="action" value="Login">
							<div style="margin-bottom: 14px;">
								<label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Username:</label>
								<input type="text" name="username" value="<?php echo e($_POST['username'] ?? ''); ?>" style="width: 100%; box-sizing: border-box;" required autofocus>
							</div>
							<div style="margin-bottom: 18px;">
								<label style="display:block; margin-bottom: 6px; font-weight: 600; font-size: 13px;">Password:</label>
								<input type="password" name="password" style="width: 100%; box-sizing: border-box;" required>
							</div>
							<button type="submit" class="button" style="width: 100%; padding: 10px; cursor: pointer;"><i class='fa-solid fa-rocket'></i> Enter Game</button>
						</form>

						<div style="border: 1px solid rgba(255,255,255,0.1); max-width: 500px; margin: 20px auto; padding: 15px; border-radius: 8px; background: rgba(14,20,34,0.4); text-align: left; display: flex; align-items: center; gap: 14px;">
							<img src='images/mugshots/Koga.png' style='width: 56px; height: 56px; border-radius: 8px;' alt='Security'/>
							<div style="font-size: 12px; color: var(--text-muted); line-height: 1.5;">
								<strong style="color: #ef4444; display: block; margin-bottom: 2px;">Security Notice:</strong>
								Never share your password with anyone. Pokémon Legion staff will never ask for your password.
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="right-nav">
				<div class="nav-card">
					<div class="nav-card-header">
						<span><i class='fa-solid fa-book-open'></i> Quick Links</span>
					</div>
					<ul class="nav-links">
						<li><a href="index.php"><i class='fa-solid fa-house'></i> Home</a></li>
						<li><a href="login.php"><i class='fa-solid fa-key'></i> Login</a></li>
						<li><a href="register.php"><i class='fa-solid fa-pen-to-square'></i> Register</a></li>
						<li><a href="about.php"><i class='fa-solid fa-circle-info'></i> About Us</a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
</body>
</html>