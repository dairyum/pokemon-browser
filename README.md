# 🎮 Pokémon Legion RPG - Online Browser MMORPG

Welcome to **Pokémon Legion RPG**, a full-featured, multiplayer online browser-based Pokémon MMORPG. The project has been comprehensively refactored, modernized with a dark-fantasy / esports aesthetic, secured against vulnerabilities, and optimized to provide a nostalgic, fast, and responsive gaming experience with zero downloads or client installs.

---

## 📑 Table of Contents
1. [Overview](#-overview)
2. [Key Game Features](#-key-game-features)
3. [Architecture & Technology Stack](#-architecture--technology-stack)
4. [Modernization Changelog & Improvements](#-modernization-changelog--improvements)
5. [Server Prerequisites](#-server-prerequisites)
6. [Shared Hosting Installation Guide (cPanel / DirectAdmin / Plesk)](#-shared-hosting-installation-guide-cpanel--directadmin--plesk)
7. [Dedicated VPS Installation Guide (Ubuntu / Debian / Apache / Nginx)](#-dedicated-vps-installation-guide-ubuntu--debian--apache--nginx)
8. [Automated Cron Jobs Configuration](#-automated-cron-jobs-configuration)
9. [Staff Roles & Administrator Setup](#-staff-roles--administrator-setup)
10. [Legal Disclaimer & License](#-legal-disclaimer--license)

---

## 🌟 Overview

**Pokémon Legion RPG** enables hundreds of concurrent trainers worldwide to connect through any modern browser (desktop, tablet, or smartphone) to hunt wild Pokémon across diverse regions, train competitive 6-member teams, conquer gym leaders, trade in an active player-driven economy, participate in minigames, and challenge the reigning server Champion.

---

## 🕹️ Key Game Features

### 1. ⚔️ Real-Time Turn-Based Combat Engine
- Interactive combat simulator (`battle/battle.php` & `battle.php`).
- Animated attack moves with official Pokémon sprites, type effectiveness calculations (Super Effective, Not Very Effective, Immune), and dynamic floating damage indicators.
- Turn-by-turn visual combat feed (*Combat Log*).
- Battles against wild Pokémon, regional Gym Leaders, Team Rocket Grunts, and direct player-vs-player (PvP) arena duels.

### 2. 🗺️ Wilderness Exploration & Maps
- 8 thematic maps featuring type-specific encounters:
  - **Enchanted Forest**: Grass & Bug species.
  - **Active Volcano**: Fire & Rock species.
  - **Fortune Cave**: Ground & Dark species.
  - **Andvari City**: Normal & Steel species.
  - **Ghost Town**: Ghost & Psychic species.
  - **Autumn Dream**: Fairy & Dragon species.
  - **Steel Factory**: Steel & Poison species.
  - **Power Plant**: Electric & Legendary encounters.
- **1 in 100 Shiny Odds**: Generous wild encounter rates for sparkling *Shiny* Pokémon with custom visual badges.
- Random cash pickups ($ P$), item discoveries, and surprise Team Rocket encounters.
- **Safari Zone** (`safari.php` / `safarizone.php`): Step-limited exploration and Safari Ball catch mechanics.

### 3. 🏛️ Regional Gyms & Badge Progression
- 5 official regions integrated: **Kanto**, **Johto**, **Hoenn**, **Sinnoh**, and **Unova**.
- Authentic gym leader portrait mugshots, tailored prize money, experience rewards, and official regional badge collection tracking.

### 4. 💼 Player Economy & Trading Hub
- **Global Pokémon Market**: Community buy and sell marketplace (`buy.php`, `sell.php`).
- **Secure P2P Trading**: Direct trainer-to-trainer Pokémon exchange system (`trading.php`).
- **Direct Currency & Gift Transfers**: Transfer in-game money (`sendmoney.php`) and gift Pokémon (`sendpokemon.php`) with CSRF token verification.
- **Item Shop**: Buy consumable items including Pokéballs, Great Balls, Ultra Balls, Master Balls, and recovery potions.
- **Weekly Server Lottery**: Progressive jackpot lottery drawn periodically (`lottery.php`).
- **Promo Codes & Supporter Tiers**: Redeem promo codes for special event Pokémon (`promo.php`) and access donor perk tiers (`donation.php`).

### 5. 👥 Community, Management & Minigames
- **Interactive 6-Party HUD**: Fixed persistent top bar featuring active team slots, dynamic HP gauges, current levels, and detailed hover popovers.
- **Pokémon Storage PC (Box)**: Swap party members, sort stored creatures, and manage multiple boxes (`box.php`, `pokemoncenter.php`).
- **Breeding, Evolution & Move Relearner**: Evolve creatures upon reaching prerequisites and customize battle move sets (`evolution.php`, `changemoves.php`).
- **Live Chatroom & Private Messaging**: Global game chat (`rchat.php`) and private messaging system with inbox/outbox (`list_pm.php`, `new_pm.php`).
- **Arcade & Minigames**: Slot machines (`slots.php`), word scramble (`scramble.php`), dice roll (`dice.php`), and 50/50 bets (`5050.php`).
- **Leaderboards & Rankings**: Global rankings for highest total EXP, richest trainers (P$), top minigame coins (MG Coins), and highest level Pokémon.

### 6. 🛡️ Staff & Administration Suite
- Member moderation: Ban, unban, warnings, and sanction appeals system (`ban.php`, `banned_appeals.php`).
- Multi-tier role permissions: Administrator, Moderator, Contributor, VIP, and Trainer.
- In-game rewards distribution: Credit money and add Pokémon for tournament prizes or support tickets (`addmoney.php`, `addpokemon.php`).
- User management: Delete accounts and purge associated records safely (`deleteuser.php`).
- Announcements manager: Post official server updates with BBCode formatting (`addnews.php`).

---

## 🛠️ Architecture & Technology Stack

```text
pokemon-script/
├── battle/               # Turn-based combat engine and battle scripts
├── captcha/              # Securimage human verification library
├── cron-jobs/            # Automated server maintenance tasks (daily, weekly, safari)
├── images/               # Official Pokémon sprites (Normal, Shiny), avatars, badges
├── include/              # Core logic, database abstraction, global HUD, navigation
│   ├── db.php            # MySQLi connection with native prepared statements & security helpers
│   ├── top_header.php    # Global HUD status bar, 6-party deck bar, left navigation
│   ├── footer.php        # Right sidebar, trainer card, and global footer
│   └── bbcode.php        # Custom BBCode parser for news feeds and messages
├── layout/               # Modern stylesheet assets and visual identity
│   ├── modern.css        # Centralized dark-fantasy / esports glassmorphic CSS system
│   ├── layout.css        # Supplementary structural styles
│   ├── banner_legendary.jpg  # High-definition legendary Pokémon banner artwork
│   └── game_logo_badge.jpg   # Pokémon Legion crest emblem
├── index.php             # Modern public landing / homepage
├── register.php          # Trainer registration with live interactive preview
├── r.php                 # Card-based registration form component
├── login.php             # Trainer authentication with Bcrypt password verification
├── about.php             # Information guide, interactive FAQ, and terms
├── members.php           # Logged-in Command Center (main dashboard)
├── gym.php               # Regional gym leaders and badge challenges
├── maps.php              # Wilderness map exploration and wild encounters
├── pokemoncenter.php     # Pokémon Center, team healing, and box organizer
├── newchaat_rpg.sql      # Primary MySQL database schema and initial seed data
└── migration_v2.sql      # Database schema optimization and index migration
```

- **Backend Runtime**: PHP 8.2+ / PHP 8.3.
- **Database**: MySQL 5.7+ or MariaDB 10.4+ with `utf8mb4` character encoding.
- **Frontend Architecture**: Semantic HTML5 and Vanilla CSS3 (CSS Variables, Flexbox, Grid, Glassmorphism).
- **Typography**: Google Fonts (*Outfit* for headings, *Inter* for body readability).
- **Iconography**: [FontAwesome 6 Free](https://fontawesome.com/) (100% vector SVG icons).
- **Security Protocols**: Native prepared statements, Bcrypt cryptographic password hashing, anti-CSRF token verification, and HTML output escaping.

---

## 🚀 Modernization Changelog & Improvements

The codebase underwent a complete architectural, visual, and security overhaul:

### 1. 🎨 Centralized Modern Dark-Fantasy Design
- **Elimination of Fragmented Tables**: Replaced legacy HTML table-based frames and floating elements with a centralized 3-column responsive grid (`.left-nav`, `.content`, `.right-nav`) defined in [`layout/modern.css`](layout/modern.css).
- **Top HUD & Status Bar**: Persistent glassmorphic header bar featuring live server status (`ONLINE` with a pulsing green indicator), real-time active trainers count, circulating Pokémon metric, and engine version indicator (`V1.5`).
- **Cinematic Hero Banner**: High-resolution artwork (`banner_legendary.jpg`) with gradient typography and action buttons.
- **Live 6-Party Slot HUD**: Displays the trainer's 6 active Pokémon with real-time level tags (`Lv.`), animated sprites, dynamic HP status bars, and hover popover cards.

### 2. 🌐 Complete Public Pages Redesign
- **`index.php` (Home / Landing Page)**:
  - Welcome hero card with 4 core feature highlights (Dynamic Combat, Wild Exploration, Live Economy, Gym Challenges).
  - Monthly Promo card with centered Pokémon sprite, event badge, and quick join button.
  - Reigning Champion card showcasing avatar, total victories, and cumulative EXP.
  - Server news feed featuring author avatars, official userbars, colored rank tags, online/offline status dots, and BBCode support.
- **`register.php` & `r.php` (Registration)**:
  - Clean 2-column card layout replacing the legacy 90s unstyled form.
  - **Live Dynamic Previews**: Real-time visual updates for trainer avatar selection and starter Pokémon partner (choose from 15 starters across Kanto, Johto, Hoenn, Sinnoh, and Unova).
  - Integrated Securimage CAPTCHA with instant reload button.
  - Starter bonus summary card ($20,000 P$, 10,000 MG Coins, Lv. 5 starter, 10 Pokéballs).
- **`about.php` (Guide & FAQ)**:
  - Professor Oak overview card, 3 core gameplay pillars, and 5 interactive FAQ cards (mechanics, 1/100 shiny chance, password safety, bug reporting, and anti-bot fair play policies).
  - System specifications and data privacy disclosures.
- **`logout.php`**:
  - Polished logout screen with countdown and automatic 3-second redirect.

### 3. ✨ Complete Replacement of Emojis with FontAwesome 6
- Conducted a comprehensive recursive scan across all project files to **eliminate 100% of generic Unicode emojis**.
- Replaced all emojis with official **FontAwesome 6** vector icons (`<i class="fa-solid fa-..."></i>`), ensuring consistent rendering across Windows, macOS, Linux, iOS, and Android.

### 4. 🔤 Comprehensive English Translation
- Translated all user-facing and administrative pages, HUD badges, combat messages, navigation links, error alerts, and forms into clear, professional English.

### 5. 🔒 Security Hardening & Bug Fixes
- **SQL Injection Prevention**: Updated [`include/db.php`](include/db.php) to use native prepared statements in PHP 8.2+ (`mysqli_execute_query`) across all dynamic queries.
- **XSS Protection**: Implemented a global `e()` helper function to escape output with `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`.
- **Password Security**: New registrations and authentications utilize modern one-way cryptographic hashes via `password_hash()` and `password_verify()` (Bcrypt).
- **Bug Fixes**:
  - Resolved `Warning: Undefined array key "catch"` and `"id"` in `gym.php`.
  - Corrected syntax typo in `safari.php` (`UPDATED` -> `UPDATE`).
  - Implemented strict CSS constraints for logo images (`36x36px` with drop-shadow glow) to prevent layout shifts.
  - Verified zero syntax errors across the codebase with `php -l`.

---

## 💻 Server Prerequisites

Ensure your environment meets the following specifications:

- **Web Server**: Apache 2.4+ (with `mod_rewrite` enabled) or Nginx 1.18+.
- **PHP Version**: **PHP 8.2** or **PHP 8.3** (recommended).
- **Required PHP Extensions**:
  - `mysqli` (database driver)
  - `gd` (image processing & CAPTCHA generation)
  - `mbstring` (multibyte UTF-8 string operations)
  - `session` (session handling)
  - `openssl` (secure communications)
  - `curl` (remote requests)
- **Database**: MySQL 5.7+ or MariaDB 10.4+ with `utf8mb4_unicode_ci` collation.

---

## 🌐 Shared Hosting Installation Guide (cPanel / DirectAdmin / Plesk)

### Step 1: Upload Project Files
1. Log in to your hosting control panel (cPanel).
2. Open **File Manager** and navigate to your web root directory (typically `public_html` or your subdomain folder).
3. Upload all files and folders. If uploading a `.zip` archive, extract its contents directly into `public_html`.

### Step 2: Create the MySQL Database
1. In cPanel, navigate to **MySQL Databases**.
2. Create a new database (e.g., `user_pokemon`).
3. Create a new MySQL user with a secure password (e.g., `user_pokeadmin`).
4. Assign the user to the database and grant **ALL PRIVILEGES**.

### Step 3: Import Database Tables
1. Open **phpMyAdmin** from cPanel.
2. Select your newly created database (`user_pokemon`) from the left sidebar.
3. Click the **Import** tab.
4. Choose [`newchaat_rpg.sql`](newchaat_rpg.sql) from your local computer and click **Import** / **Go**.
5. Optionally import [`migration_v2.sql`](migration_v2.sql) to apply additional schema optimizations.

### Step 4: Configure Database Connection
1. In cPanel File Manager, edit [`include/db.php`](include/db.php).
2. Update line 4 with your database credentials:
   ```php
   $conn = mysqli_connect("localhost", "user_pokeadmin", "YOUR_SECURE_PASSWORD", "user_pokemon");
   ```
3. Update [`cron-jobs/db.php`](cron-jobs/db.php) with the same credentials to allow automated jobs to connect.

### Step 5: Verify PHP Version & Extensions
1. In cPanel, navigate to **Select PHP Version** or **MultiPHP Manager**.
2. Set the active PHP version to **PHP 8.2** or **PHP 8.3**.
3. Under extensions, ensure `mysqli`, `gd`, and `mbstring` are enabled.

---

## 🖥️ Dedicated VPS Installation Guide (Ubuntu / Debian / Apache / Nginx)

Step-by-step instructions for deploying to a clean **Ubuntu 22.04 / 24.04 LTS** VPS server:

### 1. Update the Operating System
```bash
sudo apt update && sudo apt upgrade -y
```

### 2. Install Web Server, MariaDB, and PHP 8.2
```bash
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php -y
sudo apt update

# For Apache:
sudo apt install -y apache2 libapache2-mod-php8.2 mariadb-server \
php8.2 php8.2-mysqli php8.2-gd php8.2-mbstring php8.2-curl php8.2-zip php8.2-xml

# Or for Nginx:
# sudo apt install -y nginx mariadb-server php8.2-fpm php8.2-mysqli php8.2-gd php8.2-mbstring php8.2-curl php8.2-zip
```

### 3. Configure MariaDB Database
Secure the MariaDB installation:
```bash
sudo mysql_secure_installation
```
Access the MariaDB console:
```bash
sudo mysql -u root -p
```
Create the database, user, and assign privileges:
```sql
CREATE DATABASE pokemon_legion CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'pokeadmin'@'localhost' IDENTIFIED BY 'YourStrongPassword123!';
GRANT ALL PRIVILEGES ON pokemon_legion.* TO 'pokeadmin'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

Import the database seed files via CLI:
```bash
mysql -u pokeadmin -p pokemon_legion < /var/www/pokemon/newchaat_rpg.sql
mysql -u pokeadmin -p pokemon_legion < /var/www/pokemon/migration_v2.sql
```

### 4. Deploy Game Files
```bash
sudo mkdir -p /var/www/pokemon
# Copy your game files to /var/www/pokemon/
sudo cp -r /path/to/source/* /var/www/pokemon/
```

### 5. Set File Permissions
```bash
sudo chown -R www-data:www-data /var/www/pokemon
sudo find /var/www/pokemon -type d -exec chmod 755 {} \;
sudo find /var/www/pokemon -type f -exec chmod 644 {} \;
```

### 6. Configure Apache VirtualHost
Create a new Apache site configuration:
```bash
sudo nano /etc/apache2/sites-available/pokemon.conf
```
Add the following configuration:
```apache
<VirtualHost *:80>
    ServerName your-pokemon-domain.com
    ServerAlias www.your-pokemon-domain.com
    ServerAdmin webmaster@your-pokemon-domain.com
    DocumentRoot /var/www/pokemon

    <Directory /var/www/pokemon>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/pokemon_error.log
    CustomLog ${APACHE_LOG_DIR}/pokemon_access.log combined
</VirtualHost>
```
Enable rewrite module, activate the virtual host, and restart Apache:
```bash
sudo a2enmod rewrite
sudo a2ensite pokemon.conf
sudo a2dissite 000-default.conf
sudo systemctl restart apache2
```

### 7. Install Free SSL Certificate (HTTPS)
Issue a free Let's Encrypt SSL certificate using Certbot:
```bash
sudo apt install -y certbot python3-certbot-apache
sudo certbot --apache -d your-pokemon-domain.com -d www.your-pokemon-domain.com
```

---

## ⏰ Automated Cron Jobs Configuration

Automated background scripts located in `cron-jobs/` must run periodically to process daily gifts, reset weekly gym records, and replenish Safari Zone creatures.

### In cPanel:
Navigate to **Cron Jobs** and configure the following scheduled commands:
- **Daily Job (Midnight - `0 0 * * *`)**:
  ```bash
  /usr/local/bin/php /home/your_user/public_html/cron-jobs/daily.php >/dev/null 2>&1
  ```
- **Weekly Job (Sundays at Midnight - `0 0 * * 0`)**:
  ```bash
  /usr/local/bin/php /home/your_user/public_html/cron-jobs/weekly.php >/dev/null 2>&1
  ```
- **Safari Zone Reset (Every 15 minutes - `*/15 * * * *`)**:
  ```bash
  /usr/local/bin/php /home/your_user/public_html/cron-jobs/safari.php >/dev/null 2>&1
  ```

### In Linux VPS (`crontab`):
Edit the web server user's crontab:
```bash
sudo crontab -u www-data -e
```
Append the following schedule:
```cron
# Run daily game maintenance at 00:00
0 0 * * * /usr/bin/php /var/www/pokemon/cron-jobs/daily.php >/dev/null 2>&1

# Run weekly league maintenance every Sunday at 00:00
0 0 * * 0 /usr/bin/php /var/www/pokemon/cron-jobs/weekly.php >/dev/null 2>&1

# Refresh Safari Zone Pokémon spawns every 15 minutes
*/15 * * * * /usr/bin/php /var/www/pokemon/cron-jobs/safari.php >/dev/null 2>&1
```

---

## 🛡️ Staff Roles & Administrator Setup

### User Role Hierarchy
Permissions are controlled via the `rank` column in the `users` database table:
- `rank = 4`: **Administrator** (Full CP access, modify users, economy, and game events).
- `rank = 3`: **Moderator** (Chat moderation, appeals, user warning and report logs).
- `rank = 2`: **Contributor / Support Staff**.
- `rank = 5`: **VIP** (Cosmetic perks and donation reward access).
- `rank = 1`: **Trainer** (Standard player account).

### Assigning an Administrator via SQL
After registering your personal account, promote yourself to Administrator by executing this query in phpMyAdmin or the MySQL CLI:
```sql
UPDATE users SET rank = 4 WHERE username = 'YourUsername';
```

### Recommended Production Hardening
1. Change default MySQL credentials in [`include/db.php`](include/db.php) and [`cron-jobs/db.php`](cron-jobs/db.php).
2. Ensure directory indexing is disabled via `.htaccess` (`Options -Indexes`).
3. Enforce HTTPS across all pages to protect session cookies.
4. Set `display_errors = Off` and `log_errors = On` in your `php.ini` production environment.

---

## ⚖️ Legal Disclaimer & License

- **MIT License**: All original source code, responsive stylesheets, and refactored software architecture are open-source and released under the [MIT License](LICENSE).
- **Non-Profit Fan Project Notice**: Pokémon and all respective names, character designs, audio assets, and graphical trademarks are intellectual property and copyright of **Nintendo**, **The Pokémon Company**, **Game Freak Inc.**, and **Creatures Inc.**
- This project is an unofficial, non-commercial, community-driven educational and entertainment recreation developed by fans.
