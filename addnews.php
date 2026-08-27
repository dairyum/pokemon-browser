<?php
session_start();
require("include/top_header.php");
if($rank2 != 4) {
  echo '<li class="main"> Ha , you dont have that power noob :P</li>';
} else {
?>
<li class='header'>Add news</li> 
<li class="main">

<!--Content-->
<?php



if(isset($_POST["Post"])) {
mysqli_query($conn,"INSERT INTO news (poster_id, poster_name, title, text) VALUES ('$id', '$user', '{$_POST['Title']}', '{$_POST['news']}')")or die(mysqli_error($conn));

echo "You have Posted the news!";

} else {

?>
<script type="text/javascript"> 
	function formatText(tag) {
		var Field = document.getElementById('mytextarea');
		var val = Field.value;
		var selected_txt = val.substring(Field.selectionStart, Field.selectionEnd);
		var before_txt = val.substring(0, Field.selectionStart);
		var after_txt = val.substring(Field.selectionEnd, val.length);
		Field.value += '[' + tag + ']' + '[/' + tag + ']';
	}
</script> 
<table>
<tr><td colspan=2>Post News</td></tr>
<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
<tr>
<td>Title: </td>
<td>
<input type='text' name='Title'>
</tr>
<?php include 'include/smilies.php'; ?>
<tr>
<td>News: </td>
<td>

<textarea id="mytextarea" name="news" rows="5" cols="35">
</textarea>

</td>
</tr>
</table>

<input type="submit" name="Post" value="Post News." class="button">
<?php
}
?>

<li>


<?php 
}
include 'include/footer.php';

?>