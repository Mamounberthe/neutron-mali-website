@extends('layouts.app')

@section('title', 'NEUTRON-Mali - Maintenance Industrielle & Énergie Solaire')
@section('description', 'NEUTRON-Mali - Partenaire stratégique pour les mines d\'or au Mali. Maintenance industrielle et énergie solaire : les deux leviers de performance pour vos opérations.')

@section('content')
<main class="overflow-hidden">
    <!-- Hero Section simplifié -->
    <section class="relative min-h-[500px] md:min-h-[600px] flex items-center justify-center bg-industrial-blue" id="hero">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero/accueil-hero.jpg') }}" 
                 alt="Accueil NEUTRON-Mali" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
        </div>
        <div class="relative z-10 container mx-auto px-4 text-center text-white">
            <div data-aos="fade-up" data-aos-duration="800">
                <!-- Logo simple -->
                <div class="flex items-center justify-center mb-4">
                    <div class="w-48 h-24 rounded-lg bg-metallic-gold flex items-center justify-center shadow-lg">
                        <div class="flex items-center justify-center mb-2">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo NEUTRON-Mali" class="w-20 h-40">
                        </div>
                    </div>
                </div>

             
                
                <!-- Titre simple -->
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-bold mb-4 font-poppins">
                    <span class="text-metallic-gold">Maintenance Industrielle</span><br>
                    & Énergie Solaire
                </h1>
                
                <p class="text-xl md:text-2xl text-white/90 font-medium mb-8">
                    NEUTRON-Mali. Partenaire de vos opérations minières.
                </p>
                
                <!-- Boutons simples -->
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="#problematic" class="px-6 py-3 bg-metallic-gold text-white rounded-lg font-semibold hover:bg-amber-600 transition-colors">
                        <i class="fas fa-compass mr-2"></i>
                        Découvrir nos solutions
                    </a>
                    <a href="/contact" class="px-6 py-3 border-2 border-white text-white rounded-lg font-semibold hover:bg-blue-900 hover:border-blue-900 transition-all duration-300 transform hover:scale-105">
                        <i class="fas fa-chart-line mr-2"></i>
                        Obtenir un diagnostic
                    </a>
                </div>
            </div>
        </div>
    </section>

  
    <!-- Les Deux Piliers de la Performance - Design amélioré -->
    <section class="py-24 lg:py-32 bg-light-gray">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-metallic-gold/10 rounded-full text-metallic-gold font-semibold text-sm uppercase tracking-wider mb-4">
                    <i class="fas fa-crown mr-2"></i>Notre Approche
                </span>
                <h2 class="text-4xl md:text-5xl font-bold mt-4 mb-6 font-poppins text-industrial-blue">
                    Les Deux Piliers de la <span class="text-gradient">Performance</span>
                </h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto"></div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 xl:gap-12 items-stretch">
                <!-- Bloc A : Maintenance Industrielle - Version améliorée -->
                <div class="relative group" data-aos="fade-right" data-aos-delay="100">
                    <div class="absolute inset-0 bg-gradient-to-r from-metallic-gold to-yellow-400 rounded-2xl blur-xl opacity-0 group-hover:opacity-30 transition-opacity duration-500"></div>
                    <div class="relative h-full bg-industrial-blue rounded-2xl p-8 lg:p-12 text-white overflow-hidden">
                        <!-- Éléments décoratifs -->
                        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-metallic-gold/20 to-transparent rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-metallic-gold/10 to-transparent rounded-full -ml-24 -mb-24"></div>
                        
                        <div class="relative z-10">
                            <!-- Icône animée -->
                            <div class="w-20 h-20 bg-metallic-gold rounded-xl flex items-center justify-center mb-6 transform group-hover:rotate-6 transition-transform duration-300">
                                <i class="fas fa-cogs text-3xl text-white"></i>
                            </div>
                            
                            <h3 class="text-3xl lg:text-4xl font-bold mb-4 font-poppins">
                                Maintenance Industrielle
                            </h3>
                            <p class="text-xl text-metallic-gold font-semibold mb-6">
                                L'excellence opérationnelle au quotidien
                            </p>
                            
                            <!-- Caractéristiques avec animations -->
                            <div class="space-y-4 mb-8">
                                <div class="flex items-center space-x-3 group/item">
                                    <div class="w-10 h-10 bg-metallic-gold/20 rounded-lg flex items-center justify-center group-hover/item:bg-metallic-gold transition-colors duration-300">
                                        <i class="fas fa-shield-alt text-metallic-gold group-hover/item:text-white transition-colors duration-300"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold">Programme de maintenance prédictive</span>
                                        <p class="text-sm text-gray-300">Anticipation des pannes par IA</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 group/item">
                                    <div class="w-10 h-10 bg-metallic-gold/20 rounded-lg flex items-center justify-center group-hover/item:bg-metallic-gold transition-colors duration-300">
                                        <i class="fas fa-clock text-metallic-gold group-hover/item:text-white transition-colors duration-300"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold">Intervention d'urgence 24/7</span>
                                        <p class="text-sm text-gray-300">Délai d'intervention < 4h</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 group/item">
                                    <div class="w-10 h-10 bg-metallic-gold/20 rounded-lg flex items-center justify-center group-hover/item:bg-metallic-gold transition-colors duration-300">
                                        <i class="fas fa-graduation-cap text-metallic-gold group-hover/item:text-white transition-colors duration-300"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold">Formation et transfert de compétences</span>
                                        <p class="text-sm text-gray-300">Certification de vos équipes</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Indicateur de performance -->
                            <div class="mb-8 p-4 bg-white/10 rounded-lg backdrop-blur-sm">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm">Taux de disponibilité garanti</span>
                                    <span class="text-metallic-gold font-bold">98%</span>
                                </div>
                                <div class="w-full h-2 bg-white/20 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-metallic-gold to-yellow-400 rounded-full" style="width: 98%"></div>
                                </div>
                            </div>
                            
                            <a href="/maintenance" class="group/btn inline-flex items-center px-6 py-3 bg-metallic-gold hover:bg-amber-600 text-white rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                                <span>Sécuriser ma production</span>
                                <i class="fas fa-arrow-right ml-2 group-hover/btn:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Bloc B : Énergie Solaire - Version améliorée -->
                <div class="relative group" data-aos="fade-left" data-aos-delay="200">
                    <div class="absolute inset-0 bg-gradient-to-r from-industrial-blue to-blue-900 rounded-2xl blur-xl opacity-0 group-hover:opacity-30 transition-opacity duration-500"></div>
                    <div class="relative h-full bg-white border-2 border-gray-100 rounded-2xl p-8 lg:p-12 overflow-hidden hover:border-metallic-gold transition-all duration-300">
                        <!-- Éléments décoratifs -->
                        <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-metallic-gold/10 to-transparent rounded-full -mr-32 -mt-32"></div>
                        <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-industrial-blue/5 to-transparent rounded-full -ml-24 -mb-24"></div>
                        
                        <div class="relative z-10">
                            <!-- Icône animée -->
                            <div class="w-20 h-20 bg-gradient-to-br from-industrial-blue to-blue-900 rounded-xl flex items-center justify-center mb-6 transform group-hover:-rotate-6 transition-transform duration-300">
                                <i class="fas fa-solar-panel text-3xl text-white"></i>
                            </div>
                            
                            <h3 class="text-3xl lg:text-4xl font-bold mb-4 font-poppins text-industrial-blue">
                                Énergie Solaire Industrielle
                            </h3>
                            <p class="text-xl font-semibold mb-6 text-metallic-gold">
                                L'indépendance énergétique durable
                            </p>
                            
                            <!-- Caractéristiques avec animations -->
                            <div class="space-y-4 mb-8">
                                <div class="flex items-center space-x-3 group/item">
                                    <div class="w-10 h-10 bg-industrial-blue/10 rounded-lg flex items-center justify-center group-hover/item:bg-industrial-blue transition-colors duration-300">
                                        <i class="fas fa-solar-panel text-industrial-blue group-hover/item:text-white transition-colors duration-300"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-industrial-blue">Centrales solaires hybrides</span>
                                        <p class="text-sm text-gray-500">Jusqu'à 40% d'économies</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 group/item">
                                    <div class="w-10 h-10 bg-industrial-blue/10 rounded-lg flex items-center justify-center group-hover/item:bg-industrial-blue transition-colors duration-300">
                                        <i class="fas fa-battery-full text-industrial-blue group-hover/item:text-white transition-colors duration-300"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-industrial-blue">Stockage et optimisation</span>
                                        <p class="text-sm text-gray-500">Systèmes de batteries haute capacité</p>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-3 group/item">
                                    <div class="w-10 h-10 bg-industrial-blue/10 rounded-lg flex items-center justify-center group-hover/item:bg-industrial-blue transition-colors duration-300">
                                        <i class="fas fa-leaf text-industrial-blue group-hover/item:text-white transition-colors duration-300"></i>
                                    </div>
                                    <div>
                                        <span class="font-semibold text-industrial-blue">Réduction de l'empreinte CO₂</span>
                                        <p class="text-sm text-gray-500">Certification ISO 14001</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Indicateur de performance -->
                            <div class="mb-8 p-4 bg-gray-50 rounded-lg">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm text-gray-600">Économies énergétiques moyennes</span>
                                    <span class="text-metallic-gold font-bold">15%</span>
                                </div>
                                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-metallic-gold to-yellow-400 rounded-full" style="width: 15%"></div>
                                </div>
                            </div>
                            
                            <a href="/energie-solaire" class="group/btn inline-flex items-center px-6 py-3 bg-industrial-blue hover:bg-blue-900 text-white rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl">
                                <span>Réduire mes coûts énergétiques</span>
                                <i class="fas fa-arrow-right ml-2 group-hover/btn:translate-x-2 transition-transform"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Preuve Sociale - Chiffres Clés avec design moderne et premium -->
    <section class="relative py-24 lg:py-32 bg-industrial-blue overflow-hidden">
        <!-- Pattern subtil -->
        <div class="absolute inset-0 opacity-5">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23C8A23A" fill-opacity="0.1"%3E%3Ccircle cx="7" cy="7" r="7"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
        
        <!-- Éléments décoratifs subtils -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-metallic-gold/10 rounded-full blur-3xl"></div>
        <div class="absolute bottom-10 right-10 w-32 h-32 bg-metallic-gold/5 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/4 w-16 h-16 bg-white/5 rounded-full blur-2xl"></div>
        <div class="absolute top-1/3 right-1/4 w-24 h-24 bg-white/3 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <div class="inline-flex items-center px-4 py-2 bg-metallic-gold/10 rounded-full border border-metallic-gold/20 mb-6">
                    <i class="fas fa-chart-line text-metallic-gold mr-2"></i>
                    <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Performance</span>
                </div>
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 text-white font-poppins">
                    La performance en <span class="text-metallic-gold">chiffres</span>
                </h2>
                <p class="text-xl text-white/70 max-w-2xl mx-auto">
                    Des résultats mesurables qui prouvent notre expertise et votre confiance
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Compteur 1 -->
                <div class="group" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative bg-white/5 backdrop-blur-sm rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-metallic-gold/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-cogs text-metallic-gold text-xl"></i>
                            </div>
                            <div class="text-5xl font-bold text-white">
                                <span class="counter" data-target="98">0</span>
                                <span class="text-3xl text-metallic-gold">%</span>
                            </div>
                        </div>
                        <p class="text-white/80 font-medium">Taux de disponibilité des équipements</p>
                        <div class="mt-4 h-1 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-metallic-gold rounded-full transition-all duration-1000" style="width: 98%"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Compteur 2 -->
                <div class="group" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative bg-white/5 backdrop-blur-sm rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-metallic-gold/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-project-diagram text-metallic-gold text-xl"></i>
                            </div>
                            <div class="text-5xl font-bold text-white">
                                <span class="counter" data-target="25">0</span>
                                <span class="text-3xl text-metallic-gold">+</span>
                            </div>
                        </div>
                        <p class="text-white/80 font-medium">Projets miniers majeurs</p>
                        <div class="mt-4 h-1 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-metallic-gold rounded-full transition-all duration-1000" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Compteur 3 -->
                <div class="group" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative bg-white/5 backdrop-blur-sm rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-metallic-gold/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-leaf text-metallic-gold text-xl"></i>
                            </div>
                            <div class="text-5xl font-bold text-white">
                                <span class="counter" data-target="15">0</span>
                                <span class="text-3xl text-metallic-gold">%</span>
                            </div>
                        </div>
                        <p class="text-white/80 font-medium">Économies énergétiques</p>
                        <div class="mt-4 h-1 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-metallic-gold rounded-full transition-all duration-1000" style="width: 15%"></div>
                        </div>
                    </div>
                </div>
                
                <!-- Compteur 4 -->
                <div class="group" data-aos="fade-up" data-aos-delay="400">
                    <div class="relative bg-white/5 backdrop-blur-sm rounded-2xl p-8 border border-white/10 hover:bg-white/10 transition-all duration-500 hover:scale-105 hover:shadow-2xl">
                        <div class="flex items-center mb-4">
                            <div class="w-12 h-12 bg-metallic-gold/20 rounded-xl flex items-center justify-center mr-4">
                                <i class="fas fa-clock text-metallic-gold text-xl"></i>
                            </div>
                            <div class="text-5xl font-bold text-white">
                                <span class="text-3xl text-metallic-gold">24/7</span>
                            </div>
                        </div>
                        <p class="text-white/80 font-medium">Support technique</p>
                        <div class="mt-4 h-1 bg-white/10 rounded-full overflow-hidden">
                            <div class="h-full bg-metallic-gold rounded-full transition-all duration-1000" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Call-to-action -->
            <div class="text-center mt-16" data-aos="fade-up" data-aos-delay="500">
                <a href="/contact" class="inline-flex items-center px-8 py-4 bg-metallic-gold text-white rounded-xl font-semibold hover:bg-amber-600 transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">
                    <i class="fas fa-calculator mr-3"></i>
                    Obtenir une étude personnalisée
                    <i class="fas fa-arrow-right ml-3"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Nos Références Clients - Carrousel amélioré -->
    <section class="py-24 lg:py-32 bg-light-gray">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-metallic-gold/10 rounded-full text-metallic-gold font-semibold text-sm uppercase tracking-wider mb-4">
                    <i class="fas fa-handshake mr-2"></i>Confiance
                </span>
                <h2 class="text-4xl md:text-5xl font-bold mt-4 mb-6 font-poppins text-industrial-blue">
                    Nos partenaires de confiance au Mali
                </h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto"></div>
            </div>
            
            <!-- Carrousel des partenaires maliens -->
            <div class="relative">
                <div class="swiper partner-slider !overflow-visible py-12" data-aos="fade-up">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide group">
                            <div class="flex items-center justify-center h-40 w-full max-w-xs mx-auto bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:scale-105 p-6">
                                <div class="w-full h-32 flex items-center justify-center">
                                    <img src="{{ asset('images/partners/perfect.jpeg') }}" 
                                         alt="SuperTech du Mali" 
                                         class="max-h-full max-w-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide group">
                            <div class="flex items-center justify-center h-40 w-full max-w-xs mx-auto bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:scale-105 p-6">
                                <div class="w-full h-32 flex items-center justify-center">
                                    <img src="{{ asset('images/partners/mbouna.jpeg') }}" 
                                         alt="M'Bouna SA" 
                                         class="max-h-full max-w-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500">
                                </div>
                            </div>
                        </div>
                        <div class="swiper-slide group">
                            <div class="flex items-center justify-center h-40 w-full max-w-xs mx-auto bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:scale-105 p-6">
                                <div class="w-full h-32 flex items-center justify-center">
                                    <img src="{{ asset('images/partners/robex.jpeg') }}" 
                                         alt="Ressources Robex Inc." 
                                         class="max-h-full max-w-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination et navigation -->
                <div class="swiper-pagination !relative !bottom-0 mt-8"></div>
                <div class="swiper-button-prev !text-metallic-gold after:!text-2xl"></div>
                <div class="swiper-button-next !text-metallic-gold after:!text-2xl"></div>
            </div>
        </div>
    </section>

    <!-- Projets -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-metallic-gold/10 rounded-full text-metallic-gold font-semibold text-sm uppercase tracking-wider mb-4">
                    <i class="fas fa-newspaper mr-2"></i>Réalisations
                </span>
                <h2 class="text-4xl md:text-5xl font-bold mt-4 mb-6 font-poppins text-industrial-blue">
                    Réalisations & Expertises
                </h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Découvrez nos derniers projets et articles techniques
                </p>
            </div>
            
            <!-- Carrousel des réalisations -->
            <div id="projects-slider-container" class="relative">
                <div class="swiper projects-slider !overflow-visible pb-16" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <!-- Carte 1 -->
                    <div class="swiper-slide group">
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden h-full">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('images/projects/panneau.jpg') }}" 
                                     alt="Centrale solaire" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute top-4 right-4 bg-gradient-to-r from-metallic-gold to-yellow-400 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                    <i class="fas fa-bolt mr-1"></i>Projet
                                </div>
            
                            </div>
                            <div class="p-8">
                                <h3 class="text-2xl font-bold mb-3 group-hover:text-metallic-gold transition-colors text-industrial-blue">
                                    Mise en service d'une centrale solaire
                                </h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    Installation de 5MWc en hybridation avec le réseau existant pour réduire la dépendance aux générateurs diesel.
                                </p>
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-metallic-gold/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-solar-panel text-metallic-gold text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-500">Énergie solaire</span>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carte 2 -->
                    <div class="swiper-slide group">
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden h-full">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('images/projects/projet 10.jpg') }}" 
                                     alt="Maintenance industrielle" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute top-4 right-4 bg-industrial-blue text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                    <i class="fas fa-bolt mr-1"></i>Projet
                                </div>
                               
                               
                            </div>
                            <div class="p-8">
                                <h3 class="text-2xl font-bold mb-3 group-hover:text-metallic-gold transition-colors text-industrial-blue">
                                    Réparation d'une Machine à Injection
                                </h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                    Diagnostic et réparation d'une machine à injection, incluant l'identification de pannes, le remplacement de composants défaillants, et l'ajustement des réglages pour un rendement optimal.
                                </p>
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-metallic-gold/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-robot text-metallic-gold text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-500">Maintenance</span>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Carte 3 -->
                    <div class="swiper-slide group">
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden h-full">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('images/projects/scie-a-metaux.jpg') }}" 
                                     alt="Maintenance industrielle" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute top-4 right-4 bg-gradient-to-r from-metallic-gold to-yellow-400 text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                    <i class="fas fa-bolt mr-1"></i>Projet
                                </div>
                                
                            </div>
                            <div class="p-8">
                                <h3 class="text-2xl font-bold mb-3 group-hover:text-metallic-gold transition-colors text-industrial-blue">
                                    Réparation d'une Scie à Métaux
                                </h3>
                                <p class="text-gray-600 mb-4 leading-relaxed">
                                Réparation d'une scie à métaux, incluant le diagnostic des problèmes de coupe, le remplacement de lames et l'ajustement des paramètres pour des coupes précises.
                                </p>
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-metallic-gold/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-cogs text-metallic-gold text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-500">Réparation</span>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                    <!-- Carte 4 -->
                    <div class="swiper-slide group">
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden h-full">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('images/projects/projet 11.jpg') }}" 
                                     alt="Maintenance industrielle" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute top-4 right-4 bg-industrial-blue text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                    <i class="fas fa-bolt mr-1"></i>Projet
                                </div>
                              
                            </div>
                            <div class="p-8">
                                <h3 class="text-2xl font-bold mb-3 group-hover:text-metallic-gold transition-colors text-industrial-blue">
                                    Réparation d'une Presse Métallique
                                </h3>
                                    <p class="text-gray-600 mb-4 leading-relaxed">
                                   Intervention sur une presse métallique pour assurer son bon fonctionnement, incluant la vérification des mécanismes et le remplacement de pièces usées.
                                    </p>
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-metallic-gold/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-cogs text-metallic-gold text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-500">Réparation</span>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- Carte 5 -->
                    <div class="swiper-slide group">
                        <div class="bg-white rounded-2xl shadow-xl hover:shadow-2xl transition-all duration-500 overflow-hidden h-full">
                            <div class="relative h-64 overflow-hidden">
                                <img src="{{ asset('images/projects/projet-0.png') }}" 
                                     alt="Installation d'une Machine" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent"></div>
                                <div class="absolute top-4 right-4 bg-industrial-blue text-white px-4 py-2 rounded-full text-sm font-semibold shadow-lg">
                                    <i class="fas fa-bolt mr-1"></i>Projet
                                </div>
                              
                            </div>
                            <div class="p-8">
                                <h3 class="text-2xl font-bold mb-3 group-hover:text-metallic-gold transition-colors text-industrial-blue">
                                    Installation d'une Machine à Grillage
                                </h3>
                                    <p class="text-gray-600 mb-4 leading-relaxed">
                                   Mise en place d'une machine à grillage pour la production de grilles métalliques, incluant le montage, les réglages techniques et la formation du personnel à son utilisation.
                                <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                    <div class="flex items-center space-x-2">
                                        <div class="w-8 h-8 bg-metallic-gold/10 rounded-full flex items-center justify-center">
                                            <i class="fas fa-cogs text-metallic-gold text-sm"></i>
                                        </div>
                                        <span class="text-sm text-gray-500">Installation</span>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>


                </div>
                
                <!-- Pagination et navigation -->
                <div class="swiper-pagination !relative !bottom-0 mt-8"></div>
                <div class="swiper-button-prev !text-metallic-gold after:!text-2xl"></div>
                <div class="swiper-button-next !text-metallic-gold after:!text-2xl"></div>
            </div>
            
            <div class="text-center mt-12">
                <a href="/projects" class="group relative inline-flex items-center px-8 py-4 overflow-hidden rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 bg-industrial-blue text-white">
                    <span class="relative flex items-center">
                        <i class="fas fa-briefcase mr-3 group-hover:rotate-12 transition-transform"></i>
                        Toutes nos réalisations
                    </span>
                </a>
            </div>
        </div>
    </section>

    <!-- Témoignages clients - Nouvelle section -->
    <section class="py-24 lg:py-32 bg-light-gray">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="inline-block px-4 py-2 bg-metallic-gold/10 rounded-full text-metallic-gold font-semibold text-sm uppercase tracking-wider mb-4">
                    <i class="fas fa-comment-dots mr-2"></i>Témoignages
                </span>
                <h2 class="text-4xl md:text-5xl font-bold mt-4 mb-6 font-poppins text-industrial-blue">
                    Ce que disent nos <span class="text-metallic-gold">clients</span>
                </h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto"></div>
            </div>
            
            <!-- Carrousel des témoignages -->
            <div class="relative">
                <div class="swiper testimonials-slider !overflow-visible pb-16" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <!-- Témoignage 1 -->
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl shadow-xl p-8 relative">
                            <i class="fas fa-quote-right absolute top-8 right-8 text-6xl text-metallic-gold/10"></i>
                            <div class="flex items-center mb-6">
                                <img src="{{ asset('images/testimonials/client-1.jpg') }}" 
                                     alt="Client" 
                                     class="w-16 h-16 rounded-full object-cover border-4 border-metallic-gold/20">
                                <div class="ml-4">
                                    <h4 class="font-bold text-lg text-industrial-blue">Jean Dupont</h4>
                                    <p class="text-sm text-gray-500">Directeur Technique</p>
                                </div>
                            </div>
                            <p class="text-gray-600 leading-relaxed">
                                "NEUTRON-Mali a transformé notre approche de la maintenance. Leur expertise et leur réactivité nous ont permis d'atteindre un taux de disponibilité de 98% sur nos équipements critiques."
                            </p>
                            <div class="flex items-center mt-4">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-metallic-gold text-sm"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                    
                    <!-- Témoignage 2 -->
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl shadow-xl p-8 relative">
                            <i class="fas fa-quote-right absolute top-8 right-8 text-6xl text-metallic-gold/10"></i>
                            <div class="flex items-center mb-6">
                                <img src="{{ asset('images/testimonials/client-2.jpg') }}" 
                                     alt="Client" 
                                     class="w-16 h-16 rounded-full object-cover border-4 border-metallic-gold/20">
                                <div class="ml-4">
                                    <h4 class="font-bold text-lg text-industrial-blue">Marie Koné</h4>
                                    <p class="text-sm text-gray-500">Responsable Énergie</p>
                                </div>
                            </div>
                            <p class="text-gray-600 leading-relaxed">
                                "Grâce à leur solution solaire hybride, nous avons réduit notre facture énergétique de 15% et notre empreinte carbone de 20%. Un partenaire de confiance pour notre transition énergétique."
                            </p>
                            <div class="flex items-center mt-4">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-metallic-gold text-sm"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                    
                    <!-- Témoignage 3 -->
                    <div class="swiper-slide">
                        <div class="bg-white rounded-2xl shadow-xl p-8 relative">
                            <i class="fas fa-quote-right absolute top-8 right-8 text-6xl text-metallic-gold/10"></i>
                            <div class="flex items-center mb-6">
                                <img src="{{ asset('images/testimonials/client-3.jpg') }}" 
                                     alt="Client" 
                                     class="w-16 h-16 rounded-full object-cover border-4 border-metallic-gold/20">
                                <div class="ml-4">
                                    <h4 class="font-bold text-lg text-industrial-blue">Amadou Diallo</h4>
                                    <p class="text-sm text-gray-500">Chef de Projet</p>
                                </div>
                            </div>
                            <p class="text-gray-600 leading-relaxed">
                                "La formation de nos équipes par NEUTRON-Mali a été un véritable succès. Nos techniciens sont maintenant autonomes et compétents sur les équipements les plus modernes."
                            </p>
                            <div class="flex items-center mt-4">
                                @for($i = 0; $i < 5; $i++)
                                    <i class="fas fa-star text-metallic-gold text-sm"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Pagination -->
                <div class="swiper-pagination !relative !bottom-0 mt-8"></div>
            </div>
        </div>
    </section>

    <!-- Call-to-Action Final amélioré -->
    <section class="relative py-24 lg:py-32 overflow-hidden bg-gradient-to-br from-industrial-blue to-blue-900">
        <!-- Éléments décoratifs animés -->
        <div class="absolute inset-0">
            <div class="absolute top-0 left-0 w-full h-64 bg-gradient-to-b from-white/5 to-transparent"></div>
            <div class="absolute bottom-0 left-0 w-full h-64 bg-gradient-to-t from-white/5 to-transparent"></div>
            
            <!-- Cercles animés -->
            <div class="absolute top-20 left-20 w-64 h-64 border-2 border-white/5 rounded-full animate-ping-slow"></div>
            <div class="absolute bottom-20 right-20 w-96 h-96 border-2 border-white/5 rounded-full animate-ping-slower"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-32 h-32 bg-metallic-gold/5 rounded-full blur-3xl"></div>
        </div>
        
        <div class="relative z-10 container mx-auto px-4 text-center">
            <div data-aos="fade-up">
                <!-- Badge -->
                <span class="inline-block px-4 py-2 bg-white/10 backdrop-blur-lg rounded-full text-metallic-gold font-semibold text-sm uppercase tracking-wider border border-white/20 mb-8">
                    <i class="fas fa-rocket mr-2"></i>Prêt à passer à l'action ?
                </span>
                
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold mt-4 mb-6 text-white font-poppins leading-tight">
                    Prêt à faire de NEUTRON-Mali<br>votre <span class="text-gradient bg-clip-text text-transparent bg-gradient-to-r from-metallic-gold to-yellow-400">avantage concurrentiel</span> ?
                </h2>
                
                <p class="text-xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed">
                    Discutons de vos objectifs et transformons vos défis en opportunités de croissance
                </p>
                
                <!-- Boutons et contacts -->
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-12">
                    <a href="/contact" class="group relative px-10 py-5 overflow-hidden rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-2xl text-lg">
                        <span class="absolute inset-0 bg-gradient-to-r from-metallic-gold to-yellow-400"></span>
                        <span class="absolute inset-0 bg-gradient-to-r from-amber-600 to-metallic-gold opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                        <span class="relative flex items-center text-white">
                            <i class="fas fa-file-signature mr-3 group-hover:rotate-12 transition-transform"></i>
                            Demander une étude personnalisée
                        </span>
                    </a>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-4 text-white bg-white/5 backdrop-blur-lg rounded-2xl px-6 py-3">
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-metallic-gold/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-phone text-metallic-gold"></i>
                            </div>
                            <span>+223 93 76 22 38</span>
                        </div>
                        <div class="hidden sm:block w-px h-6 bg-white/20"></div>
                        <div class="flex items-center space-x-2">
                            <div class="w-10 h-10 bg-metallic-gold/20 rounded-full flex items-center justify-center">
                                <i class="fas fa-envelope text-metallic-gold"></i>
                            </div>
                            <span>contact@neutron-mali.ml</span>
                        </div>
                    </div>
                </div>
                
                <!-- Engagements -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                    <div class="group" data-aos="fade-up" data-aos-delay="100">
                        <div class="w-20 h-20 mx-auto bg-gradient-to-br from-metallic-gold to-yellow-400 rounded-2xl flex items-center justify-center mb-4 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                            <i class="fas fa-clock text-white text-2xl"></i>
                        </div>
                        <p class="text-white font-semibold text-lg">Réponse sous 24h</p>
                        <p class="text-gray-400 text-sm">Garantie de réactivité</p>
                    </div>
                    <div class="group" data-aos="fade-up" data-aos-delay="200">
                        <div class="w-20 h-20 mx-auto bg-gradient-to-br from-metallic-gold to-yellow-400 rounded-2xl flex items-center justify-center mb-4 transform group-hover:scale-110 group-hover:-rotate-6 transition-all duration-300">
                            <i class="fas fa-user-tie text-white text-2xl"></i>
                        </div>
                        <p class="text-white font-semibold text-lg">Expert dédié</p>
                        <p class="text-gray-400 text-sm">Un interlocuteur unique</p>
                    </div>
                    <div class="group" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-20 h-20 mx-auto bg-gradient-to-br from-metallic-gold to-yellow-400 rounded-2xl flex items-center justify-center mb-4 transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                            <i class="fas fa-chart-line text-white text-2xl"></i>
                        </div>
                        <p class="text-white font-semibold text-lg">Diagnostic gratuit</p>
                        <p class="text-gray-400 text-sm">Analyse personnalisée</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Styles additionnels -->
