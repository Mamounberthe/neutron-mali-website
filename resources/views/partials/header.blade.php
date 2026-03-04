<!-- Header Component -->
<header class="fixed top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-sm shadow-sm transition-all duration-300" id="main-header">
    <nav class="container mx-auto px-4 py-4">
        <div class="flex justify-between items-center">
            <!-- Logo -->
            <a href="/" class="flex items-center space-x-3">
                  <img src="{{ asset('images/logo.png') }} " alt="Logo NEUTRON-Mali" class="w-20 h-40">
            </a>
            
            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center space-x-8">
                <a href="/" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">Accueil</a>
                <a href="/about" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">À propos</a>
                <a href="/services" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">Services</a>
                <a href="/maintenance" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">Maintenance</a>
                <a href="/energie-solaire" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">Énergie Solaire</a>
                <a href="/partners" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">Partenaires</a>
                <a href="/projects" class="font-medium transition-all duration-300 hover:scale-105" style="color: #374151;" onmouseover="this.style.color='#C8A23A'" onmouseout="this.style.color='#374151'">Projets</a>
                <a href="/contact" class="px-6 py-2.5 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center gap-2" style="background-color: #C8A23A; color: white;">
                    <i class="fas fa-calendar-check"></i>
                    Consultation
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button id="mobile-menu-btn" class="lg:hidden p-2 rounded-lg transition-all duration-300 hover:scale-110" style="color: #374151;">
                <i class="fas fa-bars text-2xl"></i>
            </button>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="hidden lg:hidden mt-4 pb-4 border-t border-gray-200">
            <div class="flex flex-col space-y-4 mt-4">
                <a href="/" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">Accueil</a>
                <a href="/about" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">À propos</a>
                <a href="/services" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">Services</a>
                <a href="/maintenance" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">Maintenance</a>
                <a href="/energie-solaire" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">Énergie Solaire</a>
                <a href="/partners" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">Partenaires</a>
                <a href="/projects" class="font-medium py-2 px-4 rounded-lg transition-all duration-300 hover:bg-gray-100">Projets</a>
                <a href="/contact" class="px-6 py-3 rounded-lg font-semibold transition-all duration-300 text-center" style="background-color: #C8A23A; color: white;">
                    <i class="fas fa-calendar-check mr-2"></i>
                    Demander une consultation
                </a>
            </div>
        </div>
    </nav>
</header>

<script>
// Mobile menu toggle
document.getElementById('mobile-menu-btn').addEventListener('click', function() {
    const menu = document.getElementById('mobile-menu');
    menu.classList.toggle('hidden');
});

// Header scroll effect
let lastScroll = 0;
const header = document.getElementById('main-header');

window.addEventListener('scroll', () => {
    const currentScroll = window.pageYOffset;
    
    if (currentScroll <= 0) {
        header.classList.remove('shadow-lg');
    } else if (currentScroll > lastScroll) {
        header.classList.add('shadow-lg');
    }
    
    lastScroll = currentScroll;
});
</script>