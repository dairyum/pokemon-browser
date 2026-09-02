<?php 
include 'include/top_header.php';
if ($hideout != 1 && $rank2 != 4) {
echo "
<li class='header'>Golden Machine</li>
<li class='main'>
You dont have access
<meta http-equiv='Refresh' content='0; url=members.php'>
</li>
";
include 'include/footer.php';
} else {
?>
<li class='header'>Golden Machine</li>
<li class="main">
<?php
                $a = mysqli_query($conn,"SELECT * FROM machine1 ORDER BY mac_id DESC");
                $b = mysqli_fetch_array($a);
                $pokemon = $b['name'];
             ?>
<img src='images/avatars/3.png'><br>
  <?php echo "Welcome to the Golden Machine ".$user.""; ?>! <br></center>
<p>I've spent nearly 30 years trying to create a machine where Normal Pokemon changed to a Golden Pokemon. This new form will have a greater stats than Normal Pokemon<p>
<p>However there is a <b>30%</b> chance that the machine will work.</p>
<p>To get the pokemon from the machine you need to pay us $<?php echo number_format($b['price']); ?>.</p>
<p>This week pokemon is:</p><p><b><font color="yellow"> Golden <?Php echo $pokemon; ?> </font></b></p>
        <center>
      

        <?php
 
        $q = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE id = $id"));
        $get = "SELECT username FROM machine WHERE username = '$user'";
        $find = mysqli_query($conn,$get);
         
                $name = $b["name"];
                $PRICE = $b['price'];
                $pokedex_id = $b["pokedex_id"];
                $type1 = $b["type_name"];
                $type1_id = $b["type_id"];
                $pokedex_id = $b["pokedex_id"];
                ($type1 == "Normal" ? $type1_validated = "" : $type1_validated = $type1);
                echo "<p><img src='images/Pokemon/$type1/$name.gif'></p>";
               
                if (isset($_POST['promo'])) {
                        if ($PRICE <= $money) {
                                mysqli_query($conn,"INSERT INTO machine VALUES ('$user')");
                                $extrack = mt_rand(1,5);
                                if($extrack == 1) {
                                $level = 5;
                                $exp = 125;
                                $Type = 4;
                                $pokedex = $pokedex_id;
                                include 'include/gender.php';
                                include 'include/stats.php';
                                mysqli_query($conn,"UPDATE users SET money = money - $PRICE WHERE id = '$id'")or die(mysqli_error($conn));
                                $add_pokemon = mysqli_query($conn,"INSERT INTO pokemon (pokedex_id, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES ('$pokedex', '$id', '$pokename', '$Type', '$exp',  '$level', '$gender', '7', '$attack', '$defence', '$hp', '$SpAttack', '$SpDefence', '$speed')")or die(mysqli_error($conn));
                                echo "You have purchased a ".$type1." ".$name."";
                               	} else {
                               	mysqli_query($conn,"UPDATE users SET money = money - $PRICE WHERE id = '$id'")or die(mysqli_error($conn));
                               		echo "The Machine Failed!.Sadly you haven't rescued the pokemon.";
                               	}
                        } else {
                                echo 'You cannot afford to use this machine.';
                        }
                }
                        echo '
                               <form method="post">
                                       <input type="submit" name="promo" value="Try to Fix the Machine" class="button">
                               </form>
                       ';   
        ?>
        </center>
        <?php 
include 'include/footer.php';
}
?>