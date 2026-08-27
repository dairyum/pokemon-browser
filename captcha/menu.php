<noscript><a href="http://www.paid-to-promote.net/" target="_blank">Paid To Popup</a></noscript>
<div id="menu">
	<?php if(isset($_SESSION["user"])){ ?>
	<ul>
		<li>
			<a href="index.php">Home</a>
		</li>
		<li>
			<a href='javascript: void(0);' onclick="expandMenu(document.getElementById('menu1'));">User</a>
		</li>
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu2'));">Economy</a>
		</li>
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu3'));">Rankings</a>
		</li>			
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu4'));">Battles</a>
		</li>	
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu6'));">Mini-Games</a>
		</li>
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu8'));">Maps</a>
		</li>
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu9'));">Quests</a>
		</li>
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu7'));">Community</a>
		</li>
		<?php if($user->adm == 1 || $user->mod == 1){ ?>
		<li>
			<a href="javascript: void(0);" onclick="expandMenu(document.getElementById('menu5'));">CPs</a>
		</li>
		<?php } ?>
	</ul>
	<?php } else { ?>
	<ul>
		<li>
			<a href="<?php url(); ?>index.php">Home</a>
		</li>
		<li>
			<a href="<?php url(); ?>login.php">Login</a>
		</li>
		<li>
			<a href="<?php url(); ?>register.php">Register</a>
		</li>
		<li>
			<a href="<?php url(); ?>http://pokemoncrpg.com/crpglight/ ">CRPG LIGHT(BETA)</a>
		</li>
	</ul>
	<?php } ?>
