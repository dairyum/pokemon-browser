 <?php include 'include/top_header.php'; ?>
             
            <li class='header'><b>Promotional Pokemon</b></li>
<li class='main'>
        <small>(Note: You are allowed only to purchase <strong>1</strong> Promo every Promo Change.)</small></center>
            <table width="100%">
            <tr>
            <td class="into">
            <center>
            <?php
     
            $q = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
            $bitch = $q['money'];
            $get = "SELECT username FROM promo WHERE username = '".$_SESSION['user']."'";
            $find = mysqli_query($conn,$get);
     
             
            $check2 = mysqli_num_rows($find);
             
            if ($check2 != 1) {
             
                    $a = mysqli_query($conn,"SELECT * FROM promos ORDER BY promo_id DESC LIMIT 1")or die(mysqli_error($conn));
                    $b = mysqli_fetch_array($a);
                    $name = $b["name"];
                    $PRICE = $b['price'];
                    $pokedex_id = $b["pokedex_id"];
                    $type1 = $b['type_name'];
                    $type_id = $b["type_id"];
                    $pokedex_id = $b["pokedex_id"];
                    ($type1 == "Normal" ? $type_validated = "" : $type_validated = $type1);
                    echo "<img src=\"images/Pokemon/$type1/$name.png\" /><br /><br />";
                   
                    if (isset($_POST['promo'])) {
                            if ($PRICE <= $_SESSION['money']) {
                          	$Type = $type_id;
				$level = 5;
				$exp = 125;
				$pokename = $name;
				$dex = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE name = '$pokename'"));
				$pokedex = $pokedex_id;
				include 'include/gender.php';
				include 'include/stats.php';
                                 $add_pokemon = mysqli_query($conn,"INSERT INTO pokemon (pokedex_id, original_owner, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES ('$pokedex', '$id', '$id', '$pokename', '$Type', '$exp',  '$level', '$gender', '7', '$attack', '$defence', '$hp', '$SpAttack', '$SpDefence', '$speed')")or die(mysqli_error($conn));
                                    mysqli_query($conn,"INSERT INTO promo VALUES ('".$_SESSION['user']."')");
                                    $_SESSION['money'] -= $PRICE;
                                    mysqli_query($conn,"UPDATE users SET money = ".$_SESSION['money']." WHERE id = $id")or die(mysqli_error($conn));
                                    echo "You have purchased a ".$type1." ".$name."<br> You now have ".number_format($_SESSION['money'])." money.";
                            } else {
    echo $bitch;
                                    echo 'You can not afford this promo!';
                            }
                    } else {
                            echo '
                                   <form method="post">
                                           <div>Do you want to purchase '.$type1.''.$name.' for $'.number_format($PRICE).'</div>
                                           <input type="submit" name="promo" value="Buy Promo" class="button">
                                   </form>
                           ';
                    }      
            }
            else
            {
                    echo '<img src="/police.png" border=0><br />';
                    echo "Sorry,You have already Purchased the daily promo for today.";
            }
            ?>

<?php 
?>
            </td></tr></table>
            </li>

            </center>
            <?php include 'include/footer.php';?>