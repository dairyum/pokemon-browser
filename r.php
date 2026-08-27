<form action="register.php" method="POST" class="register-card-wrapper">
    <input type="hidden" name="action" value="Registration">
    
    <!-- Row 1: Account Credentials -->
    <div class="form-grid-row">
        <div class="form-field-group">
            <label class="form-label"><i class="fa-solid fa-user"></i> Trainer Username:</label>
            <input type="text" name="username" placeholder="Choose your username" required autofocus>
        </div>
        <div class="form-field-group">
            <label class="form-label"><i class="fa-solid fa-envelope"></i> Email Address:</label>
            <input type="email" name="email" placeholder="trainer@example.com" required>
        </div>
    </div>

    <!-- Row 2: Password & Confirmation -->
    <div class="form-grid-row">
        <div class="form-field-group">
            <label class="form-label"><i class="fa-solid fa-lock"></i> Password:</label>
            <input type="password" name="pass" placeholder="Min. 6 characters" required>
        </div>
        <div class="form-field-group">
            <label class="form-label"><i class="fa-solid fa-shield-halved"></i> Confirm Password:</label>
            <input type="password" name="cpass" placeholder="Re-enter password" required>
        </div>
    </div>

    <!-- Row 3: Gender Selection -->
    <div class="form-field-group" style="margin-bottom: 16px;">
        <label class="form-label"><i class="fa-solid fa-venus-mars"></i> Trainer Gender:</label>
        <select name="gender">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
    </div>

    <!-- Row 4: Interactive Character & Starter Selection with Live Previews -->
    <div class="character-picker-grid">
        <!-- Avatar Selection -->
        <div class="preview-selection-card">
            <span class="sc-badge" style="font-size: 11px; margin-bottom: 6px;"><i class="fa-solid fa-user-astronaut"></i> Trainer Avatar</span>
            <div class="preview-image-box">
                <img id="avatarSwap" src="images/avatars/0.png" alt="Avatar Preview" style="border-radius: 50%;">
            </div>
            <label class="form-label" style="font-size: 11px; margin-bottom: 4px;">Select Appearance:</label>
            <select name="avatar" id="avatar" onchange="swapAvatar()" style="width: 100%;">
                <?php include 'include/avatar.php'; ?>
            </select>
        </div>

        <!-- Starter Pokemon Selection -->
        <div class="preview-selection-card">
            <span class="sc-badge" style="background: linear-gradient(135deg, #059669, #10b981); font-size: 11px; margin-bottom: 6px;"><i class="fa-solid fa-paw"></i> Starter Pokémon</span>
            <div class="preview-image-box">
                <img id="starterSwap" src="images/Pokemon/Normal/Bulbasaur.png" alt="Starter Preview">
            </div>
            <label class="form-label" style="font-size: 11px; margin-bottom: 4px;">Choose Partner:</label>
            <select name="starter" id="starter" onchange="swapStarter()" style="width: 100%;">
                <option value="Bulbasaur">Bulbasaur (Grass/Poison)</option>
                <option value="Charmander">Charmander (Fire)</option>
                <option value="Squirtle">Squirtle (Water)</option>
                <option value="Chikorita">Chikorita (Grass)</option>
                <option value="Cyndaquil">Cyndaquil (Fire)</option>
                <option value="Totodile">Totodile (Water)</option>
                <option value="Treecko">Treecko (Grass)</option>
                <option value="Torchic">Torchic (Fire)</option>
                <option value="Mudkip">Mudkip (Water/Ground)</option>
                <option value="Turtwig">Turtwig (Grass)</option>
                <option value="Chimchar">Chimchar (Fire)</option>
                <option value="Piplup">Piplup (Water)</option>
                <option value="Snivy">Snivy (Grass)</option>
                <option value="Tepig">Tepig (Fire)</option>
                <option value="Oshawott">Oshawott (Water)</option>
            </select>
        </div>
    </div>

    <!-- Row 5: Captcha / Human Verification -->
    <div style="background: rgba(10, 15, 29, 0.5); border: 1px solid var(--border-subtle); border-radius: var(--radius-md); padding: 14px; margin-bottom: 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 14px;">
        <div style="display: flex; align-items: center; gap: 10px;">
            <img src="captcha/securimage_show.php?sid=<?php echo md5(uniqid((string)time())); ?>" id="captchaImg" style="border-radius: 6px; border: 1px solid rgba(255,255,255,0.1);" alt="Security Code">
            <button type="button" onclick="document.getElementById('captchaImg').src='captcha/securimage_show.php?sid=' + Math.random();" class="button" style="padding: 4px 8px; font-size: 11px; min-height: 28px; background: rgba(255,255,255,0.1) !important;" title="Reload Captcha">
                <i class="fa-solid fa-arrows-rotate"></i>
            </button>
        </div>
        <div style="flex: 1; min-width: 140px;">
            <input type="text" name="code" placeholder="Enter security code" style="width: 100%; box-sizing: border-box;" required>
        </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="button btn-cta-primary" style="width: 100%; padding: 14px; font-size: 15px;">
        <i class="fa-solid fa-user-plus"></i> Create Trainer Account
    </button>
    <p style="text-align: center; font-size: 12px; color: var(--text-muted); margin-top: 14px;">
        Already have an account? <a href="login.php" style="color: #60a5fa; font-weight: 600;">Sign in here</a>
    </p>
</form>