<?php
$basePath = $basePath ?? "";
?>
<footer class="site-footer">
    <div class="container footer-container">
        <div class="footer-grid">
            <div class="footer-brand">
                <img src="<?php echo htmlspecialchars($basePath); ?>assets/images/logo.png" alt="Neighbour Donation System">
                <p>A community donation platform that helps useful items move from people who have them to people who need them.</p>
            </div>
            <div class="footer-col">
                <h3>Quick Links</h3>
                <a href="<?php echo htmlspecialchars($basePath); ?>index.php#home">Home</a>
                <a href="<?php echo htmlspecialchars($basePath); ?>index.php#about">About Us</a>
                <a href="<?php echo htmlspecialchars($basePath); ?>index.php#how-it-works">How It Works</a>
                <a href="<?php echo htmlspecialchars($basePath); ?>help-support.php">Help &amp; Support</a>
                <div class="footer-socials" aria-label="Social links">
                    <a href="https://www.instagram.com/neighbourdonationsystem" target="_blank" rel="noopener" aria-label="Instagram"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1"></circle></svg></a>
                    <a href="https://wa.me/91987654XXXX" target="_blank" rel="noopener" aria-label="WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11.6A8 8 0 0 1 8.2 18.7L4 20l1.4-4A8 8 0 1 1 20 11.6Z"></path><path d="M9 8.8c.2 2.8 2.4 5 5.2 5.2l1.4-1.4c.3-.3.7-.4 1.1-.2.6.2 1.2.4 1.8.5"></path></svg></a>
                    <a href="https://www.facebook.com/neighbourdonationsystem" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 8h2V4h-3a5 5 0 0 0-5 5v3H6v4h3v5h4v-5h3l1-4h-4V9a1 1 0 0 1 1-1Z"></path></svg></a>
                    <a href="https://www.youtube.com/@neighbourdonationsystem" target="_blank" rel="noopener" aria-label="YouTube"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M22 12s0-4-1-5c-.6-.7-1.3-.8-2.1-.9C15.8 4.8 12 4.8 12 4.8s-3.8 0-6.9.3C4.3 5.2 3.6 5.3 3 6c-1 1-1 6-1 6s0 4 1 5c.6.7 1.3.8 2.1.9 3.1.3 6.9.3 6.9.3s3.8 0 6.9-.3c.8-.1 1.5-.2 2.1-.9 1-1 1-5 1-5Z"></path><path d="m10 9 5 3-5 3Z"></path></svg></a>
                </div>
            </div>
            <div class="footer-col">
                <h3>Account</h3>
                <a href="<?php echo htmlspecialchars($basePath); ?>login.php">User Login</a>
                <a href="<?php echo htmlspecialchars($basePath); ?>register.php">Create Account</a>
                <a href="<?php echo htmlspecialchars($basePath); ?>admin/admin_login.php">Admin Login</a>
            </div>
            <div class="footer-col">
                <h3>Legal</h3>
                <a href="<?php echo htmlspecialchars($basePath); ?>terms.php">Terms &amp; Conditions</a>
                <a href="<?php echo htmlspecialchars($basePath); ?>privacy.php">Privacy Policy</a>
            </div>
        </div>
        <div class="footer-bottom">
            Copyright &copy; 2026 Neighbour Donation System. All rights reserved.
        </div>
    </div>
</footer>