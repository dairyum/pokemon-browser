<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
					<li class="header"> Search User </li>
					<li class="main">
					<table>
						<tr>
							<th><b>Find Trainers<br></b></th>
						</tr>
						<tr>
							<td>
								<img src="images/avatars/121.png"><br>
								Use this form to search for a user<br>
							</td>
						</tr>
						<tr>
							<td>
								<form action=search.php method=post>
									<input type=text name=search>
									<input type=submit name=submit value=Submit>
								</form>
							</td>
						</tr>
					<?php
						if(isset($_POST['submit'])) {
							$usernam3 = mysqli_real_escape_string($conn,$_POST['search']);
							$r = mysqli_query($conn,"SELECT * FROM users WHERE username like '%$usernam3%'");
							$it = mysqli_num_rows($r);
							if ($it >= 1) {
							while($rr = mysqli_fetch_array($r)) {
								echo "<tr>";
								echo "<td>";
								echo "<a href=profile.php?id=".$rr['id'].">".$rr['username']."</a>";
								echo "</td>";
								echo "</tr>";
							}
							} else {
								echo "<td> We couldn't find any trainers for the characters entered. </td>";
							}
						}
					?>
						</table>
					</li>
<?php include 'include/footer.php'; ?>