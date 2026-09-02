<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/include/db.php';

// If AJAX battle turn is requested, process it immediately before any HTML is sent
if (isset($_POST['ajax_fight'])) {
    if (!isset($_SESSION['id'])) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['status' => 'error', 'message' => 'Session expired. Please log in again.']);
        exit();
    }
    $id = (int)$_SESSION['id'];
    require_once __DIR__ . '/battle/data.php';
    require_once __DIR__ . '/battle/battle.php';
    exit();
}

include 'include/top_header.php';
?>
<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-swords"></i></span>
        <span>Pokémon Battle Arena</span>
    </div>
    <span class="ch-badge">Real-Time Combat</span>
</li>
<li class="main">
    <?php
        include 'battle/data.php';
        include 'battle/battle.php';
    ?>
</li>
<?php include 'include/footer.php'; ?>