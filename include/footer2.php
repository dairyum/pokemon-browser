<li class='fheader'><b>Copyright</b></li>
<li class='footer'>
	&copy; 2015 Pokemon Legion <br>
	This site is not affiliated with Nintendo, The Pok&eacute;mon Company, Creatures, or GameFreak.<br>
	1995 - 2014 Nintendo/Creatures Inc./Game Freak Inc<br>
	<a href="rules.php">Game Rules </a>  || <a href="rchat.php">Chatroom Rules</a> || <a href="legal.php">Legal</a>
<?php
require_once __DIR__ . '/db.php';
$donate1 = db_fetch_one($conn, "SELECT * FROM donation ORDER BY donation_id DESC LIMIT 1");
?>
<p>** Donation Pokemon: <strong><font color="purple">Golden <?php echo e($donate1['name'] ?? 'Pokemon'); ?></font></strong> - <a href="donation.php"><strong>Donate Today!</strong></a></strong> **
<br>

<strong>Total Users: </strong><?php
$user_cnt = db_fetch_one($conn, "SELECT COUNT(*) as c FROM users");
echo number_format((int)($user_cnt['c'] ?? 0));
?> | 
<strong>Total Pokemon: </strong><?php
$poke_cnt = db_fetch_one($conn, "SELECT COUNT(*) as c FROM pokemon");
echo number_format((int)($poke_cnt['c'] ?? 0));
?>
	 </p>