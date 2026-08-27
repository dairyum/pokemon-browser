<?php
	if(!isset($_SESSION['battle_data'])) {
		$id = (int)($_SESSION['id'] ?? 0);
		$btype = $_GET['type'] ?? 'trainer';
		if($btype == "gym") {
$b11 = mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1")or die(mysqli_error($conn));
			$b1 = mysqli_fetch_array($b11);
$p11 = mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$b1['pokedex_id']."")or die(mysqli_error($conn));
			$p1 = mysqli_fetch_array($p11);
$t11 = mysqli_query($conn,"SELECT * FROM types WHERE id = ".$b1['type']."")or die(mysqli_error($conn));
			$t1 = mysqli_fetch_array($t11);
$e11 = mysqli_query($conn,"SELECT * FROM gym WHERE owner_id = ".$_GET['id']." AND slot = 1")or die(mysqli_error($conn));
			$e1 = mysqli_fetch_array($e11);
$p22 = mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$e1['pokedex_id']."")or die(mysqli_error($conn));
			$p2 = mysqli_fetch_array($p22);
$t22 = mysqli_query($conn,"SELECT * FROM types WHERE id = ".$e1['type']."")or die(mysqli_error($conn));
			$t2 = mysqli_fetch_array($t22);
			$_SESSION['t1n'] = $t1['name'];
			$_SESSION['t2n'] = $t2['name'];
			$_SESSION['pokemon1'] = $p1['name'];
			$_SESSION['pokemon2'] = $p2['name'];
			$_SESSION['b1lvl'] = $b1['level'];
			$_SESSION['e1lvl'] = $e1['level'];
			$_SESSION['battle_data'] = $_GET['id'];
			$_SESSION['e_hp'] = $e1['hp'];
			$_SESSION['hp'] = $b1['hp'];
			$_SESSION['e_mhp'] = $e1['hp'];
			$_SESSION['mhp'] = $b1['hp'];
			if($_SESSION['e_hp'] < 0) {
				$_SESSION['e_hp'] = 0;
			}
			if($_SESSION['hp'] < 0) {
				$_SESSION['hp'] = 0;
			}
		} elseif($_GET['type'] == "trainer") {
			$b1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1"));
			$p1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$b1['pokedex_id'].""));
			$t1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$b1['type'].""));
			$e1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = ".$_GET['id']." AND slot = 1"));
			$p2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$e1['pokedex_id'].""));
			$t2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$e1['type'].""));
			$_SESSION['t1n'] = $t1['name'];
			$_SESSION['t2n'] = $t2['name'];
			$_SESSION['pokemon1'] = $p1['name'];
			$_SESSION['pokemon2'] = $p2['name'];
			$_SESSION['b1lvl'] = $b1['level'];
			$_SESSION['e1lvl'] = $e1['level'];
			$_SESSION['battle_data'] = $_GET['id'];
			$_SESSION['e_hp'] = $e1['hp'];
			$_SESSION['hp'] = $b1['hp'];
			$_SESSION['e_mhp'] = $e1['hp'];
			$_SESSION['mhp'] = $b1['hp'];
			if($_SESSION['e_hp'] < 0) {
				$_SESSION['e_hp'] = 0;
			}
			if($_SESSION['hp'] < 0) {
				$_SESSION['hp'] = 0;
			}
		} elseif($_GET['type'] == "team") {
				$b1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1"));
				$p1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$b1['pokedex_id'].""));
				$t1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$b1['type'].""));
				$e1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM teamrocket WHERE member_id = ".$_GET['id']." AND slot = 1"));
				$p2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$e1['pokedex_id'].""));
				$t2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$e1['type'].""));
			$_SESSION['t1n'] = $t1['name'];
			$_SESSION['t2n'] = $t2['name'];
				$_SESSION['pokemon1'] = $p1['name'];
				$_SESSION['pokemon2'] = $p2['name'];
				$_SESSION['b1lvl'] = $b1['level'];
				$_SESSION['e1lvl'] = $e1['level'];
				$_SESSION['battle_data'] = $_GET['id'];
				$_SESSION['e_hp'] = $e1['hp'];
				$_SESSION['hp'] = $b1['hp'];
				$_SESSION['e_mhp'] = $e1['hp'];
				$_SESSION['mhp'] = $b1['hp'];
				if($_SESSION['e_hp'] < 0) {
					$_SESSION['e_hp'] = 0;
				}
				if($_SESSION['hp'] < 0) {
					$_SESSION['hp'] = 0;
				}
		}
	} else {
	}
	if($_GET['type'] == "trainer") {
		$b1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1"));
		$p1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$b1['pokedex_id'].""));
		$t1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$b1['type'].""));
		$e1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = ".$_GET['id']." AND slot = 1"));
		$p2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$e1['pokedex_id'].""));
		$t2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$e1['type'].""));
		$_SESSION['t1n'] = $t1['name'];
		$_SESSION['t2n'] = $t2['name'];
		$_SESSION['pokemon1'] = $p1['name'];
		$_SESSION['pokemon2'] = $p2['name'];
		$_SESSION['b1lvl'] = $b1['level'];
		$_SESSION['e1lvl'] = $e1['level'];
	} elseif($_GET['type'] == "team") {
		$b1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1"));
		$p1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$b1['pokedex_id'].""));
		$t1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$b1['type'].""));
		$e1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM teamrocket WHERE member_id = ".$_GET['id']." AND slot = 1"));
		$p2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$e1['pokedex_id'].""));
		$t2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$e1['type'].""));
		$_SESSION['t1n'] = $t1['name'];
		$_SESSION['t2n'] = $t2['name'];
		$_SESSION['pokemon1'] = $p1['name'];
		$_SESSION['pokemon2'] = $p2['name'];
		$_SESSION['b1lvl'] = $b1['level'];
		$_SESSION['e1lvl'] = $e1['level'];
	} elseif($_GET['type'] == "gym") {
		$b1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokemon WHERE owner_id = $id AND slot = 1"));
		$p1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$b1['pokedex_id'].""));
		$t1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$b1['type'].""));
		$e1 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM gym WHERE owner_id = ".$_GET['id']." AND slot = 1"));
		$p2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM pokedex WHERE id = ".$e1['pokedex_id'].""));
		$t2 = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM types WHERE id = ".$e1['type'].""));
		$_SESSION['t1n'] = $t1['name'];
		$_SESSION['t2n'] = $t2['name'];
		$_SESSION['pokemon1'] = $p1['name'];
		$_SESSION['pokemon2'] = $p2['name'];
		$_SESSION['b1lvl'] = $b1['level'];
		$_SESSION['e1lvl'] = $e1['level'];
	}
?>