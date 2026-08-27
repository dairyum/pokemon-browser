<?php
require_once('include/top_header.php');

$trade_id = (int)($_GET["id"] ?? 0);
$check = db_fetch_one($conn, "SELECT * FROM trades WHERE trade_id = ?", [$trade_id]);

if ($check) {
    if ((int)$check["partner_id"] === $id || (int)$check["starter_id"] === $id) {
        db_query($conn, "UPDATE trades SET status = 2 WHERE trade_id = ?", [$trade_id]);
        echo "<div class='card success-card' style='padding:15px; margin: 15px auto; max-width:500px;'>Trade successfully cancelled / removed! <br><br><a href='trading.php' class='button'>Back to Trades</a></div>";
    } else {
        echo "<div class='error' style='padding:15px; margin: 15px auto; max-width:500px;'>You do not have permission to modify this trade. <br><br><a href='trading.php' class='button'>Back</a></div>";
    }
} else {
    echo "<div class='error' style='padding:15px; margin: 15px auto; max-width:500px;'>The trade does not exist. <br><br><a href='trading.php' class='button'>Back</a></div>";
}
?>

</table>

<?php
include('include/footer.php'); 
?>
