<?php
include 'db.php';

$max = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM ticket"));
if($max < 1)
{
echo "Too few tickets were purchased, the lottery does not take place this week.";
$new_lotto = mt_rand(1,649);
$new = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = $new_lotto"));
$new_poke = $new['name'];
$new_poke = mysqli_query($conn,"INSERT INTO lotto_poke (ID, pokedex_id, pokemon) VALUES ('', '".$new_lotto."', '".$new_poke."')"); 
mysqli_query($conn,"TRUNCATE TABLE ticket");
die();
}
else
{
$winner = mt_rand(1, $max); 
$fetch_winner = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM ticket WHERE id = '".$winner."'"));
$lotto_poke = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM lotto_poke ORDER BY ID DESC LIMIT 1"));
$pokedex = $lotto_poke['pokedex_id'];
$username = $fetch_winner['username'];
$user_id = $fetch_winner['user_id'];
$Type = 2;
$exp = 125;
$level = 5;
$user_id = $fetch_winner['user_id'];
$logs = mysqli_query($conn,"INSERT INTO lotto_logs (username, poke, time) VALUES ('".$username."', '".$pokedex."', '')")or die(mysqli_error($conn));
include 'gender.php';
include 'stats.php';
$add_pokemon = mysqli_query($conn,"INSERT INTO pokemon (pokedex_id, original_owner, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES ('$pokedex', '$user_id', '$user_id', '$pokename', '$Type', '$exp',  '$level', '$gender', '7', '$attack', '$defence', '$hp', '$SpAttack', '$SpDefence', '$Speed')")or die(mysqli_error($conn));
$new_lotto = mt_rand(1,500);
$new = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = $new_lotto"));
$new_poke = $new['name'];
$new_poke = mysqli_query($conn,"INSERT INTO lotto_poke (ID, pokedex_id, pokemon) VALUES ('', '".$new_lotto."', '".$new_poke."')"); 
mysqli_query($conn,"TRUNCATE TABLE ticket");
echo "winner is ".$user_id."";
}
?>