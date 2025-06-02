// Navigation mobile et dropdowns - VERSION ULTRA-CORRIGÉE
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Navigation mobile ultra-corrigée initialisée');

    // Configuration mobile
    const MOBILE_BREAKPOINT = 768;
    let isInitialized = false;

    function isMobile() {
        return window.innerWidth < MOBILE_BREAKPOINT;
    }

    function initNavigation() {
        if (isInitialized) return;
        
        // 1. CORRECTION MENU HAMBURGER MOBILE
        const hamburgerBtn = document.querySelector('[\\@click*="open"]');
        const mobileMenu = document.querySelector('.sm\\:hidden, .md\\:hidden');
        
        if (hamburgerBtn && mobileMenu) {
            console.log("✅ Menu hamburger détecté");
            
            // Force la fermeture au chargement
            if (isMobile()) {
                const nav = hamburgerBtn.closest('nav');
                if (nav && window.Alpine && Alpine.$data(nav)) {
                    Alpine.$data(nav).open = false;
                }
            }
        }

        // 2. CORRECTION DROPDOWNS DESKTOP/MOBILE
        const dropdownTriggers = document.querySelectorAll('button[aria-haspopup], button[\\@click*="dropdownOpen"], [x-data*="open"] button');
        
        dropdownTriggers.forEach((trigger, index) => {
            console.log(`🎯 Dropdown ${index + 1} configuré`);
            
            // Amélioration mobile
            if (isMobile()) {
                trigger.addEventListener('touchstart', function(e) {
                    e.preventDefault();
                    this.click();
                }, { passive: false });
            }
            
            // Fermeture automatique après sélection
            const parentDropdown = trigger.closest('[x-data*="open"], .relative');
            if (parentDropdown) {
                const dropdownLinks = parentDropdown.querySelectorAll('a:not(button)');
                dropdownLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        // Fermer le dropdown après un court délai
                        setTimeout(() => {
                            if (window.Alpine) {
                                const alpineData = Alpine.$data(parentDropdown);
                                if (alpineData && alpineData.open !== undefined) {
                                    alpineData.open = false;
                                }
                                if (alpineData && alpineData.dropdownOpen !== undefined) {
                                    alpineData.dropdownOpen = false;
                                }
                            }
                        }, 100);
                    });
                });
            }
        });

        // 3. FERMETURE EN CLIQUANT À L'EXTÉRIEUR
        document.addEventListener('click', function(event) {
            const isInsideDropdown = event.target.closest('[x-data*="open"], .relative');
            const isDropdownTrigger = event.target.closest('button[aria-haspopup], button[\\@click*="open"]');
            
            if (!isInsideDropdown && !isDropdownTrigger && window.Alpine) {
                // Fermer tous les dropdowns
                const allDropdowns = document.querySelectorAll('[x-data*="open"]');
                allDropdowns.forEach(dropdown => {
                    const alpineData = Alpine.$data(dropdown);
                    if (alpineData) {
                        if (alpineData.open !== undefined) alpineData.open = false;
                        if (alpineData.dropdownOpen !== undefined) alpineData.dropdownOpen = false;
                        if (alpineData.activeDropdown !== undefined) alpineData.activeDropdown = null;
                    }
                });
            }
        });

        // 4. FERMETURE AVEC ESCAPE
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape' && window.Alpine) {
                const allDropdowns = document.querySelectorAll('[x-data*="open"]');
                allDropdowns.forEach(dropdown => {
                    const alpineData = Alpine.$data(dropdown);
                    if (alpineData) {
                        if (alpineData.open !== undefined) alpineData.open = false;
                        if (alpineData.dropdownOpen !== undefined) alpineData.dropdownOpen = false;
                    }
                });
            }
        });

        // 5. GESTION RESPONSIVE
        window.addEventListener('resize', function() {
            // Fermer le menu mobile si on passe en desktop
            if (window.innerWidth >= MOBILE_BREAKPOINT && window.Alpine) {
                const navs = document.querySelectorAll('nav[x-data*="open"]');
                navs.forEach(nav => {
                    const navData = Alpine.$data(nav);
                    if (navData && navData.open) {
                        navData.open = false;
                        navData.activeDropdown = null;
                    }
                });
                
                // Restaurer le scroll
                document.body.style.overflow = '';
            }
        });

        isInitialized = true;
        console.log("✅ Navigation mobile complètement initialisée !");
    }

    // Initialisation différée pour s'assurer qu'Alpine.js est chargé
    if (window.Alpine) {
        initNavigation();
    } else {
        // Attendre qu'Alpine soit disponible
        let attempts = 0;
        const checkAlpine = setInterval(() => {
            attempts++;
            if (window.Alpine) {
                clearInterval(checkAlpine);
                initNavigation();
            } else if (attempts > 50) { // 5 secondes max
                clearInterval(checkAlpine);
                console.warn('⚠️ Alpine.js non détecté, initialisation basique');
                initBasicNavigation();
            }
        }, 100);
    }

    // Fallback sans Alpine.js
    function initBasicNavigation() {
        const hamburgerBtns = document.querySelectorAll('button[aria-label*="menu"], .hamburger, [data-mobile-menu]');
        const mobileMenus = document.querySelectorAll('.mobile-menu, .sm\\:hidden');
        
        hamburgerBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                mobileMenus.forEach(menu => {
                    menu.classList.toggle('hidden');
                    menu.classList.toggle('block');
                });
            });
        });
        
        console.log('🔧 Navigation basique initialisée');
    }

    // Fonctions globales d'aide
    window.closeAllDropdowns = function() {
        if (!window.Alpine) return;
        const dropdowns = document.querySelectorAll('[x-data*="open"]');
        dropdowns.forEach(dropdown => {
            const alpineData = Alpine.$data(dropdown);
            if (alpineData) {
                if (alpineData.open !== undefined) alpineData.open = false;
                if (alpineData.dropdownOpen !== undefined) alpineData.dropdownOpen = false;
                if (alpineData.activeDropdown !== undefined) alpineData.activeDropdown = null;
            }
        });
    };

    window.closeMobileMenu = function() {
        if (!window.Alpine) return;
        const navs = document.querySelectorAll('nav[x-data*="open"]');
        navs.forEach(nav => {
            const navData = Alpine.$data(nav);
            if (navData) {
                navData.open = false;
                navData.activeDropdown = null;
            }
        });
        document.body.style.overflow = '';
    };

    console.log('✅ Script de navigation mobile ultra-corrigé chargé');
});

// Fonction d'aide pour le debug
window.debugNavigation = function() {
    console.log('🔍 DEBUG NAVIGATION:');
    console.log('- Alpine.js:', window.Alpine ? '✅' : '❌');
    console.log('- Largeur écran:', window.innerWidth);
    console.log('- Mode mobile:', window.innerWidth < 768 ? '✅' : '❌');
    
    if (window.Alpine) {
        const dropdowns = document.querySelectorAll('[x-data*="open"]');
        console.log(`- Dropdowns trouvés: ${dropdowns.length}`);
        
        dropdowns.forEach((dropdown, i) => {
            const data = Alpine.$data(dropdown);
            console.log(`  Dropdown ${i + 1}:`, data);
        });
    }
};