</div>
<div id="hiddenmenus">
	<?php if(isset($_SESSION["user"])){ ?>
	<ul id="menu1">
		<li><a href="<?php url(); ?>natural_evolution.php">Natural Evolution</a></li>
		<li><a href="javascript: void(0);" onclick="expandMenu2(document.getElementById('menu1-2'));">Your Box</a></li>
		<li><a href="<?php url(); ?>bank.php">Bank</a></li>
		<li><a href="<?php url(); ?>daily.php">Daily Gift</a></li>
		<li><a href="<?php url(); ?>pokedex.php">PokeDex</a></li>
		<li><a href="<?php url(); ?>message.php">Message</a></li>
		<li><a href="<?php url(); ?>profile.php?user=<?php echo $user->username; ?>">My Profile</a></li>
		<li><a href="<?php url(); ?>login.php?Logout">Logout</a></li>
	</ul>
	<ul id="menu2">
		<li><a href="javascript: void(0);" onclick="expandMenu2(document.getElementById('menu2-2'));">Stat Builders</a></li>
		<li><a href="<?php url(); ?>promo.php">Promo</a></li>
		<li><a href="javascript: void(0);" onclick="expandMenu2(document.getElementById('menu2-2-2'));">Market</a></li>
		<li><a href="<?php url(); ?>buy.php">Buy Pokemon</a></li>
		<li><a href="<?php url(); ?>sell.php">Sell Pokemon</a></li>
		<li><a href="<?php url(); ?>trade.php">Trade</a></li>
		<li><a href="<?php url(); ?>completed_trade.php">Complete Trade</a></li>
		<li><a href="<?php url(); ?>send_cash.php">Send Money</a></li>
	</ul>
	<ul id="menu3">
		<li><a href="<?php url(); ?>pokemonranks.php">Pokemon Ranks</a></li>
		<li><a href="<?php url(); ?>coinrank.php">Coin Ranks</a></li>
		<li><a href="<?php url(); ?>moneyrank.php">Money Ranks</a></li>
		<li><a href="<?php url(); ?>trainerrank.php">Trainer Ranks</a></li>
		<li><a href="<?php url(); ?>maprankings.php">Map Ranks</a></li>
		<li><a href="<?php url(); ?>minigameranks.php">Mini-Game Ranks</a></li>
	</ul>
	<ul id="menu4">
		<li><a href="<?php url(); ?>battle.php">Trainer Battles</a></li>
		<li><a href="<?php url(); ?>npc.php">NPCs</a></li>
		<li><a href="<?php url(); ?>tower.php">Towers</a></li>
		<li><a href="<?php url(); ?>world.php">Worlds</a></li>
	</ul>
	<?php if($user->mod == "1" || $user->adm == 1){  ?>
	<ul id="menu5">
		<?php if($user->adm == 1){?>
		<li><a href="javascript: void(0);" onclick="expandMenu2(document.getElementById('menu-5-a'));">Admin Panel</a></li>
		<?php } 
		if($user->mod == 1){?>
		<li><a href="javascript: void(0);" onclick="expandMenu2(document.getElementById('menu-5-m'));">Mod Panel</a></li>
		<?php } ?>
	</ul>
	<?php }?>
	<ul id="menu6">
		<li><a href="<?php url(); ?>bet.php">Betting</a></li>
		<li><a href="<?php url(); ?>capatcha_minigame.php">Captcha Game</a></li>
		<li><a href="<?php url(); ?>mine.php">The Mines(New)</a></li>
		<li><a href="<?php url(); ?>mine_rewards.php">Mine Rewards</a></li>
		<li><a href="<?php url(); ?>slots.php">Slots</a></li>
		<li><a href="<?php url(); ?>scramble.php">Pokemon Scramble</a></li>
		<li><a href="javascript: void(0);" onclick="expandMenu2(document.getElementById('menu-6-1'));">Coin Area</a></li>
	</ul>
	<ul id="menu8">
		<li><a href="<?php url(); ?>testmap.php?MapArea=1">Map 1</a></li>
		<li><a href="<?php url(); ?>testmap.php?MapArea=2">Map 2</a></li>
		<li><a href="<?php url(); ?>testmap.php?MapArea=3">Map 3</a></li>
	</ul>
	<ul id="menu9">
		<li><a href="<?php url(); ?>get_quest.php">Get Quest</a></li>
		<li><a href="<?php url(); ?>complete_quest.php">Complete Quest</a></li>
		<li><a href="<?php url(); ?>quest_prizes.php">Quest Rewards</a></li>
	</ul>
	<ul id="menu7">
		<li><a href="<?php url(); ?>online.php">Online Users</a></li>
		<li><a href="<?php url(); ?>search.php">Search Users</a></li>
		<li><a href="<?php url(); ?>staff_list.php">Staff List</a></li>
		<li><a href="<?php url(); ?>rarity.php">Rarity List</a></li>
		<li><a href="http://pokemoncrpg.com/chats/blab60/">Chat(New)</a></li>
		<li><a href="<?php url(); ?>forum/" target="_blank">Forums</a></li>
		<li><a href="<?php url(); ?>crpglight/" target="_blank">Light Version(beta)</a></li>
		<li><a href="<?php url(); ?>donations.php" target="_blank">Donate!(For prizes)</a></li>

	</ul>
	<?php } ?>
