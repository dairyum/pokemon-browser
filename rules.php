<?php 
	include 'include/top_header.php';
	$page = "Rules";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Rules </li>
					<li class="main">
					<?php
						if(isset($_POST['rules'])) {
							mysqli_query($conn,"UPDATE users SET rules = 'Yes' WHERE id = $id")or die(mysqli_error($conn));
							$_SESSION['rules'] = Yes;
							echo ('<b>You have Accepted the Rules! You will be redirected to the main page in 3 seconds!</b>');
							echo '<meta http-equiv="Refresh" content="3; url=members.php">';
						}
					?>
     <table width="100%">
 
    
    <tr><td>
<font size="3"><strong>Pokemon Phantom Rules.</strong></font>
<br>
<img src="/police.png" border=0> <br>
The Pokemon Phantom Rules are what holds the game together, it keeps the game fair for all players.The rules are there to be respected and listened to,failure to do so will get you're self in trouble.If you do not understand or have questions upon the rules ask a staff member.
<br>
<br>

<strong><font size="3">Rules</font></strong><br>
_________________
<br>
<br>
<font size="2"><strong>Cheating:</strong><br></font>
* Do not cheat. This includes programs such as auto-clickers, macros, auto-attackers, etc.Also included: Use of more than one browser at a time, use of more than one tab for battling or searching for map pokes, though you can check pms while battling.
<br>
-
<br>
<br>

*Bots are put in place to monitor and log all user actions when coming to features requiring clicking.
-If you would like more information on what is allowed/not allowed feel free to ask a staff member.
<br>
<br>
-
<br>
<font size="2"><strong>Glitching/Bugs:</strong><br></font>
*<u>Do not abuse any glitch</u>. If you find a glitch/bug,PM a staff member. If you abuse a glitch and don't report,when caught you'll be banned for a certain period of time depending upon the amount of abuse.<br>
<br>

*All pokemon have IDS,These IDS are given a stamp from the system to approve if they are Genuine,Botted,Glitched or Hacked pokemon do not and will alert the system and staff will be notified.
<br>


<br>
* <u>Glitched/Hacked</u> Pokemon <u>aren't</u> allowed to be traded,If you are found with glitched Pokemon,<strong>Your account will be banned.</strong>
<br>
-
<br>
<br>

<font size="2"><strong>Hacking</strong><br></font>
Hacking or threatening to hack anything on Pokemon Phantom is not permitted. Threats will be taken seriously. Law enforcement can and will get involved in the event of any serious hacking attempts.
<br>
-
<br>
<br>

<font size="2"><strong>Account:</strong><br></font>
Account Sharing is not allowed on Pokemon Phantom,You are not allowed to have more than 1 IP on 1 account.No excuses.
<br>
-
*<strong>You're not allowed to trade or give away your account.</strong>
<br>
*If you leaving just leave with your account.
<br>
-
<br>
<br>

<font size="2"><strong>Amount of Accounts:</strong><br></font>
*You are allowed to have more than <strong>1 Account</strong><br>
You can have a Maximum of <strong>3</strong> accounts only,Anymore under the same IP and we shall investigate / Remove them.<br>
<br>
*You are <u>allowed</u> to have training accounts.

<br>
-
<br>

<font size="2"><strong>Security:</strong><br></font>
* Keep your password safe, and keep it to yourself. Always logout when using a public computer. Do not give your password to anyone else for any reason.<br>
-<small><strong>Note:</strong> None of the staff members will ever ask you for your password,So Do not give to anyone whom does ask.You may also report them if they are asking for your password,Screenshot is required before action is taken.</small>
<br>
-
<br>
<br>

<font size="2"><strong>PM/Chatroom:</strong><br></font>
Any inappropriate language and more 'mature' topics will not be tolerated on Pokemon Saturn This includes any topic that would not be considered "child friendly.". 

Dont Forget,Pokemon Phantom is a Pokemon RPG,Kids may play the RPG.
<br>
-
<br>


<font size="2"><strong>Pokemon:</strong><br></font>
* <strong>Lending somebody your Pokemon or letting them train it is at your own risk.</strong> <br>-Moderators will not help you get your Pokemon back. Action against the scammer "may" be taken.<br>
<br>
-
<br>

<font size="2"><strong>Game Bans:</strong><br></font>
If you are banned on Pokemon Pahntom and wish to to appeal against it then you may do so.You may <strong>Not</strong> create a new account on the RPG in order to contact the staff.
<br>

<br>-
<BR>
If You have any Questions PM Staff,Ask on Chatrooms or Visit our forums.<br>
Thanks!<br>
<?php
if($get_info['rules'] == No) {
?>
<form action="rules.php" method="POST">
<input type="submit" class="button" value="I Accept The Rules" name="rules">
</form>
<?php
}
?>
</center>
</li>
<br>
</td></tr></table>
<?php 
include 'include/footer.php'; 
?>