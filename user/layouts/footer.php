    <!-- Floating Mobile Bottom Navigation Dock -->
    <nav class="mobile-bottom-nav">
        <a href="../user/dashboard.php" class="mobile-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'dashboard.php') echo 'active'; ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
        <a href="../user/wire-transfer.php" class="mobile-nav-item <?php if(in_array(basename($_SERVER['PHP_SELF']), ['wire-transfer.php', 'domestic-transfer.php', 'wire-transaction.php', 'domestic-transaction.php'])) echo 'active'; ?>">
            <i class="fas fa-exchange-alt"></i>
            <span>Transfer</span>
        </a>
        <a href="../user/deposit.php" class="mobile-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'deposit.php') echo 'active'; ?>">
            <i class="fas fa-wallet"></i>
            <span>Deposit</span>
        </a>
        <a href="../user/card.php" class="mobile-nav-item <?php if(basename($_SERVER['PHP_SELF']) == 'card.php') echo 'active'; ?>">
            <i class="fas fa-credit-card"></i>
            <span>Card</span>
        </a>
        <a href="../user/profile.php" class="mobile-nav-item <?php if(in_array(basename($_SERVER['PHP_SELF']), ['profile.php', 'edit-profile.php', 'account-manager.php'])) echo 'active'; ?>">
            <i class="fas fa-user"></i>
            <span>Profile</span>
        </a>
    </nav>

    <!-- Core Scripts -->
    <script src="../assets/js/libs/jquery-3.1.1.min.js"></script>
    <script src="../bootstrap/js/popper.min.js"></script>
    <script src="../bootstrap/js/bootstrap.min.js"></script>
    <script src="../plugins/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../assets/js/app.js"></script>
    <script src="../assets/js/custom.js"></script>
    <script src="script.js"></script>

    <script>
        $(document).ready(function() {
            try {
                if (typeof App !== 'undefined' && App.init) {
                    App.init();
                }
            } catch (err) {
                console.warn('App.init notice:', err);
            }
        });
    </script>

    <?php if(function_exists('support_plugin')) support_plugin(); ?>
    <?php if(function_exists('translator_script')) translator_script(); ?>
</body>
</html>
