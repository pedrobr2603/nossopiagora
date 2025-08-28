    </div>
    
    <!-- Footer -->
    <?php if (!isset($bodyClass) || $bodyClass !== 'auth-page'): ?>
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="brand-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M18.92 6.01C18.72 5.42 18.16 5 17.5 5H6.5C5.84 5 5.28 5.42 5.08 6.01L3 12V20C3 20.55 3.45 21 4 21H5C5.55 21 6 20.55 6 20V19H18V20C18 20.55 18.45 21 19 21H20C20.55 21 21 20.55 21 20V12L18.92 6.01ZM6.5 16C5.67 16 5 15.33 5 14.5S5.67 13 6.5 13 8 13.67 8 14.5 7.33 16 6.5 16ZM17.5 16C16.67 16 16 15.33 16 14.5S16.67 13 17.5 13 19 13.67 19 14.5 18.33 16 17.5 16ZM5.81 11L7.32 7H16.68L18.19 11H5.81Z"/>
                        </svg>
                    </div>
                    <span>CarConnect</span>
                </div>
                <div class="footer-links">
                    <a href="#" class="footer-link">About</a>
                    <a href="#" class="footer-link">Privacy</a>
                    <a href="#" class="footer-link">Terms</a>
                    <a href="#" class="footer-link">Contact</a>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> CarConnect. Built for car enthusiasts, by car enthusiasts.</p>
            </div>
        </div>
    </footer>
    <?php endif; ?>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script src="assets/js/main.js"></script>
    
    <?php if (isLoggedIn()): ?>
        <script src="assets/js/posts.js"></script>
    <?php endif; ?>
    
    <?php if (isset($bodyClass) && $bodyClass === 'auth-page'): ?>
        <script src="assets/js/auth.js"></script>
    <?php endif; ?>
    
    <?php if (isset($additionalScripts)): ?>
        <?= $additionalScripts ?>
    <?php endif; ?>
    
    <script>
        // Initialize Feather icons
        feather.replace();
    </script>
</body>
</html>
