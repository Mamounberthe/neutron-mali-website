@extends('layouts.app')

@section('title', 'Projets - NEUTRON-Mali')
@section('description', 'Découvrez nos projets réalisés dans l\'industrie minière au Mali. Maintenance industrielle, interventions techniques et formations pour les mines d\'or.')

@push('styles')
<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
@endpush

@push('scripts')
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    // Initialize AOS
    document.addEventListener('DOMContentLoaded', function() {
        AOS.init({
            duration: 800,
            once: true
        });
        
        // Définir les données des projets dans le scope global
        window.projectDetails = {
            1: {
                title: "Mise en service d'une centrale solaire à la mine de Fékola",
                content: `
                    <div class="space-y-6">
                        <div class="relative h-64 overflow-hidden rounded-xl">
                            <img src="https://images.unsplash.com/photo-1508514177221-188b1cf16e9d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Centrale solaire Fékola" class="w-full h-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                            <div class="absolute bottom-4 left-4 text-white">
                                <div class="flex items-center space-x-4">
                                    <span class="bg-green-600 px-3 py-1 rounded-full text-sm">Projet Solaire</span>
                                    <span class="bg-white/20 backdrop-blur px-3 py-1 rounded-full text-sm">5MWc</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-bold text-industrial-blue mb-2"><i class="fas fa-building mr-2"></i>Client</h4>
                                <p class="text-gray-700">Resolute Mining - Mine Fékola</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-bold text-industrial-blue mb-2"><i class="fas fa-calendar mr-2"></i>Durée</h4>
                                <p class="text-gray-700">6 mois (2024)</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-bold text-industrial-blue mb-2"><i class="fas fa-map-marker-alt mr-2"></i>Localisation</h4>
                                <p class="text-gray-700">Fékola, région de Kayes</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-bold text-industrial-blue mb-2"><i class="fas fa-dollar-sign mr-2"></i>Budget</h4>
                                <p class="text-gray-700">2.3M XOF</p>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-industrial-blue mb-3"><i class="fas fa-info-circle mr-2"></i>Description du Projet</h4>
                            <p class="text-gray-700 leading-relaxed">
                                Installation d'une centrale solaire photovoltaïque de 5MWc en hybridation avec les générateurs diesel existants. 
                                Le projet inclut l'installation de 15,000 panneaux solaires, des systèmes de stockage par batterie de 2.5MWh, 
                                et une unité de gestion intelligente pour optimiser la production énergétique.
                            </p>
                        </div>
                    </div>
                `
            },
            2: {
                title: "Réparation Machine à Embouteillage - SIKA",
                content: `
                    <div class="space-y-6">
                        <div class="bg-green-50 border border-green-200 p-4 rounded-lg">
                            <h4 class="font-bold text-green-800 mb-2"><i class="fas fa-check-circle mr-2"></i>Mission Accomplie</h4>
                            <p class="text-green-700">Réparation complète avec garantie de 6 mois</p>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-bold text-industrial-blue mb-2"><i class="fas fa-tools mr-2"></i>Type d'intervention</h4>
                                <p class="text-gray-700">Maintenance curative d'urgence</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <h4 class="font-bold text-industrial-blue mb-2"><i class="fas fa-clock mr-2"></i>Durée</h4>
                                <p class="text-gray-700">48h intervention</p>
                            </div>
                        </div>
                        
                        <div>
                            <h4 class="font-bold text-industrial-blue mb-3"><i class="fas fa-wrench mr-2"></i>Actions Réalisées</h4>
                            <ul class="list-disc list-inside text-gray-700 space-y-2">
                                <li>Diagnostic complet de la machine</li>
                                <li>Remplacement des pièces défectueuses</li>
                                <li>Optimisation des paramètres de production</li>
                                <li>Test de fonctionnement prolongé</li>
                            </ul>
                        </div>
                    </div>
                `
            }
        };
        
        // S'assurer que les fonctions sont globales
        window.showProjectDetails = function(projectId) {
            alert('Bouton cliqué! Project ID: ' + projectId);
            console.log('showProjectDetails called with projectId:', projectId);
            console.log('projectDetails available:', window.projectDetails);
            
            const modal = document.getElementById('projectModal');
            const modalTitle = document.getElementById('modalTitle');
            const modalContent = document.getElementById('modalContent');
            
            const project = window.projectDetails[projectId];
            console.log('project found:', project);
            
            if (project) {
                modalTitle.textContent = project.title;
                modalContent.innerHTML = project.content;
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.style.overflow = 'hidden';
                
                // Ajouter une animation AOS au contenu du modal
                AOS.refresh();
            } else {
                console.error('Project not found for ID:', projectId);
                alert('Projet non trouvé: ' + projectId);
            }
        };
        
        window.closeProjectModal = function() {
            const modal = document.getElementById('projectModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto';
        };
        
        console.log('JavaScript chargé, fonctions globales définies et projectDetails disponible');
    });
</script>
@endpush

@section('content')
<!-- Hero Section -->
<section class="relative h-96 flex items-center justify-center overflow-hidden">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero/project-hero.jpg') }}" alt="Projets miniers" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/70"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 container mx-auto px-4 text-center text-white">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                Nos Projets
            </h1>
            <p class="text-xl md:text-2xl text-gray-200 font-medium">
                Des réalisations qui témoignent de notre expertise
            </p>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<section class="py-4 bg-light-gray">
    <div class="container mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm" style="color: #6B7280;">
            <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span style="color: #C8A23A;">Projets</span>
        </nav>
    </div>
</section>

<!-- Projects Introduction -->
<section class="py-20 lg:py-32 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-bold text-industrial-blue mb-6">
                Nos Réalisations
            </h2>
            <p class="text-xl text-coal-gray max-w-3xl mx-auto">
                Plus de 50 projets menés à succès dans les mines d'or du Mali
            </p>
        </div>
        
        <!-- Statistics -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-16">
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="text-4xl font-bold text-metallic-gold mb-2">50+</div>
                <p class="text-coal-gray">Projets réalisés</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="text-4xl font-bold text-metallic-gold mb-2">12</div>
                <p class="text-coal-gray">Sites miniers</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="text-4xl font-bold text-metallic-gold mb-2">98%</div>
                <p class="text-coal-gray">Satisfaction client</p>
            </div>
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="text-4xl font-bold text-metallic-gold mb-2">24/7</div>
                <p class="text-coal-gray">Support technique</p>
            </div>
        </div>
    </div>
</section>

<!-- Projects Grid -->
<section class="py-20 lg:py-32 bg-light-gray">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-bold text-industrial-blue mb-6">
                Projets Récents
            </h2>
            <p class="text-xl text-coal-gray max-w-3xl mx-auto">
                Découvrez nos interventions les plus significatives
            </p>
        </div>
        
        <!-- Filtres interactifs fonctionnels -->
        <div class="flex flex-wrap justify-center gap-4 mb-12">
            <button onclick="filterProjects('all')" class="filter-btn active px-6 py-3 bg-metallic-gold text-white rounded-lg font-semibold transition-all duration-300" data-filter="all">
                <i class="fas fa-th mr-2"></i>Tous les projets
            </button>
            <button onclick="filterProjects('maintenance')" class="filter-btn px-6 py-3 bg-gray-200 text-gray-700 hover:bg-industrial-blue hover:text-white rounded-lg font-semibold transition-all duration-300" data-filter="maintenance">
                <i class="fas fa-wrench mr-2"></i>Maintenance
            </button>
            <button onclick="filterProjects('solaire')" class="filter-btn px-6 py-3 bg-gray-200 text-gray-700 hover:bg-industrial-blue hover:text-white rounded-lg font-semibold transition-all duration-300" data-filter="solaire">
                <i class="fas fa-solar-panel mr-2"></i>Énergie Solaire
            </button>
            <button onclick="filterProjects('urgence')" class="filter-btn px-6 py-3 bg-gray-200 text-gray-700 hover:bg-industrial-blue hover:text-white rounded-lg font-semibold transition-all duration-300" data-filter="urgence">
                <i class="fas fa-ambulance mr-2"></i>Urgence
            </button>
        </div>
        
        <!-- Grille de projets avec filtres (UNE SEULE FOIS) -->
        <div id="projectsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Carte 1 - Solaire -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="100" data-category="solaire">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/panneau.jpg') }}">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-solar-panel mr-1"></i>Projet Solaire
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Mise en service d'une centrale solaire
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Installation de 5MWc en hybridation avec le réseau existant pour réduire la dépendance aux générateurs diesel.
                    </p>
                </div>
            </div>
            
            <!-- Carte 2 - Reparation -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="200" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 9.jpg') }}" alt="Maintenance industrielle" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-industrial-blue text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Projet de reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Réparation d'une Machine à Embouteillage
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Réparation d'une machine à embouteillage, garantissant son fonctionnement correct par le remplacement de pièces usées et l'optimisation des paramètres de production.
                    </p>
                </div>
            </div>
            
            <!-- Carte 3 - Urgence -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="300" data-category="urgence">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 8.jpg') }}" alt="Réparation d'urgence" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-ambulance mr-1"></i>Projet d'urgence
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Réparation d'une Centrale Hydraulique de Plieuse Métallique
                    </h3>
                    <p class="text-gray-600 mb-4">
                       Intervention sur une centrale hydraulique pour plieuse métallique, incluant la vérification des circuits, le remplacement des composants défectueux, et la réalisation de tests fonctionnels.
                    </p>
                </div>
            </div>
            
            <!-- Carte 4 - Formation -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="400" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet-11.jpg') }}" alt="Formation solaire" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-solar-panel mr-1"></i>Formation - Maintenance
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Formation en Maintenance Industrielle
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Sessions de formation destinées aux employés sur les meilleures pratiques en maintenance industrielle, abordant la théorie, la pratique et les procédures de sécurité.
                    </p>
                </div>
            </div>
            
            <!-- Carte 5 - Maintenance -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="500" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src=" {{ asset('images/projects/projet-0.png') }}" alt="Modernisation" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-industrial-blue text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Installation d'une machine à grillage
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Installation d'une machine à grillage
                    </h3>
                    <p class="text-gray-600 mb-4">
                       Mise en place d'une machine à grillage pour la production de grilles métalliques, incluant le montage, les réglages techniques et la formation du personnel à son utilisation.
                    </p>
                    <div class="flex items-center justify-between mb-4">
                        
                        <div class="flex items-center space-x-2">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Carte 6 - Solaire -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 2.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-solar-panel mr-1"></i>Rebobinage
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Rebobinage d'un Moteur de Scie à Bois
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Remise à neuf d'un moteur de scie à bois par rebobinage, garantissant un fonctionnement optimal et prolongeant la durée de vie de l'équipement.
                    </p>
                    
                </div>
            </div>

            <!-- Carte 7 - Modernisation Palan -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 3.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-solar-panel mr-1"></i>Modernisation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Modernisation d'un Palan Électrique
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Amélioration des performances d'un palan électrique, incluant l'installation de nouveaux composants, la mise à jour du système de commande, et la vérification des dispositifs de sécurité.
                    </p>
                    
                </div>
            </div>

            <!-- Carte 8 - Verin de presse -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/verin-de-presse.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                        Réfection de l'étanchéité d'un Vérin de Presse
                    </h3>
                    <p class="text-gray-600 mb-4">
                       Remplacement des joints d'étanchéité d'un vérin de presse pour prévenir les fuites et assurer un fonctionnement efficace dans les opérations de pressage.
                    </p>
                    
                </div>
            </div>

             <!-- Carte 9 - Groupe autonome de soudure -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 5.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                       Réparation d'un Groupe Autonome de Soudure
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Diagnostic et réparation d'un groupe autonome de soudure, incluant le remplacement des pièces défectueuses et la vérification de son bon fonctionnement.
                    </p>
                    
                </div>
            </div>

               <!-- Carte 10 - Groupe electrogene de soudure -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 5.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                       Réparation d'un Groupe Électrogène de Soudure
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Maintenance et réparation d'un groupe électrogène, assurant une alimentation électrique fiable pour les opérations de soudage, avec tests de performance après intervention.
                    </p>
                    
                </div>
            </div>

               <!-- Carte 11 - Pont roulant -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 7.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                       Réparation d'un Pont Roulant
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Réparation d'un pont roulant, incluant l'examen des structures, le remplacement des pièces usées, et la validation des systèmes de levage et de sécurité.
                    </p>
                    
                </div>
            </div>

                  <!-- Carte 12 - Machine a injection -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 10.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                       Réparation d'une machine à injection
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Diagnostic et réparation d'une machine à injection, incluant l'identification de pannes, le remplacement de composants défaillants, et l'ajustement des réglages pour un rendement optimal.
                    </p>
                    
                </div>
            </div>

                 <!-- Carte 13 - Presse Métallique -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="urgence">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/projet 10.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-red-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                      Réparation d'une Presse Métallique
                    </h3>
                    <p class="text-gray-600 mb-4">
                    Intervention sur une presse métallique pour assurer son bon fonctionnement, incluant la vérification des mécanismes et le remplacement de pièces usées.
                    </p>
                    
                </div>
            </div>

                 <!-- Carte 14 - Scie à Métaux -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/scie-a-metaux.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                      Réparation d'une Scie à Métaux
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Réparation d'une scie à métaux, incluant le diagnostic des problèmes de coupe, le remplacement de lames et l'ajustement des paramètres pour des coupes précises.
                    </p>
                    
                </div>
            </div>

               <!-- Carte 14 - Pont roulant -->
            <div class="project-card group bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 overflow-hidden card-premium" data-aos="fade-up" data-aos-delay="600" data-category="maintenance">
                <div class="relative h-48 overflow-hidden">
                    <img src="{{ asset('images/projects/pont-roulant.jpg') }}" alt="Rebobinage" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute top-4 right-4 bg-green-600 text-white px-3 py-1 rounded-full text-sm font-semibold">
                        <i class="fas fa-wrench mr-1"></i>Reparation
                    </div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-3 group-hover:text-metallic-gold transition-colors" style="color: #0B1F3A;">
                      Réparation de Pont Roulant
                    </h3>
                    <p class="text-gray-600 mb-4">
                        Maintenance et réparation d'un pont roulant, garantissant sa sécurité et son efficacité, avec vérification des systèmes de levage et d'électrification. 
                    </p>
                    
                </div>
            </div>


        </div>
    </div>
</section>

<!-- Expertise Section -->
<section class="py-20 lg:py-32 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-bold text-industrial-blue mb-6">
                Notre Expertise par Domaine
            </h2>
            <p class="text-xl text-coal-gray max-w-3xl mx-auto">
                Des compétences spécialisées pour chaque type de projet
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Expertise 1 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-industrial-blue rounded-full flex items-center justify-center mx-auto mb-6 hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-cogs text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-industrial-blue mb-4">Équipements Lourds</h3>
                <p class="text-coal-gray/70">
                    Concasseurs, broyeurs, convoyeurs et engins miniers
                </p>
            </div>
            
            <!-- Expertise 2 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-industrial-blue rounded-full flex items-center justify-center mx-auto mb-6 hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-bolt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-industrial-blue mb-4">Systèmes Électriques</h3>
                <p class="text-coal-gray/70">
                    Réseaux haute tension, automatisation et contrôle
                </p>
            </div>
            
            <!-- Expertise 3 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-industrial-blue rounded-full flex items-center justify-center mx-auto mb-6 hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-wrench text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-industrial-blue mb-4">Mécanique</h3>
                <p class="text-coal-gray/70">
                    Systèmes hydrauliques, pompes et moteurs industriels
                </p>
            </div>
            
            <!-- Expertise 4 -->
            <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                <div class="w-20 h-20 bg-industrial-blue rounded-full flex items-center justify-center mx-auto mb-6 hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-graduation-cap text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-industrial-blue mb-4">Formation</h3>
                <p class="text-coal-gray/70">
                    Transfert de compétences et développement des équipes
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 lg:py-32 bg-industrial-blue text-white">
    <div class="container mx-auto px-4 text-center">
        <div data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6">
                Votre Projet est Notre Projet
            </h2>
            <p class="text-xl text-gray-200 max-w-3xl mx-auto mb-12">
                Confiez-nous vos défis techniques et découvrez comment notre expertise peut transformer vos opérations
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/contact" class="inline-flex items-center px-8 py-4 bg-metallic-gold hover:bg-yellow-600 text-white rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                    <i class="fas fa-calendar-check mr-3"></i>
                    Démarrer un projet
                </a>
                <a href="/services" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 border-2 border-white text-white hover:bg-blue-900 hover:border-blue-900 inline-flex items-center justify-center"><i class="fas fa-cogs mr-3"></i>
                    Nos services
                </a>
            </div>
        </div>
    </div>
</section>

<script>
// Filtrage des projets
function filterProjects(category) {
    const cards = document.querySelectorAll('.project-card');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update button states
    buttons.forEach(btn => {
        if (btn.dataset.filter === category) {
            btn.classList.remove('bg-gray-200', 'text-gray-700');
            btn.classList.add('bg-metallic-gold', 'text-white');
        } else {
            btn.classList.remove('bg-metallic-gold', 'text-white');
            btn.classList.add('bg-gray-200', 'text-gray-700');
        }
    });
    
    // Filter cards with animation
    cards.forEach(card => {
        if (category === 'all' || card.dataset.category === category) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'scale(1)';
            }, 10);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'scale(0.8)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 300);
        }
    });
}



</script>
@endsection