</div>
<div id="hiddenmenus2">
	<?php if(isset($_SESSION["user"])){ ?>
	<ul id="menu1-2">
		<li><a href="<?php url(); ?>open_box.php">Your Box</a></li>
		<li><a href="<?php url(); ?>release.php">Release Pokemon</a></li>
		<li><a href="<?php url(); ?>nickname.php">Nickname Pokemon</a></li>
		<li><a href="<?php url(); ?>attach_items.php">Attach Items</a></li>
		<li><a href="<?php url(); ?>random_swap.php">Random Swap</a></li>
	</ul>
	<ul id="menu2-2">
		<li><a href="<?php url(); ?>stat_shop.php">Stat Shop</a></li>
		<li><a href="<?php url(); ?>#">Use HP Up</a></li>
		<li><a href="<?php url(); ?>#">Use Attack Up</a></li>
		<li><a href="<?php url(); ?>#">Use Defense Up</a></li>
		<li><a href="<?php url(); ?>#">Use EXP Up</a></li>
		<li><a href="<?php url(); ?>#">Use EXP Elixir</a></li>
	</ul>
	<ul id="menu2-2-2">
		<li><a href="<?php url(); ?>marketplace.php">Market</a></li>
		<li><a href="<?php url(); ?>pokemon_shop.php">Pokemon Shop</a></li>
		<li><a href="<?php url(); ?>minigame_shop.php">Minigame Shop</a></li>
		<li><a href="<?php url(); ?>pokeball_shop.php">PokeBall Shop</a></li>
		<li><a href="<?php url(); ?>evolution_shop.php">Evolution Shop</a></li>
		<li><a href="<?php url(); ?>statplace.php">Use Stat Items</a></li>
	</ul>
	<?php if($user->adm == 1){ ?>
	<ul id="menu-5-a">
		<li><a href="javascript: void(0);" onclick="expandMenu3(document.getElementById('menu-5-1'));">Adders</a></li>
		<li><a href="javascript: void(0);" onclick="expandMenu3(document.getElementById('menu-5-2'));">Makers</a></li>
		<li><a href="javascript: void(0);" onclick="expandMenu3(document.getElementById('menu-5-3'));">Generators</a></li>
		<li><a href="<?php url(); ?>acp.php?ban">Ban Member</a></li>
		<li><a href="<?php url(); ?>acp.php?lift-ban">Unban Member</a></li>
		<li><a href="<?php url(); ?>acp.php?approve">Approve Members</a></li>
	</ul>
	<?php } ?>
	<?php if($user->mod == 1){ ?>
	<ul id="menu-5-m">
		<li><a href="javascript: void(0);" onclick="expandMenu3(document.getElementById('menu-5-1-m'));">Generators</a></li>
		<li><a href="<?php url(); ?>mcp.php?ban">Ban Member</a></li>
		<li><a href="<?php url(); ?>mcp.php?lift-ban">Unban Member</a></li>
		<li><a href="<?php url(); ?>mcp.php?approve">Approve Members</a></li>
	</ul>
	<?php } ?>
	<ul id="menu-6-1">
		<li><a href="<?php url(); ?>5050.php">50/50(Beta)</a></li>
		<li><a href="<?php url(); ?>send_coins.php">Send Coins</a></li>
		<li><a href="<?php url(); ?>coin_buyer.php">Buy Coins</a></li>
	</ul>
	<?php } ?>
</div>
<div id="hiddenmenus3">
	<?php if($user->adm == 1){ ?>
	<ul id="menu-5-1">
		<li><a href="<?php url(); ?>acp.php?pokemon-adder">Pokemon Adder</a></li>
		<li><a href="<?php url(); ?>acp.php?npc-adder">NPC Adder</a></li>
		<li><a href="<?php url(); ?>acp.php?tower-adder">Tower Adder</a></li>
		<li><a href="<?php url(); ?>acp.php?world-adder">World Adder</a></li>
	</ul>
	<ul id="menu-5-2">
		<li><a href="<?php url(); ?>acp.php?pokemon-maker">Pokemon Maker</a></li>
		<li><a href="<?php url(); ?>acp.php?npc-maker">NPC Maker</a></li>
		<li><a href="<?php url(); ?>acp.php?tower-maker">Tower Maker</a></li>
		<li><a href="<?php url(); ?>acp.php?world-maker">World Maker</a></li>
	</ul>
	<ul id="menu-5-3">
		<li><a href="<?php url(); ?>acp.php?npc-gen">NPC Generator</a></li>
		<li><a href="<?php url(); ?>acp.php?tower-gen">Tower Generator</a></li>
		<li><a href="<?php url(); ?>acp.php?world-gen">World Generator</a></li>
	</ul>
	<?php } ?>
	<?php if($user->mod == 1){?>
	<ul id="menu-5-1-m">
		<li><a href="<?php url(); ?>mcp.php?npc-gen">NPC Generator</a></li>
		<li><a href="<?php url(); ?>mcp.php?tower-gen">Tower Generator</a></li>
		<li><a href="<?php url(); ?>mcp.php?world-gen">World Generator</a></li>
	</ul>
	<?php } ?>
</div>