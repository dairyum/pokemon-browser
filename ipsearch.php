<?php
require("include/top_header.php");
if($rank2 != 2 && $rank2 != 3 && $rank2 != 4 && $rank2 != 5) {
  header("location: members.php");
} else {
?> 
<li class='header'> IP search </li>
<li class='main'>
<?php
if(isset($_POST['search'])) {
$rawr = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = '".$_POST['user']."'"));
$aa = mysqli_query($conn,"SELECT * FROM users WHERE ip = '".$rawr['ip']."'")or die(mysqli_error($conn));
while($b = mysqli_fetch_array($aa)) {
echo $b['username'];
echo " #";
echo $b['id'];
echo "<br>";
echo $b['ip'];
}
} else {
?>
<form action="" method=post>
Use this form to find multiple people on one account. <br>
User ID:<input type=text name=user><br>
<input type=submit name=search value=search class=button>
<?php 
}
include 'include/footer.php';
}
?>