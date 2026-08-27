<?php
include "include/top_header.php";
if($rank2 != 4) {
  header("location: members.php");
} else {
?> 
<li class="header">Staff CP</li>
<li class="main">
<table>
<tr>
<td><a href='deleteuser.php'>Delete User</a></td>
</tr>
<tr>
<td><a href='promote.php'>Promote/Demote Staff</a></td>
</tr>
<tr>
<td><a href='change_promo.php'>Change Promo</a></td>
</tr>
<tr>
<td><a href='change_machine.php'>Change Machine Pokemon</a></td>
</tr>
<tr>
<td><a href='change_donation.php'>Change Donation Pokemon</a></td>
</tr>
<tr>
<td><a href='ban.php'>Ban Member</a></td>
</tr>
<tr>
<td><a href='unban.php'>Unban Member</a></td>
</tr>
<tr>
<td><a href='battle_logs.php'>Battle Logs</a></td>
</tr>
<tr>
<td><a href='ipsearch.php'>IP Search</a></td>
</tr>
<tr>
<td><a href='addnews.php'>Add News</a></td>
</tr>
<tr>
<td><a href='addpokemon.php'>Add Pokemon</a></td>
</tr>
<tr>
<td><a href='addmoney.php'>Add Money</a></td>
</tr>
<tr>
<td><a href='banned_appeals.php'>Banned Appeals</a></td>
</tr>
</tr>
<tr>
<td><a href='user_reports.php'>User Reports</a></td>
</tr>

</tr>
</table>
<?php 
include 'include/footer.php';
}
?>