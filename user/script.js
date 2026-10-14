/**
 * User Dashboard & Portal Core Interactions
 * FinTech Portal Script - Finca Unity Bank
 */

(function () {
    if (window.__portalScriptInit) return;
    window.__portalScriptInit = true;

    function initPortal() {
        // ======================================================================
        // 1. MOBILE & TABLET SIDEBAR DRAWER TOGGLE
        // ======================================================================
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('mobile-overlay');
        const closeBtn = document.getElementById('sidebar-close-btn');

        // All possible hamburger triggers across dashboard & inner pages
        const toggleButtons = document.querySelectorAll(
            '#mobile-menu-toggle, #dashboard-menu-toggle, .mobile-menu-toggle, .dashboard-menu-toggle, .mobile-only-toggle'
        );

        function openMobileDrawer() {
            if (sidebar) sidebar.classList.add('show-mobile');
            if (overlay) overlay.classList.add('active');
            toggleButtons.forEach(btn => btn.classList.add('active'));
            document.body.classList.add('drawer-open');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileDrawer() {
            if (sidebar) sidebar.classList.remove('show-mobile');
            if (overlay) overlay.classList.remove('active');
            toggleButtons.forEach(btn => btn.classList.remove('active'));
            document.body.classList.remove('drawer-open');
            document.body.style.overflow = '';
        }

        function toggleMobileDrawer() {
            if (!sidebar) return;
            if (sidebar.classList.contains('show-mobile')) {
                closeMobileDrawer();
            } else {
                openMobileDrawer();
            }
        }

        // Attach click listeners to all toggle buttons
        toggleButtons.forEach(btn => {
            btn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                toggleMobileDrawer();
            });
        });

        // Close button inside sidebar
        if (closeBtn) {
            closeBtn.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();
                closeMobileDrawer();
            });
        }

        // Click outside (blur overlay)
        if (overlay) {
            overlay.addEventListener('click', function (e) {
                e.preventDefault();
                closeMobileDrawer();
            });
        }

        // Escape key dismiss
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && sidebar && sidebar.classList.contains('show-mobile')) {
                closeMobileDrawer();
            }
        });

        // Close drawer automatically when a nav link (not accordion) is clicked on mobile/tablet
        if (sidebar) {
            sidebar.querySelectorAll('.menu-list a:not(.submenu-toggle)').forEach(link => {
                link.addEventListener('click', function () {
                    if (window.innerWidth <= 992) {
                        closeMobileDrawer();
                    }
                });
            });
        }

        // Reset if user rotates device or resizes past desktop breakpoint
        window.addEventListener('resize', function () {
            if (window.innerWidth > 992 && sidebar && sidebar.classList.contains('show-mobile')) {
                closeMobileDrawer();
            }
        });

        // ======================================================================
        // 2. SUBMENU ACCORDION TOGGLES
        // ======================================================================
        const submenuToggles = document.querySelectorAll('.submenu-toggle');
        submenuToggles.forEach(toggle => {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                const parent = this.closest('.has-submenu');
                if (!parent) return;

                const isOpen = parent.classList.contains('open');

                // Close all other open submenus for clean accordion behavior
                document.querySelectorAll('.has-submenu.open').forEach(item => {
                    if (item !== parent) {
                        item.classList.remove('open');
                    }
                });

                if (isOpen) {
                    parent.classList.remove('open');
                } else {
                    parent.classList.add('open');
                }
            });
        });

        // ======================================================================
        // 3. BALANCE PRIVACY TOGGLE
        // ======================================================================
        const balanceToggleBtn = document.getElementById('toggleBalanceVisibility');
        const balanceAmounts = document.querySelectorAll('.privacy-maskable');

        if (balanceToggleBtn) {
            const isHidden = localStorage.getItem('hide_balance_privacy') === 'true';
            if (isHidden) {
                applyBalancePrivacy(true);
            }

            balanceToggleBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const currentlyHidden = localStorage.getItem('hide_balance_privacy') === 'true';
                const nextState = !currentlyHidden;
                localStorage.setItem('hide_balance_privacy', nextState ? 'true' : 'false');
                applyBalancePrivacy(nextState);
            });
        }

        function applyBalancePrivacy(hide) {
            const icon = balanceToggleBtn ? balanceToggleBtn.querySelector('i') : null;
            balanceAmounts.forEach(el => {
                if (hide) {
                    if (!el.getAttribute('data-original-val')) {
                        el.setAttribute('data-original-val', el.textContent.trim());
                    }
                    el.textContent = '••••••••';
                } else {
                    const original = el.getAttribute('data-original-val');
                    if (original) {
                        el.textContent = original;
                    }
                }
            });

            if (icon) {
                if (hide) {
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            }
        }

        // ======================================================================
        // 4. INTERACTIVE CARD TILT SHEEN (DESKTOP)
        // ======================================================================
        const creditCard = document.querySelector('.credit-card');
        if (creditCard && window.innerWidth > 992) {
            creditCard.addEventListener('mousemove', function (e) {
                const rect = creditCard.getBoundingClientRect();
                const x = e.clientX - rect.left - (rect.width / 2);
                const y = e.clientY - rect.top - (rect.height / 2);
                const tiltX = (y / rect.height) * -12;
                const tiltY = (x / rect.width) * 12;
                creditCard.style.transform = `perspective(800px) rotateX(${tiltX}deg) rotateY(${tiltY}deg) translateY(-4px)`;
            });

            creditCard.addEventListener('mouseleave', function () {
                creditCard.style.transform = `perspective(800px) rotateX(0deg) rotateY(0deg) translateY(0px)`;
            });
        }
    }

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initPortal);
    } else {
        initPortal();
    }

    // ======================================================================
    // GLOBAL PORTAL UTILITIES
    // ======================================================================
    window.showPortalNotification = function (msg, type = 'info') {
        const notif = document.createElement('div');
        notif.className = `portal-toast-popup ${type}`;
        notif.innerHTML = `
            <i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-info-circle'}"></i>
            <span>${msg}</span>
        `;
        document.body.appendChild(notif);

        setTimeout(() => {
            notif.classList.add('show');
        }, 10);

        setTimeout(() => {
            notif.classList.remove('show');
            setTimeout(() => notif.remove(), 300);
        }, 3200);
    };

    window.copyAccountNumber = function (accNo) {
        if (!accNo) return;
        navigator.clipboard.writeText(accNo).then(() => {
            window.showPortalNotification('Account number copied to clipboard: ' + accNo, 'success');
        }).catch(() => {
            const input = document.createElement('input');
            input.value = accNo;
            document.body.appendChild(input);
            input.select();
            document.execCommand('copy');
            document.body.removeChild(input);
            window.showPortalNotification('Account number copied to clipboard: ' + accNo, 'success');
        });
    };
})();