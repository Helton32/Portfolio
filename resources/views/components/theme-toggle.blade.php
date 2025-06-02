<!-- Bouton de basculement du thème -->
<button id="theme-toggle" class="theme-toggle group" title="Basculer le mode sombre">
    <svg class="w-6 h-6 text-white transition-transform duration-300 group-hover:rotate-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <!-- Icône soleil (mode clair) -->
        <path id="sun-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" class="block dark:hidden"></path>
        <!-- Icône lune (mode sombre) -->
        <path id="moon-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" class="hidden dark:block"></path>
    </svg>
</button>

<!-- Modal de découverte du mode sombre -->
<div id="dark-mode-discovery" class="discovery-modal hidden">
    <div class="discovery-content modal-enter">
        <!-- Particules décoratives -->
        <div class="absolute top-4 left-4 w-2 h-2 bg-blue-400 rounded-full sparkle"></div>
        <div class="absolute top-8 right-6 w-1 h-1 bg-purple-400 rounded-full sparkle"></div>
        <div class="absolute bottom-8 left-8 w-1.5 h-1.5 bg-blue-300 rounded-full sparkle"></div>
        <div class="absolute bottom-4 right-4 w-2 h-2 bg-purple-300 rounded-full sparkle"></div>
        
        <div class="text-center relative z-10">
            <!-- Icône principale -->
            <div class="mx-auto mb-6 w-20 h-20 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center animate-pulse-slow">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                </svg>
            </div>
            
            <!-- Titre -->
            <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                🌙 Découvrez le Mode Sombre !
            </h3>
            
            <!-- Description -->
            <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                Activez le mode sombre pour une expérience plus confortable, 
                surtout le soir. Idéal pour protéger vos yeux et économiser votre batterie !
            </p>
            
            <!-- Aperçu du mode sombre -->
            <div class="dark-mode-preview p-4 mb-6 text-left">
                <div class="text-gray-100 text-sm mb-2">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-semibold">Portfolio Halick</span>
                        <div class="flex space-x-1">
                            <div class="w-2 h-2 bg-red-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-yellow-400 rounded-full"></div>
                            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                        </div>
                    </div>
                    <div class="h-px bg-gray-600 mb-3"></div>
                    <div class="space-y-2">
                        <div class="h-2 bg-blue-400 rounded w-3/4"></div>
                        <div class="h-2 bg-gray-500 rounded w-1/2"></div>
                        <div class="h-2 bg-purple-400 rounded w-2/3"></div>
                    </div>
                </div>
            </div>
            
            <!-- Avantages -->
            <div class="grid grid-cols-2 gap-4 mb-6 text-sm">
                <div class="text-center">
                    <div class="text-2xl mb-1">👁️</div>
                    <div class="text-gray-600 dark:text-gray-300">Protège les yeux</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-1">🔋</div>
                    <div class="text-gray-600 dark:text-gray-300">Économise la batterie</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-1">🌃</div>
                    <div class="text-gray-600 dark:text-gray-300">Parfait le soir</div>
                </div>
                <div class="text-center">
                    <div class="text-2xl mb-1">✨</div>
                    <div class="text-gray-600 dark:text-gray-300">Design moderne</div>
                </div>
            </div>
            
            <!-- Boutons -->
            <div class="flex flex-col sm:flex-row gap-3">
                <button id="enable-dark-mode" class="flex-1 bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-6 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-300 transform hover:scale-105">
                    🌙 Activer le Mode Sombre
                </button>
                <button id="close-discovery" class="flex-1 bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 py-3 px-6 rounded-lg font-semibold hover:bg-gray-300 dark:hover:bg-gray-600 transition duration-300">
                    Plus tard
                </button>
            </div>
            
            <!-- Note -->
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-4">
                💡 Vous pouvez changer de mode à tout moment avec le bouton en haut à droite
            </p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('theme-toggle');
    const discoveryModal = document.getElementById('dark-mode-discovery');
    const enableDarkBtn = document.getElementById('enable-dark-mode');
    const closeDiscoveryBtn = document.getElementById('close-discovery');
    const sunIcon = document.getElementById('sun-icon');
    const moonIcon = document.getElementById('moon-icon');
    
    // Vérifier le thème actuel
    const currentTheme = localStorage.getItem('theme') || 'light';
    const hasSeenDiscovery = localStorage.getItem('darkModeDiscoveryShown') === 'true';
    
    // Appliquer le thème initial
    applyTheme(currentTheme);
    
    // Afficher le modal de découverte si c'est la première visite
    if (!hasSeenDiscovery && currentTheme === 'light') {
        setTimeout(() => {
            showDiscoveryModal();
        }, 3000); // Afficher après 3 secondes
    }
    
    // Fonction pour appliquer le thème
    function applyTheme(theme) {
        if (theme === 'dark') {
            document.documentElement.setAttribute('data-theme', 'dark');
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.setAttribute('data-theme', 'light');
            document.documentElement.classList.remove('dark');
        }
        updateIcons(theme);
    }
    
    // Fonction pour mettre à jour les icônes
    function updateIcons(theme) {
        if (theme === 'dark') {
            sunIcon.classList.add('hidden');
            sunIcon.classList.remove('block');
            moonIcon.classList.remove('hidden');
            moonIcon.classList.add('block');
        } else {
            sunIcon.classList.remove('hidden');
            sunIcon.classList.add('block');
            moonIcon.classList.add('hidden');
            moonIcon.classList.remove('block');
        }
    }
    
    // Fonction pour basculer le thème
    function toggleTheme() {
        const currentTheme = localStorage.getItem('theme') || 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        localStorage.setItem('theme', newTheme);
        applyTheme(newTheme);
        
        // Animation du bouton
        themeToggle.classList.add('animate-pulse');
        setTimeout(() => {
            themeToggle.classList.remove('animate-pulse');
        }, 600);
    }
    
    // Fonction pour afficher le modal de découverte
    function showDiscoveryModal() {
        discoveryModal.classList.remove('hidden');
        const content = discoveryModal.querySelector('.discovery-content');
        
        setTimeout(() => {
            content.classList.remove('modal-enter');
            content.classList.add('modal-enter-active');
        }, 50);
    }
    
    // Fonction pour fermer le modal de découverte
    function closeDiscoveryModal() {
        const content = discoveryModal.querySelector('.discovery-content');
        content.classList.remove('modal-enter-active');
        content.classList.add('modal-enter');
        
        setTimeout(() => {
            discoveryModal.classList.add('hidden');
        }, 300);
        
        localStorage.setItem('darkModeDiscoveryShown', 'true');
    }
    
    // Event listeners
    themeToggle.addEventListener('click', toggleTheme);
    
    enableDarkBtn.addEventListener('click', () => {
        localStorage.setItem('theme', 'dark');
        applyTheme('dark');
        closeDiscoveryModal();
        
        // Animation de célébration
        createCelebrationEffect();
    });
    
    closeDiscoveryBtn.addEventListener('click', closeDiscoveryModal);
    
    // Fermer le modal en cliquant en dehors
    discoveryModal.addEventListener('click', (e) => {
        if (e.target === discoveryModal) {
            closeDiscoveryModal();
        }
    });
    
    // Fonction d'effet de célébration
    function createCelebrationEffect() {
        const celebration = document.createElement('div');
        celebration.innerHTML = '🎉';
        celebration.style.cssText = `
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            z-index: 9999;
            pointer-events: none;
            animation: celebrationBounce 1s ease-out forwards;
        `;
        
        const style = document.createElement('style');
        style.textContent = `
            @keyframes celebrationBounce {
                0% { transform: translate(-50%, -50%) scale(0) rotate(0deg); opacity: 0; }
                50% { transform: translate(-50%, -50%) scale(1.2) rotate(180deg); opacity: 1; }
                100% { transform: translate(-50%, -50%) scale(0) rotate(360deg); opacity: 0; }
            }
        `;
        
        document.head.appendChild(style);
        document.body.appendChild(celebration);
        
        setTimeout(() => {
            document.body.removeChild(celebration);
            document.head.removeChild(style);
        }, 1000);
    }
    
    // Détecter les changements de préférence système
    if (window.matchMedia) {
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
        mediaQuery.addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                applyTheme(e.matches ? 'dark' : 'light');
            }
        });
    }
});
</script>
