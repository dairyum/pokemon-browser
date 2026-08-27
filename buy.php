<?php 
	include 'include/top_header.php';
	$page = "Box";
	$date= time();
	$lastactive = mysqli_query($conn,"UPDATE users SET last_active = '$date' WHERE id = $id")or die(mysqli_error($conn));
	mysqli_query($conn,"UPDATE users SET page = '$page' WHERE id = $id")or die(mysqli_error($conn));
?>
     <li class="header"> Buy Pokemon</li>
<li class="main">
 <table width="100%"><tr><td class="header"><b>Buy Pokemon<br></b></td></tr>
<tr><td class="into"> <img src = images/avatars/98.png /> <br> This is the place where you can Buy Pokemon from the market which other members have sold.If you would like to put your pokemon on the market You can simply Click <a href="http://pprpg.com/sell.php"><bold>Here</bold></a> 
<tr>
					
    <?php
    if(isset($_POST['delete']))
    {
    $fetch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE id = {$_GET['id']}"));
    if($fetch['status'] == 3)
    {
    mysqli_query($conn,"UPDATE pokemon SET price = 0 WHERE id = {$_GET['id']}");
    mysqli_query($conn,"UPDATE pokemon SET status = 0 WHERE id = {$_GET['id']}");
    mysqli_query($conn,"UPDATE pokemon SET private = 0 WHERE id = {$_GET['id']}");
    }
    else
    {
    echo "This pokemon cannot be deleted from the page";
    }
    }
    if(isset($_POST['buy']))
    {
    $fetch = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE id = {$_GET['id']}"));
    $userinfo = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
    $money = $userinfo['money'];
    $cost = floor($fetch['price']);
    if($fetch['status'] == 3)
    {
    if($money >= $cost)
    {
    mysqli_query($conn,"UPDATE users SET money = money + $cost WHERE id = {$fetch['owner_id']}");
    echo "You have purchased ";
    echo $fetch['nickname'];
    $go = mysqli_query($conn,"UPDATE pokemon SET owner_id = $id WHERE id = {$fetch['id']}");
    mysqli_query($conn,"UPDATE pokemon SET status=1 WHERE id = {$fetch['id']}");
    $no = mysqli_query($conn,"UPDATE users SET money = money - $cost WHERE id = $id");
     
    }
    }
    }
    else
    {
    echo "";
    }
    ?>
</li>
    <?php
    $for = "SELECT * FROM pokemon WHERE status=3";
    $for2 = mysqli_query($conn,$for);
     
    echo '
    <table width="100%">
            <tr>
                    <th>-</th>
                    <th>Name</th>
                    <th>Level</th>
                    <th>Gender</th>
                    <th>Price</th>
                    <th>&nbsp;</th>
            </tr>
    ';
     
    while($row = mysqli_fetch_array($for2))
    {
    ?>
    <?php
    $pokedex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = {$row['pokedex_id']}"));
    $type = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = {$row['type']}"));
    ?>
    <?php
    echo '
            <tr>
                    <td><img src="images/Pokemon/'.$type['name'].'/'.$pokedex['name'].'.png"></td>
                    <td>'.$type['name'].$pokedex['name'].'</td>
                    <td>'.$row['level'].'</td>
                    <td>'.$row['gender'].'</td>
                    <td>'.$row['price'].'</td>
                    <td>
     
    ';
    ?>
    <br>
    <?php
    $userstuff = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
    $money = $userstuff['money'];
    ?>
    <form action=buy.php?id=<?php echo $row['id']; ?>  method=post>
    <?php
    if($money >= $price)
    {
    if($row['private'] == 0) {
        if($row['owner_id'] == $id) {
   	 echo "<input type=submit name=delete value=Remove! class=button>";
   	} else {
    ?>
    <form action=buy.php?id=<?php echo $row['id']; ?>  method=post>
    <center><input type=submit name=buy value=Purchase? class=button></center>
    </form>
    <?php
    }
    } elseif($row['private'] == $id) {
    ?>
    <form action=buy.php?id=<?php echo $row['id']; ?>  method=post>
    <center><input type=submit name=buy value=Purchase? class=button></center>
    <?php
    } else {
    echo "This pokemon is being private sold for user ID: ";
    echo $row['private'];
    }
    }
    else
    {
    echo "You cannot afford this. Please get more money and comeback soon.";
    }
    echo "</tr></td>";
    echo "<br>";
    ?>
    <?php
    ?>
    </form>
    </td></tr>
    <?php
    }
    echo '</table>';
    ?>
</li>
    <?php include 'include/footer.php'; ?>