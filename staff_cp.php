<?php
include "include/top_header.php";
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4 && $rank2 != 5) {
  header("location: members.php");
} else {
?> 
<li class="header">Staff CP</li>
<li class="main">
<table>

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
<td><a href='banned_appeals.php'>Banned Appeals</a></td>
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