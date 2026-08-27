<?php 
	include 'include/top_header.php';
	$page = "Inbox";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Inbox </li>
					<li class="main">
					<?php
if(isset($_GET['id']))
{
$id = intval($_GET['id']);
//We get the title and the narators of the discussion
$req1 = mysqli_query($conn, 'select title, user1, user2 from pm where id="'.$id.'" and id2="1"');
$dn1 = mysqli_fetch_array($req1);
//We check if the discussion exists
if(mysqli_num_rows($req1)==1)
{
//We check if the user have the right to read this discussion
if($dn1['user1']==$_SESSION['id'] or $dn1['user2']==$_SESSION['id'])
{
//The discussion will be placed in read messages
if($dn1['user1']==$_SESSION['id'])
{
	mysqli_query($conn, 'update pm set user1read="yes" where id="'.$id.'" and id2="1"');
	$user_partic = 2;
}
else
{
	mysqli_query($conn, 'update pm set user2read="yes" where id="'.$id.'" and id2="1"');
	$user_partic = 1;
}
//We get the list of the messages
$req2 = mysqli_query($conn, 'select pm.timestamp, pm.message, users.id as id, users.username, users.avatar from pm, users where pm.id="'.$id.'" and users.id=pm.user1 order by pm.id2');
//We check if the form has been sent
if(isset($_POST['message']) and $_POST['message']!='')
{
	$message = $_POST['message'];
	//We protect the variables
	$message = nl2br(mysqli_real_escape_string($conn, htmlentities($message, ENT_QUOTES, 'UTF-8')));
	//We send the message and we change the status of the discussion to unread for the recipient
	if(mysqli_query($conn, 'insert into pm (id, id2, title, user1, user2, message, timestamp, user1read, user2read)values("'.$id.'", "'.(intval(mysqli_num_rows($req2))+1).'", "", "'.$_SESSION['id'].'", "", "'.$message.'", "'.time().'", "", "")') and mysqli_query($conn, 'update pm set user'.$user_partic.'read="yes" where id="'.$id.'" and id2="1"'))
	{
?>
<div class="message">Your message has successfully been sent.<br />
<a href="read_pm.php?id=<?php echo $id; ?>">Go to the discussion</a></div>
<?php
	}
	else
	{
?>
<div class="message">An error occurred while sending the message.<br />
<a href="read_pm.php?id=<?php echo $id; ?>">Go to the discussion</a></div>
<?php
	}
}
else
{
//We display the messages
?>
<div class="content">
<h1><?php echo $dn1['title']; ?></h1>
<table class="messages_table">
	<tr>
    	<td class="author">User</td>
        <td>Message</td>
    </tr>
<?php
while($dn2 = mysqli_fetch_array($req2))
{
?>
	<tr>
    	<td class="author center"><?php
if($dn2['avatar']!='')
{
	echo '<img src="'.htmlentities($dn2['avatar']).'" alt="Image Perso" style="max-width:100px;max-height:100px;" />';
}
?><br /><a href="profile.php?id=<?php echo $dn2['id']; ?>"><?php echo $dn2['username']; ?></a></td>
    	<td class="left"><div class="date">Sent: <?php echo date('m/d/Y H:i:s' ,$dn2['timestamp']); ?></div>
    	<?php echo $dn2['message']; ?></td>
    </tr>
<?php
}
//We display the reply form
?>


<?php


if (isset($_POST["Deletemessage"])) {


$id= mysqli_real_escape_string($conn,$_GET['id']);
$id2 = strip_tags($id);


mysqli_query($conn,"DELETE FROM pm WHERE id='".$id2."'");
echo "This message has been removed.";


}

?>
</table>
<p>&nbsp;</p>
<table width="200" border="0" align="center">
  <tr>
    <td scope="col">Reply</td>
  </tr>
  <tr>
    <td>
    <center>
    <form action="read_pm.php?id=<?php echo $id; ?>" method="post">
      <label for="message" class="center">Message</label>
      <br />
      <textarea cols="40" rows="5" name="message" id="message"></textarea>
      <br />
      <input type="submit" value="Send" />
    </form></td>
  </tr>
</table>


<p>&nbsp;</p>
<table width="200" border="0" align="center">
  <tr>
    <td scope="col">Other options </td>
  </tr>
  <tr>
    <td>
    <center>
    <form name="input" action="" method="Post">
<input type="submit" value="Delete message" id="Deletemessage" name="Deletemessage">
</form> </td>
  </tr>
</table>
</div>

  
</center>
<p><br />
  
  
  
</p>
<?php
}
}
else
{
	echo '<div class="message">You dont have the rights to access this page.</div>';
}
}
else
{
	echo '<div class="message">This discussion does not exists.</div>';
}
}
else
{
	echo '<div class="message">The discussion ID is not defined.</div>';
}
?>
		<div class="foot"><a href="list_pm.php">Go to my personnal messages</a> </div>

					</li>
<?php include 'include/footer.php'; ?>