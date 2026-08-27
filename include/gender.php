<?php
	if($pokedex != 144 && $pokedex != 145 && $pokedex != 146 && $pokedex != 150 && $pokedex != 151 && $pokedex != 243 && $pokedex != 244 && $pokedex != 245 && $pokedex != 249 && $pokedex != 250 && $pokedex != 377 && $pokedex != 378 && $pokedex != 380 && $pokedex != 381 && $pokedex != 382 && $pokedex != 383 &&  $pokedex != 384 && $pokedex != 385 && $pokedex != 386 && $pokedex != 480 && $pokedex != 481 && $pokedex != 482 && $pokedex != 483 && $pokedex != 484 && $pokedex != 485 && $pokedex != 486 && $pokedex != 487 && $pokedex != 488 && $pokedex != 489 && $pokedex != 490 && $pokedex != 491 && $pokedex != 492 && $pokedex != 493 && $pokedex != 494 && $pokedex != 638 && $pokedex != 639 && $pokedex != 640 && $pokedex != 641 && $pokedex != 642 && $pokedex != 643 && $pokedex != 644 && $pokedex != 645 && $pokedex != 646 && $pokedex != 647 && $pokedex != 648 && $pokedex != 649) {
		$g = mt_rand(1,100);
		if($g == 1) {
			$gender = '(?)';
		} else {
			$fm = mt_rand(1,2);
			if($fm == 1) {
				$gender = "Male";
			} else {
				$gender = "Female";
			}
		}
	} else {
		$gender = "Genderless";
	}
?>