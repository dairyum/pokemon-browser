<?php
include 'db.php';
$safarizone = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM safarizone ORDER by points DESC LIMIT 1"));
$safariwinner = $safarizone['username'];
$safari_id = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM users WHERE username = '$safariwinner'"));
$user_id = $safari_id['id'];
$rainbow = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM rainbow ORDER by id DESC LIMIT 1"));
$pokedex = $rainbow['poke_id'];
$nub = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = '$pokedex'"));
$pokename = $nub['name'];
$Type = 5;
$exp = 125;
$level = 5;
include 'gender.php';
include 'stats.php';
$add_pokemon = mysqli_query($conn,"INSERT INTO pokemon (pokedex_id, original_owner, owner_id, nickname, type, experience, level, gender, slot, attack, defense, hp, spattack, spdeffense, speed) VALUES ('$pokedex', '$user_id', '$user_id', '$pokename', '$Type', '$exp',  '$level', '$gender', '7', '$attack', '$defence', '$hp', '$SpAttack', '$SpDefence', '$Speed')")or die(mysqli_error($conn));
echo $safariwinner;
mysqli_query($conn,"TRUNCATE TABLE safarizone");
?>