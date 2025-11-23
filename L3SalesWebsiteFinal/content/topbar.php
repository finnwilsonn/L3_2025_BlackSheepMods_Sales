<div class="top">
    <!-- topbar menu with menu and profile -->
    <button id="menu-btn">
        <span class="material-symbols-sharp">menu</span>
    </button>
    
    <!-- show user name and role if logged in -->
      <?php if (isset($_SESSION['first_name']) && isset($_SESSION['role'])): ?>
        <div class="profile">
            <div class="info">
                <p>Hey, <b><?= htmlspecialchars($_SESSION['first_name']); ?></b></p>
                <small class="text-muted"><?= htmlspecialchars($_SESSION['role']); ?></small>
            </div>

            <div class="profile-photo"> 
                <img src="../images/logo.png" alt=""> 
            </div>

        </div>
    <?php endif; ?>
    
</div>

