<?php
$basePath = $basePath ?? "";
$activePage = $activePage ?? "";
?>
<header class="site-header">
    <div class="header-container navbar">
        <a class="site-brand" href="<?php echo htmlspecialchars($basePath); ?>index.php" aria-label="Neighbour Donation System home">
            <img src="<?php echo htmlspecialchars($basePath); ?>assets/images/logo.png" alt="Neighbour Donation System">
        </a>

        <button class="site-menu-toggle" type="button" aria-label="Toggle navigation menu" aria-expanded="false">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <div class="site-menu-panel">
            <nav class="site-nav-links" aria-label="Main navigation">
                <a class="<?php echo $activePage === 'home' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($basePath); ?>index.php#home">Home</a>
                <a class="<?php echo $activePage === 'about' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($basePath); ?>index.php#about">About Us</a>
                <a class="<?php echo $activePage === 'how' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($basePath); ?>index.php#how-it-works">How It Works</a>
                <a class="<?php echo $activePage === 'get-involved' ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($basePath); ?>index.php#get-involved">Get Involved</a>
            </nav>

            <div class="site-nav-actions">
                <a class="nav-btn nav-btn-secondary" href="<?php echo htmlspecialchars($basePath); ?>login.php">Login</a>
                <a class="nav-btn nav-btn-primary" href="<?php echo htmlspecialchars($basePath); ?>register.php">Register</a>
            </div>
        </div>
    </div>
</header>