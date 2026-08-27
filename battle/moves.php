<?php
		$attack = mt_rand(1, 4);
		if($attack == 1) {
			$move = $emove1['power'];
			$movename = $emovename1;
		}
		if($attack == 2) {
			$move = $emove2['power'];
			$movename = $emovename2;
		}
		if($attack == 3) {
			$move = $emove3['power'];
			$movename = $emovename3;
		}
		if($attack == 4) {
			$move = $emove4['power'];
			$movename = $emovename4;
		}
		$usermove = $_POST['attack'];
		$ac = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE id = '$usermove'"));
		$power = $ac['power'];
		$eattackpower = $e1['attack'];
		$edefense = $e1['defense'];
		$attackpower = $b1['attack'];
		$defense = $b1['defense'];
		$randol1 = mt_rand(85,100);
		$randol = mt_rand(85,100);

		$randdam1 = floor(((((2*$b1['level']/5+2)*$attackpower*$power/$edefense)/50)+2)*$randol1/100);
		$ureff = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM `effective` WHERE `type`='".$ac['type']."'"));
		if($ureff['super1'] == $p2['type1'] OR $ureff['super2'] == $p2['type1'] OR $ureff['super3'] == $p2['type1'] OR $ureff['super4'] == $p2['type1'] OR $ureff['super5'] == $p2['type1']){
			$eff = '2';
			$dam = "It is Super Effective!";
		} elseif($p2['type2'] != "") {
			if($ureff['super1'] == $p2['type2'] OR $ureff['super2'] == $p2['type2'] OR $ureff['super3'] == $p2['type2'] OR $ureff['super4'] == $p2['type2'] OR $ureff['super5'] == $p2['type2']) {
				$dam = "It's Super Effective!";
				$eff = '2';
			}
		} elseif($ureff['poor1'] == $p2['type1'] OR $ureff['poor2'] == $p2['type1'] OR $ureff['poor3'] == $p2['type1'] OR $ureff['poor4'] == $p2['type1'] OR $ureff['poor5'] == $p2['type1'] OR $ureff['poor6'] == $p2['type1'] OR $ureff['poor7'] == $p2['type1']) {
			$eff = '0.5';
		$dam = "It is not very Effective!";
		} elseif($p2['type2'] != "") {
			if($ureff['poor1'] == $p2['type2'] OR $ureff['poor2'] == $p2['type2'] OR $ureff['poor3'] == $p2['type2'] OR $ureff['poor4'] == $p2['type2'] OR $ureff['poor5'] == $p2['type2'] OR $ureff['poor6'] == $p2['type2'] OR $ureff['poor7'] == $p2['type2']) {
				$eff = '0.5';
				$dam = "It is not very Effective!";
			}
		} elseif($ureff['none'] == $p2['type1'] OR $ureff['none'] == $p2['type2']) {
			$dam = "It have no Effect!";
			$eff = '0';
		} else {
			$eff = 1;
			$dam = '';
		}
		$randdam = ($eff > 0) ? (int)floor($randdam1 * $eff) : 0;
		if ($randdam <= 0 && $eff > 0) { $randdam = 1; }

		$enemydamage1 = floor((((((2*$e1['level']/5+2)*$eattackpower*$move/$defense)/50)+2)*$randol/100));
		$oppmove = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM moves WHERE name = '$movename'"));
		$oppeff = mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM `effective` WHERE `type`='".$oppmove['type']."'"));
		if($oppeff['super1'] == $p1['type1'] OR $oppeff['super2'] == $p1['type1'] OR $oppeff['super3'] == $p1['type1'] OR $oppeff['super4'] == $p1['type1'] OR $oppeff['super5'] == $p1['type1']){
			$oeff = 2;
			$odam = "It's Super Effective!";
		} elseif($p1['type2'] != '') {
			if($oppeff['super1'] == $p1['type2'] OR $oppeff['super2'] == $p1['type2'] OR $oppeff['super3'] == $p1['type2'] OR $oppeff['super4'] == $p1['type2'] OR $oppeff['super5'] == $p1['type2']){
				$odam = "It's Super Effective!";
				$oeff = 2;
			}
		} elseif($oppeff['poor1'] == $p1['type1'] OR $oppeff['poor2'] == $p1['type1'] OR $oppeff['poor3'] == $p1['type1'] OR $oppeff['poor4'] == $p1['type1'] OR $oppeff['poor5'] == $p1['type1'] OR $oppeff['poor6'] == $p1['type1'] OR $oppeff['poor7'] == $p1['type1']){
			$oeff = 0.5;
			$odam = "It's not very Effective!";
		} elseif($p1['type2'] != '') {
			if($oppeff['poor1'] == $p1['type2'] OR $oppeff['poor2'] == $p1['type2'] OR $oppeff['poor3'] == $p1['type2'] OR $oppeff['poor4'] == $p1['type2'] OR $oppeff['poor5'] == $p1['type2'] OR $oppeff['poor6'] == $p1['type2'] OR $oppeff['poor7'] == $p1['type2']){
				$oeff = 0.5;
				$odam = "It's not very Effective!";
			}
		} elseif($oppeff['none'] == $p1['type1'] OR $oppeff['none'] == $p1['type2']){
			$enemydamage = 0;
			$odam = "It have no Effect!";
			$oeff = 0;
		} else {
			$oeff = 1;
			$odam = '';
		}

		$enemydamage = ($oeff > 0) ? (int)round($enemydamage1 * $oeff) : 0;
		if ($enemydamage <= 0 && $oeff > 0) { $enemydamage = 1; }
?>