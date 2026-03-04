// resources/js/main.js

// Initialize all functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    // Set current year in footer
    const yearElement = document.getElementById('currentYear');
    if (yearElement) {
        yearElement.textContent = new Date().getFullYear();
    }
    
    // Header scroll effect (déjà géré par Alpine dans votre header)
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Counter animation
    const counters = document.querySelectorAll('.counter');
    if (counters.length > 0) {
        const speed = 200;
        
        const countUp = (counter) => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;
            const increment = target / speed;
            
            if (count < target) {
                counter.innerText = Math.ceil(count + increment);
                setTimeout(() => countUp(counter), 10);
            } else {
                counter.innerText = target;
            }
        };
        
        const observerOptions = {
            threshold: 0.5
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    countUp(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        counters.forEach(counter => {
            observer.observe(counter);
        });
    }
    
    // Form validation helper
    window.validateEmail = function(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    };
    
    window.validatePhone = function(phone) {
        const re = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
        return re.test(phone);
    };
});

// Handle loader fade out
window.addEventListener('load', function() {
    const loader = document.getElementById('loader');
    if (loader) {
        setTimeout(() => {
            loader.classList.add('hidden');
            setTimeout(() => {
                loader.style.display = 'none';
            }, 500);
        }, 500);
    }
});

