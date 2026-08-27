<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>

   
    <center> <li class="main">
     <table width="100%"><tr><td class="header"><b>Chatroom<br></b></td></tr>
 
    
    <tr><td class="into">
<img src="/police.png" border=0> <br>
<strong><big><font color="red">Chatroom Rules - Read</font></big></strong>
<br>
1.<strong>Game Nick's.</strong><br>
>Enter with your Game name only.If you enter with a Mibbit name then do /nick username to change it.You have 1 minute before you are terminated from chat.
<br />
<br>
2.<strong>No Spamming.</strong><br>
>Do not repeat the same message more than three times at once or get a free Kick and could be a ban.
<br />
<br>
3.<strong>If some one says No its No. </strong><br>
>If you ask to trade and they say No,Then its No don't keep harassing that player.
<br />
<br>
4.<strong>Listen to staff at all times.</strong> <br>
>If they say stop then stop.
<br />
<br>
5.<strong>Do not Advertise Other games.</strong> <br>
>You will be warned and then banned if you continue to do so,We encourage you using the OWNERS username to talk about there RPG only.
<br />
<br>
6.<strong>No Swearing/Harassing</strong><br>
>Do not harras anyone in the chatroom,These are basic IRC Rules follow them.
<br />
<br>
7.<strong>Asking to become a staff member</strong><br>
>Please do not post in chat about becoming staff,If you are active then you shall be promoted.<br>
<small>If you ask to become a staff member,Just <strong>Once</strong> You will never become one</small>
<br />
<br>
8.<strong>Discussing Glitches/Bugs</strong><br>
If you are found discussing Bugs/Glitches in the chatroom expect a permanent ban on your account,There is no reason to justify what you are doing.
<br />
<br>
9.<strong>Reporting a Member.</strong><br>
We will NOT Ban members unless we have proof,so if you have are scammed,hacked or cheated then report to a staff member with PROOF only,They shall take action with proof only.
<br />
<br>
10.<strong>Trolling.</strong><br>
Keep it to a minium,We all like some fun just dont try too hard and make yourself look stupid.
<br />
<br>
<p>><a href='chat.php'><strong>[Enter Chatroom]</strong></a><</p>
</center>
<br>


</li>
<br>
</td></tr></table>
<?php 
include 'include/footer.php'; 
?>