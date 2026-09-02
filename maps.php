<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'include/db.php';

if (!isset($_SESSION['id'])) {
    if (isset($_POST['ajax_action'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Please log in to continue.']);
        exit();
    }
    header("Location: login.php");
    exit();
}

$id = (int)$_SESSION['id'];
$mapid = (int)($_GET['id'] ?? 1);
if ($mapid < 1 || $mapid > 8) {
    $mapid = 1;
}

$map = db_fetch_one($conn, "SELECT * FROM maps WHERE id = ?", [$mapid]);

// Helper to get pokeballs
function getUserPokeballs(mysqli $conn, int $userId): array {
    $balls = db_fetch_all($conn, "SELECT id, item_name, amount FROM bag WHERE owner_id = ? AND item_name IN ('pokeball', 'greatball', 'ultraball', 'masterball') AND amount > 0 ORDER BY amount DESC", [$userId]);
    $total = 0;
    foreach ($balls as $b) {
        $total += (int)$b['amount'];
    }
    return ['list' => $balls, 'total' => $total];
}

// -------------------------------------------------------------
// AJAX Endpoint: Process Map Exploration & Catching (Zero HTML output!)
// -------------------------------------------------------------
if (isset($_POST['ajax_action'])) {
    header('Content-Type: application/json; charset=utf-8');
    $action = $_POST['ajax_action'];

    if ($action === 'search') {
        // Increase happiness of player's active pokemon
        db_query($conn, "UPDATE pokemon SET hapiness = hapiness + 1 WHERE owner_id = ? AND slot BETWEEN 1 AND 6 ORDER BY slot ASC LIMIT 1", [$id]);
        unset($_SESSION['catch']);
        $_SESSION['map_cap'] = ($_SESSION['map_cap'] ?? 0) + 1;

        $user_data = db_fetch_one($conn, "SELECT hideout FROM users WHERE id = ?", [$id]);
        $team = mt_rand(1, 4);
        $cash = mt_rand(50, 150);
        $roll = mt_rand(1, 10);

        if (($user_data['hideout'] ?? 0) == 0 && $team === 1) {
            echo json_encode([
                'status' => 'hideout',
                'title' => 'Secret Entrance!',
                'message' => 'You discovered the secret Team Rocket Hideout!',
                'action_url' => 'hideout.php',
                'action_text' => 'Enter Hideout'
            ]);
            exit();
        }

        if ($roll <= 3) {
            // Found money
            db_query($conn, "UPDATE users SET money = money + ? WHERE id = ?", [$cash, $id]);
            $_SESSION['money'] = ($_SESSION['money'] ?? 0) + $cash;
            echo json_encode([
                'status' => 'money',
                'title' => 'Money Found!',
                'message' => "You found $" . number_format($cash) . " lying on the ground and picked it up!",
                'current_money' => $_SESSION['money']
            ]);
            exit();
        } elseif ($roll <= 6) {
            // Wild Pokemon appeared
            $poke_slot = mt_rand(1, 9);
            $pokename = $map['poke' . $poke_slot] ?? 'Pidgey';
            
            // 1 in 100 shiny chance
            $is_shiny = (mt_rand(1, 100) === 1);
            $type_code = $is_shiny ? 2 : 1;
            $type_name = $is_shiny ? 'Shiny' : 'Normal';

            $_SESSION['poke'] = $pokename;
            $_SESSION['type'] = $type_code;

            $balls_left = getUserPokeballs($conn, $id);

            echo json_encode([
                'status' => 'pokemon',
                'title' => 'A Wild Pokémon Appeared!',
                'poke_name' => $pokename,
                'is_shiny' => $is_shiny,
                'type_name' => $type_name,
                'image' => "images/Pokemon/" . $type_name . "/" . rawurlencode($pokename) . ".png",
                'message' => "A wild " . ($is_shiny ? "<i class='fa-solid fa-wand-magic-sparkles'></i> Shiny " : "") . $pokename . " has appeared!",
                'can_catch' => ($balls_left['total'] > 0),
                'total_balls' => $balls_left['total']
            ]);
            exit();
        } else {
            echo json_encode([
                'status' => 'empty',
                'title' => 'Area Cleared',
                'message' => "You searched through the area but didn't find any Pokémon this time. Keep exploring!"
            ]);
            exit();
        }
    }

    if ($action === 'catch') {
        if (empty($_SESSION['poke'])) {
            echo json_encode(['status' => 'error', 'message' => 'There is no wild Pokémon in front of you.']);
            exit();
        }

        $balls_left = getUserPokeballs($conn, $id);
        if ($balls_left['total'] <= 0) {
            echo json_encode(['status' => 'no_balls', 'message' => 'You have no Pokéballs in your bag! Purchase some in the shop to catch Pokémon.']);
            exit();
        }

        // Deduct 1 pokeball
        $first_ball = $balls_left['list'][0];
        if ((int)$first_ball['amount'] > 1) {
            db_query($conn, "UPDATE bag SET amount = amount - 1 WHERE id = ?", [(int)$first_ball['id']]);
        } else {
            db_query($conn, "DELETE FROM bag WHERE id = ?", [(int)$first_ball['id']]);
        }

        $poke = $_SESSION['poke'];
        $Type = (int)($_SESSION['type'] ?? 1);
        $t1 = ($Type === 2) ? 'Shiny' : 'Normal';

        $dex = db_fetch_one($conn, "SELECT id FROM pokedex WHERE name = ?", [$poke]);
        $pokedex = (int)($dex['id'] ?? 1);
        $level = mt_rand(3, 8);
        $exp = (int)pow($level, 3);

        include 'include/stats.php';
        include 'include/gender.php';

        db_query($conn, "INSERT INTO pokemon (
            pokedex_id, original_owner, owner_id, nickname, type, 
            experience, level, gender, slot, attack, defense, 
            hp, spattack, spdeffense, speed, move_slot_1, move_slot_2, move_slot_3, move_slot_4
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, '7', ?, ?, ?, ?, ?, ?, 1, 2, 3, 4)", [
            $pokedex,
            $id,
            $id,
            $poke,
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

        unset($_SESSION['poke']);
        unset($_SESSION['type']);

        $updated_balls = getUserPokeballs($conn, $id);

        echo json_encode([
            'status' => 'caught',
            'title' => 'Pokémon Caught!',
            'message' => "Successfully caught " . ($t1 === 'Shiny' ? "<i class='fa-solid fa-wand-magic-sparkles'></i> Shiny " : '') . "$poke (Level: $level, Gender: $gender)! It has been sent to your Box.",
            'image' => "images/Pokemon/" . $t1 . "/" . rawurlencode($poke) . ".png",
            'remaining_balls' => $updated_balls['total']
        ]);
        exit();
    }
}

// -------------------------------------------------------------
// Non-AJAX Full Page View: Include UI & Layout
// -------------------------------------------------------------
require_once 'include/top_header.php';

if (!$map) {
    echo "<li class='main'><div class='error'>That map does not exist.</div></li>";
    include 'include/footer.php';
    exit();
}

$map_name = $map['name'];
$ball_info = getUserPokeballs($conn, $id);

// Traditional POST fallback (if JS is disabled)
$feedback_html = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['catch'])) {
    if (!empty($_SESSION['poke'])) {
        $balls = getUserPokeballs($conn, $id);
        if ($balls['total'] <= 0) {
            $feedback_html = "<div class='error'>You have no Pokéballs in your bag to catch Pokémon!</div>";
        } else {
            $poke = $_SESSION['poke'];
            $Type = (int)($_SESSION['type'] ?? 1);
            $t1 = ($Type === 2) ? 'Shiny' : 'Normal';

            $first_ball = $balls['list'][0];
            if ((int)$first_ball['amount'] > 1) {
                db_query($conn, "UPDATE bag SET amount = amount - 1 WHERE id = ?", [(int)$first_ball['id']]);
            } else {
                db_query($conn, "DELETE FROM bag WHERE id = ?", [(int)$first_ball['id']]);
            }

            $dex = db_fetch_one($conn, "SELECT id FROM pokedex WHERE name = ?", [$poke]);
            $pokedex = (int)($dex['id'] ?? 1);
            $level = mt_rand(3, 8);
            $exp = (int)pow($level, 3);

            include 'include/stats.php';
            include 'include/gender.php';

            db_query($conn, "INSERT INTO pokemon (pokedex_id, original_owner, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES (?, ?, ?, ?, ?, ?, ?, ?, '7', ?, ?, ?, ?, ?, ?)", [
                $pokedex, $id, $id, $poke, $Type, $exp, $level, $gender, $attack, $defence, $hp, $SpAttack, $SpDefence, $speed
            ]);

            $feedback_html = "<div class='card success-card' style='padding: 15px;'>Caught $poke (Level: $level)! Saved to your Box.</div>";
            unset($_SESSION['poke']);
        }
    }
}
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class='fa-solid fa-map-location-dot'></i></span>
        <span><?php echo e($map_name); ?></span>
    </div>
    <span class="ch-badge">Map #<?php echo $mapid; ?></span>