// Project details data (pour projects.blade.php)
window.projectDetails = {
    1: {
        title: "Maintenance Complète - Mine Sadiola",
        content: `
            <img src="https://images.unsplash.com/photo-1603792558668-bc95ac384ff4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Maintenance Sadiola" class="w-full h-64 object-cover rounded-xl mb-6">
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Client</h4>
                    <p class="text-gray-600">Société d'Exploitation Minière</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Durée</h4>
                    <p class="text-gray-600">18 mois (2023-2024)</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Localisation</h4>
                    <p class="text-gray-600">Sadiola, Mali</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Budget</h4>
                    <p class="text-gray-600">2.5M €</p>
                </div>
            </div>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Description</h4>
            <p class="text-gray-600 mb-6">Maintenance complète des équipements de concassage et de convoyage incluant la révision majeure des concasseurs primaires et secondaires, le remplacement des bandes transporteuses et l'optimisation des systèmes de lubrification.</p>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Résultats</h4>
            <ul class="space-y-2">
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Augmentation de la disponibilité des équipements de 92% à 98%</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Réduction des temps d'arrêt de 40%</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Optimisation de la consommation énergétique de 15%</li>
            </ul>
        `
    },
    2: {
        title: "Formation Technique - Mine Morila",
        content: `
            <img src="https://images.unsplash.com/photo-1559028006-848a6538fbc4?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Formation Morila" class="w-full h-64 object-cover rounded-xl mb-6">
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Client</h4>
                    <p class="text-gray-600">Morila Gold Mines</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Participants</h4>
                    <p class="text-gray-600">25 techniciens</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Durée</h4>
                    <p class="text-gray-600">6 mois</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Certification</h4>
                    <p class="text-gray-600">100% réussite</p>
                </div>
            </div>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Programme</h4>
            <p class="text-gray-600 mb-6">Formation complète sur la maintenance des équipements de traitement du minerai, incluant la théorie, la pratique sur site et l'évaluation des compétences.</p>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Modules enseignés</h4>
            <ul class="space-y-2">
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Maintenance préventive des concasseurs</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Systèmes hydrauliques et pneumatiques</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Sécurité industrielle</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Diagnostic et dépannage</li>
            </ul>
        `
    },
    3: {
        title: "Audit Optimisation - Mine Kalana",
        content: `
            <img src="https://images.unsplash.com/photo-1551286809-3ebc3598a34b?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Audit Kalana" class="w-full h-64 object-cover rounded-xl mb-6">
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Client</h4>
                    <p class="text-gray-600">Kalana Gold Mine</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Durée</h4>
                    <p class="text-gray-600">3 mois</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Localisation</h4>
                    <p class="text-gray-600">Kalana, Mali</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Gain</h4>
                    <p class="text-gray-600">+15% production</p>
                </div>
            </div>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Description</h4>
            <p class="text-gray-600 mb-6">Audit complet des installations et recommandations ayant permis une augmentation de 15% de la production. Analyse approfondie des équipements de concassage, broyage et traitement.</p>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Recommandations clés</h4>
            <ul class="space-y-2">
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Optimisation des paramètres de concassage</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Mise à niveau du système de contrôle</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Formation des opérateurs</li>
            </ul>
        `
    },
    4: {
        title: "Intervention d'Urgence - Mine Yatela",
        content: `
            <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Urgence Yatela" class="w-full h-64 object-cover rounded-xl mb-6">
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Client</h4>
                    <p class="text-gray-600">Yatela Mining</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Intervention</h4>
                    <p class="text-gray-600">4 heures</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Localisation</h4>
                    <p class="text-gray-600">Yatela, Mali</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Économie</h4>
                    <p class="text-gray-600">48h d'arrêt évitées</p>
                </div>
            </div>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Description</h4>
            <p class="text-gray-600 mb-6">Réparation critique du système de convoyage ayant évité un arrêt de production de 48 heures. Intervention rapide de notre équipe d'urgence 24/7.</p>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Intervention réalisée</h4>
            <ul class="space-y-2">
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Diagnostic express sur site</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Réparation du réducteur principal</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Remise en service en 4h</li>
            </ul>
        `
    },
    5: {
        title: "Installation Nouvelle Ligne - Mine Syama",
        content: `
            <img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Installation Syama" class="w-full h-64 object-cover rounded-xl mb-6">
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Client</h4>
                    <p class="text-gray-600">Syama Gold Mine</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Capacité</h4>
                    <p class="text-gray-600">500 t/h</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Durée</h4>
                    <p class="text-gray-600">6 mois</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Budget</h4>
                    <p class="text-gray-600">3.2M €</p>
                </div>
            </div>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Description</h4>
            <p class="text-gray-600 mb-6">Installation et mise en service d'une nouvelle ligne de traitement de 500 tonnes par heure, incluant concasseur, broyeur et système de convoyage.</p>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Réalisations</h4>
            <ul class="space-y-2">
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Installation mécanique complète</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Intégration électrique et automation</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Formation des opérateurs</li>
            </ul>
        `
    },
    6: {
        title: "Modernisation Électrique - Mine Loulo",
        content: `
            <img src="https://images.unsplash.com/photo-1576086213369-97a306d36557?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Modernisation Loulo" class="w-full h-64 object-cover rounded-xl mb-6">
            
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Client</h4>
                    <p class="text-gray-600">Loulo Gold Operations</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Durée</h4>
                    <p class="text-gray-600">12 mois</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Économie</h4>
                    <p class="text-gray-600">-20% énergie</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-semibold mb-2" style="color: #0B1F3A;">Localisation</h4>
                    <p class="text-gray-600">Loulo, Mali</p>
                </div>
            </div>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Description</h4>
            <p class="text-gray-600 mb-6">Mise à niveau du système électrique et automatisation pour améliorer l'efficacité énergétique. Remplacement des armoires électriques et intégration d'un nouveau SCADA.</p>
            
            <h4 class="font-semibold text-xl mb-3" style="color: #0B1F3A;">Bénéfices</h4>
            <ul class="space-y-2">
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Réduction de 20% de la consommation électrique</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Maintenance prédictive améliorée</li>
                <li class="flex items-center"><i class="fas fa-check-circle text-metallic-gold mr-2"></i> Sécurité renforcée des installations</li>
            </ul>
        `
    }
};

// Fonctions globales pour les modals
window.showProjectDetails = function(projectId) {
    const modal = document.getElementById('projectModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalContent = document.getElementById('modalContent');
    
    const project = window.projectDetails[projectId];
    if (project) {
        modalTitle.textContent = project.title;
        modalContent.innerHTML = project.content;
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }
};

window.closeProjectModal = function() {
    const modal = document.getElementById('projectModal');
    if (modal) {
        modal.classList.remove('show');
        document.body.style.overflow = 'auto';
    }
};

// Close modal on escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        window.closeProjectModal();
    }
});