<style>
@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-20px); }
}

@keyframes float-random {
    0%, 100% { transform: translateY(0px) translateX(0px); }
    25% { transform: translateY(-30px) translateX(15px); }
    50% { transform: translateY(-50px) translateX(-15px); }
    75% { transform: translateY(-30px) translateX(10px); }
}

@keyframes expand {
    0% { transform: scaleX(0); }
    100% { transform: scaleX(1); }
}

@keyframes ping-slow {
    0% { transform: scale(1); opacity: 1; }
    100% { transform: scale(1.5); opacity: 0; }
}

@keyframes ping-slower {
    0% { transform: scale(1); opacity: 1; }
    100% { transform: scale(2); opacity: 0; }
}

@keyframes spin-slow {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

.animate-float {
    animation: float 6s ease-in-out infinite;
}

.animate-float-random {
    animation: float-random 15s ease-in-out infinite;
}

.animate-expand {
    animation: expand 1.5s ease-out forwards;
}

.animate-ping-slow {
    animation: ping-slow 4s cubic-bezier(0, 0, 0.2, 1) infinite;
}

.animate-ping-slower {
    animation: ping-slower 6s cubic-bezier(0, 0, 0.2, 1) infinite;
}

.animate-spin-slow {
    animation: spin-slow 10s linear infinite;
}

/* Counter styles */
.counter {
    display: inline-block;
    min-width: 60px;
    text-align: right;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .swiper-button-prev,
    .swiper-button-next {
        display: none !important;
    }
}

/* Correction pour les badges */
.bg-white\\/10 {
    background-color: rgba(255, 255, 255, 0.1);
}

/* Animations pour les partenaires */
.partner-slider .swiper-slide {
    transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
}

.partner-slider .swiper-slide-active {
    transform: scale(1.02);
    z-index: 10;
}

.partner-slider .swiper-slide-active .bg-white {
    box-shadow: 0 20px 40px rgba(200, 162, 58, 0.15);
    border: 2px solid rgba(200, 162, 58, 0.3);
}

.partner-slider img {
    transition: all 0.8s ease;
    max-height: 100%;
    max-width: 100%;
}

.partner-slider .swiper-slide-active img {
    transform: scale(1.05);
    filter: grayscale(0%) !important;
}

/* Effet de flottement pour les logos */
@keyframes float-logo {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-3px); }
}

