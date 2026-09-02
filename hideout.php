<?php
require_once "include/top_header.php";

$has_access = ($rank2 === 4 || $hideout === 1);
?>

<li class="header">
    <div class="content-header-title">
        <span class="ch-icon"><i class="fa-solid fa-user-secret"></i></span>
        <span>Team Rocket Secret Hideout</span>
    </div>
    <span class="ch-badge">Underground Facility</span>
</li>

<li class="main">
    <div style="max-width: 800px; margin: 20px auto;">
        <?php if ($has_access): ?>
            <!-- Access Granted: Team Rocket Hub -->
            <div style="background: radial-gradient(circle at 50% 20%, rgba(220, 38, 38, 0.15) 0%, rgba(14, 20, 34, 0.8) 100%); border: 1px solid rgba(239, 68, 68, 0.35); border-radius: var(--radius-lg); padding: 28px; box-shadow: 0 8px 32px rgba(0,0,0,0.5); text-align: center; margin-bottom: 24px;">
                <div style="display: inline-flex; align-items: center; justify-content: center; width: 72px; height: 72px; background: rgba(239, 68, 68, 0.15); border: 2px solid #ef4444; border-radius: 50%; margin-bottom: 14px;">
                    <i class="fa-solid fa-user-secret" style="font-size: 36px; color: #ef4444;"></i>
                </div>
                <h2 style="color: #fff; font-size: 22px; margin: 0 0 8px; font-family: var(--font-heading);">
                    Welcome to the Team Rocket Underground
                </h2>
                <p style="color: var(--text-muted); font-size: 14px; max-width: 550px; margin: 0 auto 16px;">
                    You have unlocked full clearance to Team Rocket's covert laboratory, experimental enhancement machines, and black market services.
                </p>

                <?php if ($rank2 === 4): ?>
                    <span style="display: inline-flex; align-items: center; gap: 6px; background: rgba(239, 68, 68, 0.25); color: #fca5a5; border: 1px solid #ef4444; padding: 4px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; margin-bottom: 10px;">
                        <i class="fa-solid fa-shield"></i> Administrator Master Key Active
                    </span>
                <?php endif; ?>
            </div>

            <!-- Hideout Services Grid -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px;">
                <!-- Golden Machine Card -->
                <div style="background: rgba(20, 29, 48, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 20px; display: flex; flex-direction: column; align-items: center; text-align: center; transition: all 0.2s ease;">
                    <div style="width: 56px; height: 56px; border-radius: var(--radius-sm); background: rgba(245, 158, 11, 0.15); display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <i class="fa-solid fa-gears" style="font-size: 26px; color: #f59e0b;"></i>
                    </div>
                    <h3 style="color: #fff; font-size: 16px; margin: 0 0 6px;">Golden Machine</h3>
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
                        Harness experimental technology to mutate your Pokémon into ultra-rare Golden forms with superior battle statistics.
                    </p>
                    <a href="machine.php" class="button" style="width: 100%; box-sizing: border-box; background: linear-gradient(135deg, #f59e0b, #d97706) !important;">
                        <i class="fa-solid fa-atom"></i> Enter Golden Machine
                    </a>
                </div>

                <!-- Random Swap Card -->
                <div style="background: rgba(20, 29, 48, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 20px; display: flex; flex-direction: column; align-items: center; text-align: center; transition: all 0.2s ease;">
                    <div style="width: 56px; height: 56px; border-radius: var(--radius-sm); background: rgba(59, 130, 246, 0.15); display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <i class="fa-solid fa-shuffle" style="font-size: 26px; color: #3b82f6;"></i>
                    </div>
                    <h3 style="color: #fff; font-size: 16px; margin: 0 0 6px;">Random Swap Lab</h3>
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
                        Trade in a Pokémon for a chance to receive rare Shiny, Golden, or Red variant Pokémon directly from the test chambers.
                    </p>
                    <a href="swap.php" class="button" style="width: 100%; box-sizing: border-box; background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;">
                        <i class="fa-solid fa-repeat"></i> Access Swap Lab
                    </a>
                </div>

                <!-- Team Rocket Grunt Sparring Arena -->
                <div style="background: rgba(20, 29, 48, 0.7); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 20px; display: flex; flex-direction: column; align-items: center; text-align: center; transition: all 0.2s ease;">
                    <div style="width: 56px; height: 56px; border-radius: var(--radius-sm); background: rgba(239, 68, 68, 0.15); display: flex; align-items: center; justify-content: center; margin-bottom: 12px;">
                        <i class="fa-solid fa-swords" style="font-size: 26px; color: #ef4444;"></i>
                    </div>
                    <h3 style="color: #fff; font-size: 16px; margin: 0 0 6px;">Sparring Arena</h3>
                    <p style="color: var(--text-muted); font-size: 13px; line-height: 1.5; margin-bottom: 16px; flex-grow: 1;">
                        Challenge Team Rocket Grunts to live combat duels to test your competitive squad and earn in-game experience and cash.
                    </p>
                    <a href="battle.php?type=team&id=1&restart=1" class="button" style="width: 100%; box-sizing: border-box; background: linear-gradient(135deg, #ef4444, #b91c1c) !important;">
                        <i class="fa-solid fa-bolt"></i> Battle Grunt
                    </a>
                </div>
            </div>

        <?php else: ?>
            <!-- Access Denied: Team Rocket Grunt Challenge -->
            <div style="background: rgba(14, 20, 34, 0.85); border: 1px solid rgba(239, 68, 68, 0.35); border-radius: var(--radius-lg); padding: 32px 24px; text-align: center; box-shadow: 0 12px 36px rgba(0,0,0,0.6);">
                <div style="width: 110px; height: 110px; margin: 0 auto 18px; border-radius: 50%; overflow: hidden; border: 3px solid #ef4444; box-shadow: 0 0 20px rgba(239, 68, 68, 0.35); display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.4);">
                    <img src="images/avatars/5.png" alt="Team Rocket Grunt" style="max-width: 100%; max-height: 100%;" onerror="this.src='images/avatars/0.png';">
                </div>
                <h2 style="color: #ef4444; font-size: 22px; margin: 0 0 10px; font-family: var(--font-heading);">
                    <i class="fa-solid fa-hand"></i> Halt! Restricted Access
                </h2>
                <p style="color: var(--text-main); font-size: 15px; max-width: 520px; margin: 0 auto 12px; font-weight: 500;">
                    "You found the secret entrance to the Team Rocket Hideout! But nobody enters our underground facility without proving their strength."
                </p>
                <p style="color: var(--text-muted); font-size: 13px; max-width: 500px; margin: 0 auto 24px;">
                    Defeat the Team Rocket Grunt in a full Pokémon battle to unlock permanent access to the Golden Machine, Random Swap Lab, and black market features.
                </p>
                <a href="battle.php?type=team&id=1&restart=1" class="button" style="display: inline-flex; align-items: center; gap: 8px; background: linear-gradient(135deg, #ef4444, #b91c1c) !important; padding: 14px 32px; font-size: 15px; font-weight: 700; box-shadow: 0 4px 18px rgba(239, 68, 68, 0.4);">
                    <i class="fa-solid fa-swords"></i> Challenge Team Rocket Grunt!
                </a>
            </div>
        <?php endif; ?>
    </div>
</li>

<?php include "include/footer.php"; ?>