</li>
<li class="main">
    <div style="max-width: 640px; margin: 10px auto; text-align: center;">
        <div style="display: flex; justify-content: space-between; align-items: center; background: rgba(14,20,34,0.6); border: 1px solid var(--border-subtle); padding: 12px 18px; border-radius: var(--radius-md); margin-bottom: 18px;">
            <div><strong>Map:</strong> <?php echo e($map_name); ?> (#<?php echo $mapid; ?>)</div>
            <div id="balls-display" style="display: flex; align-items: center; gap: 10px;">
                <span><i class='fa-solid fa-backpack'></i> <strong>Available Pokéballs:</strong> 
                <span id="balls-count" style="color: #3b82f6; font-weight: bold;"><?php echo $ball_info['total']; ?></span></span>
                <a href="itemshop.php" class="button" style="padding: 5px 12px; font-size: 11px; font-weight: 700; background: linear-gradient(135deg, #10b981, #059669); border-radius: 999px; text-decoration: none;">
                    <i class="fa-solid fa-cart-shopping"></i> Buy Pokéballs
                </a>
            </div>
        </div>

        <?php echo $feedback_html; ?>

        <!-- Map Screen / Encounter Area -->
        <div id="encounter-card" style="display: none; background: rgba(17, 24, 39, 0.9); border: 2px solid #3b82f6; border-radius: var(--radius-md); padding: 20px; margin-bottom: 18px; box-shadow: 0 10px 25px rgba(0,0,0,0.5);">
            <h3 id="encounter-title" style="margin-top: 0; color: #60a5fa;"></h3>
            <div id="encounter-sprite" style="min-height: 100px; display: flex; align-items: center; justify-content: center; margin: 15px 0;">
                <img id="encounter-img" src="" alt="Pokemon" style="max-height: 120px; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.6));">
            </div>
            <p id="encounter-message" style="font-size: 15px; margin-bottom: 15px;"></p>
            <div id="encounter-actions">
                <button id="btn-catch" class="button" style="background: #10b981; padding: 10px 25px; font-size: 15px; font-weight: bold; border-radius: 8px; cursor: pointer; margin-right: 10px;">
                    <i class='fa-solid fa-baseball'></i> Throw Pokéball!
                </button>
            </div>
        </div>

        <!-- Notification Message for Empty / Money / Hideout -->
        <div id="event-notice" style="display: none; padding: 15px; border-radius: var(--radius-md); margin-bottom: 18px; font-size: 14px;"></div>

        <!-- Interactive Map Button -->
        <div style="margin: 20px 0;">
            <p style="margin-bottom: 10px; color: var(--text-muted); font-size: 13px;">Click on the map to explore and search for wild Pokémon:</p>
            <div style="position: relative; display: inline-block; cursor: pointer;" id="map-explore-wrapper">
                <img id="map-image" src="images/maps/<?php echo $mapid; ?>.png" alt="<?php echo e($map_name); ?>" style="border-radius: var(--radius-md); box-shadow: 0 6px 20px rgba(0,0,0,0.4); border: 2px solid rgba(255,255,255,0.1); max-width: 100%; transition: transform 0.15s ease;">
                <div id="search-spinner" style="display: none; position: absolute; inset: 0; background: rgba(0,0,0,0.65); border-radius: var(--radius-md); align-items: center; justify-content: center; color: #fff; font-weight: bold; font-size: 16px;">
                    <i class='fa-solid fa-magnifying-glass'></i> Exploring...
                </div>
            </div>
        </div>

        <noscript>
            <form method="POST" action="maps.php?id=<?php echo $mapid; ?>">
                <input type="image" src="images/maps/<?php echo $mapid; ?>.png" name="search" alt="Search">
            </form>
        </noscript>
    </div>
</li>

<script>
(function() {
    function initMapExploration() {
        const mapBtn = document.getElementById("map-explore-wrapper");
        if (!mapBtn || mapBtn.dataset.bound === "true") return;
        mapBtn.dataset.bound = "true";

        const mapImg = document.getElementById("map-image");
        const spinner = document.getElementById("search-spinner");
        const encounterCard = document.getElementById("encounter-card");
        const encounterTitle = document.getElementById("encounter-title");
        const encounterImg = document.getElementById("encounter-img");
        const encounterMsg = document.getElementById("encounter-message");
        const btnCatch = document.getElementById("btn-catch");
        const eventNotice = document.getElementById("event-notice");
        const ballsCount = document.getElementById("balls-count");

        let isSearching = false;

        mapBtn.addEventListener("click", function() {
            if (isSearching) return;
            isSearching = true;
            spinner.style.display = "flex";
            mapImg.style.transform = "scale(0.98)";
            if (eventNotice) eventNotice.style.display = "none";

            const formData = new FormData();
            formData.append("ajax_action", "search");

            fetch("maps.php?id=<?php echo $mapid; ?>", {
                method: "POST",
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                isSearching = false;
                spinner.style.display = "none";
                mapImg.style.transform = "scale(1)";

                if (data.status === "pokemon") {
                    encounterCard.style.display = "block";
                    encounterTitle.innerText = data.title;
                    encounterImg.src = data.image;
                    encounterMsg.innerHTML = data.message;
                    btnCatch.style.display = data.can_catch ? "inline-block" : "none";
                    if (!data.can_catch) {
                        encounterMsg.innerHTML += "<div style='margin-top: 12px;'><span style='color: #f87171; font-weight: bold; display: block; margin-bottom: 8px;'><i class='fa-solid fa-triangle-exclamation'></i> You have no Pokéballs to catch Pokémon!</span><a href='itemshop.php' class='button' style='background: linear-gradient(135deg, #10b981, #059669); padding: 8px 18px; font-size: 13px; font-weight: 800; text-decoration: none;'><i class='fa-solid fa-store'></i> Buy Pokéballs at Poké Mart</a></div>";
                    }
                    if (ballsCount) ballsCount.innerText = data.total_balls;
                } else if (data.status === "money") {
                    encounterCard.style.display = "none";
                    eventNotice.style.display = "block";
                    eventNotice.style.background = "rgba(16, 185, 129, 0.2)";
                    eventNotice.style.border = "1px solid #10b981";
                    eventNotice.style.color = "#34d399";
                    eventNotice.innerHTML = "<i class='fa-solid fa-money-bill-1'></i> " + data.message;
                } else if (data.status === "hideout") {
                    encounterCard.style.display = "none";
                    eventNotice.style.display = "block";
                    eventNotice.style.background = "rgba(239, 68, 68, 0.2)";
                    eventNotice.style.border = "1px solid #ef4444";
                    eventNotice.style.color = "#f87171";
                    eventNotice.innerHTML = "<i class='fa-solid fa-bullhorn'></i> " + data.message + " <br><br><a href='" + data.action_url + "' class='button'>" + data.action_text + "</a>";
                } else {
                    encounterCard.style.display = "none";
                    eventNotice.style.display = "block";
                    eventNotice.style.background = "rgba(255, 255, 255, 0.07)";
                    eventNotice.style.border = "1px solid rgba(255, 255, 255, 0.15)";
                    eventNotice.style.color = "#9ca3af";
                    eventNotice.innerText = data.message;
                }
            })
            .catch(err => {
                isSearching = false;
                spinner.style.display = "none";
                mapImg.style.transform = "scale(1)";
                console.error("Map search error:", err);
            });
        });

        if (btnCatch) {
            btnCatch.addEventListener("click", function() {
                btnCatch.disabled = true;
                btnCatch.innerText = "Catching...";

                const formData = new FormData();
                formData.append("ajax_action", "catch");

                fetch("maps.php?id=<?php echo $mapid; ?>", {
                    method: "POST",
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    btnCatch.disabled = false;
                    btnCatch.innerHTML = "<i class='fa-solid fa-baseball'></i> Throw Pokéball!";
                    if (data.status === "caught") {
                        btnCatch.style.display = "none";
                        encounterTitle.innerText = data.title;
                        encounterMsg.innerHTML = "<span style='color: #10b981; font-weight: bold;'>" + data.message + "</span>";
                        if (ballsCount) ballsCount.innerText = data.remaining_balls;
                    } else {
                        alert(data.message);
                    }
                })
                .catch(err => {
                    btnCatch.disabled = false;
                    btnCatch.innerHTML = "<i class='fa-solid fa-baseball'></i> Throw Pokéball!";
                    console.error("Catch error:", err);
                });
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener("DOMContentLoaded", initMapExploration);
    } else {
        initMapExploration();
    }
    document.addEventListener("spa:navigated", initMapExploration);
})();
</script>

<?php include 'include/footer.php'; ?>