.partner-slider .swiper-slide:not(.swiper-slide-active) img {
    animation: float-logo 3s ease-in-out infinite;
}

/* Conteneur pour éviter les débordements */
.partner-slider .swiper-slide > div {
    overflow: hidden;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize AOS
    AOS.init({
        duration: 800,
        once: true,
        offset: 100
    });
    
    // Partner Slider
    const partnerSlider = new Swiper('.partner-slider', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 2500,
            disableOnInteraction: false,
            pauseOnMouseEnter: true,
        },
        speed: 800,
        effect: 'slide',
        breakpoints: {
            640: {
                slidesPerView: 2,
                spaceBetween: 40,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 50,
            },
        },
        pagination: {
            el: '.partner-slider ~ .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.partner-slider ~ .swiper-button-next',
            prevEl: '.partner-slider ~ .swiper-button-prev',
        },
    });
    
    // Projects Slider
    const projectsSlider = new Swiper('.projects-slider', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 4000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '#projects-slider-container .swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '#projects-slider-container .swiper-button-next',
            prevEl: '#projects-slider-container .swiper-button-prev',
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },
    });
    
    // Testimonials Slider
    const testimonialsSlider = new Swiper('.testimonials-slider', {
        slidesPerView: 1,
        spaceBetween: 30,
        loop: true,
        autoplay: {
            delay: 5000,
            disableOnInteraction: false,
        },
        pagination: {
            el: '.testimonials-slider ~ .swiper-pagination',
            clickable: true,
        },
        breakpoints: {
            768: {
                slidesPerView: 2,
                spaceBetween: 30,
            },
            1024: {
                slidesPerView: 3,
                spaceBetween: 30,
            },
        },
    });
    
    // Smooth scroll pour les ancres
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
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
});
</script>
@endsection