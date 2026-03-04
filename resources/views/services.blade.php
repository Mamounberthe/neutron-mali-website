@extends('layouts.app')

@section('title', 'Services - NEUTRON-Mali | Maintenance Industrielle Minière')
@section('description', 'Découvrez nos services complets de maintenance industrielle minière au Mali. Maintenance préventive, corrective, audit, formation et intervention d\'urgence 24/7.')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/hero/service-hero.jpg') }}" 
                 alt="Services NEUTRON-Mali" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
        </div>
        
        <div class="relative z-10 container mx-auto px-4 text-center text-white">
            <div data-aos="fade-up">
                <nav class="flex justify-center items-center space-x-2 text-sm mb-6">
                    <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
                    <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-metallic-gold">Services</span>
                </nav>
                
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    Nos Services d'Excellence
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 font-medium max-w-3xl mx-auto">
                    Des solutions complètes pour la performance de vos opérations minières
                </p>
            </div>
        </div>
    </section>

    <!-- Services Grid Section -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Expertise</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Services Complets de Maintenance</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Une gamme complète de services adaptés aux besoins spécifiques de l'industrie minière malienne
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Service 1: Maintenance Préventive -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="h-48 bg-gradient-to-br from-industrial-blue to-industrial-blue/80 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-shield-alt text-3xl" style="color: #C8A23A;"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Maintenance Préventive</h3>
                        <p class="text-gray-600 mb-4">
                            Planification et exécution de programmes de maintenance préventive pour maximiser la disponibilité de vos équipements et prévenir les pannes.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Inspection régulière
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Lubrification programmée
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Remplacement préventif
                            </li>
                        </ul>
                        <a href="/contact" class="inline-flex items-center text-metallic-gold font-semibold hover:scale-105 transition-transform">
                            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 2: Maintenance Corrective -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="h-48 bg-gradient-to-br from-industrial-blue to-industrial-blue/80 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-wrench text-3xl" style="color: #C8A23A;"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Maintenance Corrective</h3>
                        <p class="text-gray-600 mb-4">
                            Diagnostic rapide et réparation efficace de vos équipements en cas de panne, avec un engagement de temps d'intervention minimal.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Diagnostic expert
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Réparation sur site
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Pièces de rechange
                            </li>
                        </ul>
                        <a href="/contact" class="inline-flex items-center text-metallic-gold font-semibold hover:scale-105 transition-transform">
                            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 3: Audit & Optimisation -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="h-48 bg-gradient-to-br from-industrial-blue to-industrial-blue/80 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-chart-line text-3xl" style="color: #C8A23A;"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Audit & Optimisation</h3>
                        <p class="text-gray-600 mb-4">
                            Analyse complète de vos installations et recommandations pour optimiser la performance et réduire les coûts opérationnels.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Audit complet
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Optimisation processus
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Rapport détaillé
                            </li>
                        </ul>
                        <a href="/contact" class="inline-flex items-center text-metallic-gold font-semibold hover:scale-105 transition-transform">
                            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 4: Formation Technique -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="400">
                    <div class="h-48 bg-gradient-to-br from-industrial-blue to-industrial-blue/80 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-graduation-cap text-3xl" style="color: #C8A23A;"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Formation Technique</h3>
                        <p class="text-gray-600 mb-4">
                            Programmes de formation personnalisés pour vos équipes sur la maintenance des équipements miniers et les meilleures pratiques.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Formation théorique
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Pratique sur site
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Certification
                            </li>
                        </ul>
                        <a href="/contact" class="inline-flex items-center text-metallic-gold font-semibold hover:scale-105 transition-transform">
                            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 5: Intervention d'Urgence -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="500">
                    <div class="h-48 bg-gradient-to-br from-industrial-blue to-industrial-blue/80 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-ambulance text-3xl" style="color: #C8A23A;"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Intervention d'Urgence</h3>
                        <p class="text-gray-600 mb-4">
                            Service d'intervention d'urgence 24/7 pour les pannes critiques nécessitant une action immédiate pour minimiser les temps d'arrêt.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Disponible 24/7
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Intervention rapide
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Équipe dédiée
                            </li>
                        </ul>
                        <a href="/contact" class="inline-flex items-center text-metallic-gold font-semibold hover:scale-105 transition-transform">
                            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>

                <!-- Service 6: Installation & Mise en Service -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="600">
                    <div class="h-48 bg-gradient-to-br from-industrial-blue to-industrial-blue/80 flex items-center justify-center">
                        <div class="w-20 h-20 bg-white rounded-full flex items-center justify-center shadow-lg">
                            <i class="fas fa-tools text-3xl" style="color: #C8A23A;"></i>
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Installation & Mise en Service</h3>
                        <p class="text-gray-600 mb-4">
                            Installation complète de nouveaux équipements et mise en service avec formation des équipes pour une transition en douceur.
                        </p>
                        <ul class="space-y-2 mb-6">
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Installation mécanique
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Mise en service
                            </li>
                            <li class="flex items-center text-sm text-gray-600">
                                <i class="fas fa-check-circle text-metallic-gold mr-2"></i>
                                Formation équipes
                            </li>
                        </ul>
                        <a href="/contact" class="inline-flex items-center text-metallic-gold font-semibold hover:scale-105 transition-transform">
                            En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-24 lg:py-32" style="background-color: #F5F5F5;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Approche</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Notre Processus d'Intervention</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Une méthodologie éprouvée pour garantir des résultats optimaux et durables
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Step 1 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold" style="background-color: #C8A23A;">
                        1
                    </div>
                    <h3 class="text-lg font-semibold mb-3" style="color: #0B1F3A;">Analyse Initiale</h3>
                    <p class="text-gray-600 text-sm">
                        Évaluation complète de vos besoins et diagnostic de l'état actuel de vos équipements
                    </p>
                </div>

                <!-- Step 2 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold" style="background-color: #C8A23A;">
                        2
                    </div>
                    <h3 class="text-lg font-semibold mb-3" style="color: #0B1F3A;">Planification</h3>
                    <p class="text-gray-600 text-sm">
                        Élaboration d'un plan d'intervention détaillé avec planning et ressources nécessaires
                    </p>
                </div>

                <!-- Step 3 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold" style="background-color: #C8A23A;">
                        3
                    </div>
                    <h3 class="text-lg font-semibold mb-3" style="color: #0B1F3A;">Exécution</h3>
                    <p class="text-gray-600 text-sm">
                        Réalisation des interventions avec nos équipes techniques spécialisées et équipées
                    </p>
                </div>

                <!-- Step 4 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-6 text-white text-2xl font-bold" style="background-color: #C8A23A;">
                        4
                    </div>
                    <h3 class="text-lg font-semibold mb-3" style="color: #0B1F3A;">Suivi & Optimisation</h3>
                    <p class="text-gray-600 text-sm">
                        Monitoring continu et ajustements pour maintenir la performance optimale
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 lg:py-32" style="background-color: #0B1F3A;">
        <div class="container mx-auto px-4 text-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-6 text-white">Prêt à Optimiser Vos Opérations ?</h2>
                <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    Contactez nos experts dès aujourd'hui pour une consultation gratuite et découvrez comment nous pouvons améliorer votre performance opérationnelle
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center justify-center" style="background-color: #C8A23A; color: white;">
                        <i class="fas fa-calendar-check mr-2"></i>
                        Demander une consultation
                    </a>
                    <a href="/projects" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 border-2 border-white text-white hover:bg-blue-900 hover:border-blue-900 inline-flex items-center justify-center">
                        <i class="fas fa-briefcase mr-2"></i>
                        Voir nos réalisations
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
