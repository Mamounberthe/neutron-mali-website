@extends('layouts.app')

@section('title', 'Maintenance Industrielle - NEUTRON-Mali')
@section('description', 'NEUTRON-Mali - Maintenance industrielle de pointe pour les mines d\'or au Mali. Maximisez la disponibilité et la durée de vie de vos équipements critiques.')

@section('content')
<!-- Hero Section -->
<section class="relative h-[60vh] min-h-[500px] flex items-center justify-center overflow-hidden pt-20">
    <!-- Background Image -->
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/projects/projet 10.jpg') }}" alt="Maintenance industrielle" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 container mx-auto px-4 text-center text-white">
        <div class="max-w-4xl mx-auto" data-aos="fade-up">
            <!-- Ajout de la navigation comme dans about -->
            <nav class="flex justify-center items-center space-x-2 text-sm mb-6">
                <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
                <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                <span class="text-metallic-gold">Maintenance Industrielle</span>
            </nav>
            
            <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight font-poppins">
                Garantir la fiabilité de votre outil de production
            </h1>
            <p class="text-2xl md:text-3xl text-metallic-gold font-semibold mb-8">
                C'est notre mission
            </p>
            <p class="text-xl text-gray-200">
                Une expertise reconnue pour maximiser la performance de vos équipements miniers
            </p>
        </div>
    </div>
</section>

<!-- Services Detail Section -->
<section class="py-20 lg:py-32 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Nos Services</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                Des solutions sur mesure pour votre <span class="text-gradient">performance</span>
            </h2>
            <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Chaque service est conçu pour transformer un défi technique en avantage compétitif
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
            <!-- Service 1 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="flex items-start space-x-6">
                    <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-search text-3xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                            Audit & Analyse
                        </h3>
                        <p class="text-lg font-semibold mb-4" style="color: #C8A23A;">
                            Anticipez les pannes avant qu'elles ne surviennent
                        </p>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Notre approche d'audit complet identifie les points de vulnérabilité de vos équipements et établit un plan d'action préventif personnalisé.
                        </p>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Diagnostic vibrationnel et thermographique</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Analyse des huiles et des fluides</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Rapport détaillé avec recommandations</span>
                            </li>
                        </ul>
                        <a href="/contact?service=audit" class="btn-premium inline-flex items-center px-6 py-3 bg-industrial-blue hover:bg-industrial-blue/90 text-white rounded-lg font-semibold transition-all">
                            <i class="fas fa-calendar-check mr-2"></i>
                            Demander un audit
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Service 2 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="flex items-start space-x-6">
                    <div class="w-20 h-20 bg-metallic-gold rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-shield-alt text-3xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                            Maintenance Préventive & Prédictive
                        </h3>
                        <p class="text-lg font-semibold mb-4" style="color: #C8A23A;">
                            Maximisez la durée de vie de vos actifs
                        </p>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Nos programmes de maintenance intelligents combinent planification systématique et surveillance continue pour optimiser la disponibilité.
                        </p>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Planification sur mesure 24/7</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Capteurs IoT et monitoring en temps réel</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Réduction des coûts de 15-30%</span>
                            </li>
                        </ul>
                        <a href="/contact?service=preventive" class="btn-premium inline-flex items-center px-6 py-3 bg-metallic-gold hover:bg-yellow-600 text-white rounded-lg font-semibold transition-all">
                            <i class="fas fa-cogs mr-2"></i>
                            Optimiser ma maintenance
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Service 3 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="flex items-start space-x-6">
                    <div class="w-20 h-20 bg-red-600 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-ambulance text-3xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                            Interventions Correctives d'Urgence
                        </h3>
                        <p class="text-lg font-semibold mb-4" style="color: #C8A23A;">
                            Minimisez vos temps d'arrêt, 24h/24
                        </p>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Notre équipe d'intervention d'urgence est mobilisable en permanence pour diagnostic et réparation rapide de vos équipements critiques.
                        </p>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Intervention sur site en 4h maximum</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Pièces de rechange en stock local</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Techniciens spécialisés certifiés</span>
                            </li>
                        </ul>
                        <a href="tel:+223 93 76 22 38" class="btn-premium inline-flex items-center px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition-all">
                            <i class="fas fa-phone-alt mr-2"></i>
                            Urgence 24/7
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Service 4 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-start space-x-6">
                    <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-graduation-cap text-3xl text-white"></i>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                            Formation Technique
                        </h3>
                        <p class="text-lg font-semibold mb-4" style="color: #C8A23A;">
                            Développez l'autonomie et la compétence de vos équipes
                        </p>
                        <p class="text-gray-600 mb-6 leading-relaxed">
                            Nos programmes de formation sur mesure transfèrent notre expertise à vos équipes pour une autonomie durable et une montée en compétences.
                        </p>
                        <ul class="space-y-3 mb-6">
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Formations théoriques et pratiques</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Certifications internationales</span>
                            </li>
                            <li class="flex items-center space-x-3">
                                <i class="fas fa-check-circle text-metallic-gold"></i>
                                <span class="text-gray-700">Support post-formation inclus</span>
                            </li>
                        </ul>
                        <a href="/contact?service=formation" class="btn-premium inline-flex items-center px-6 py-3 bg-industrial-blue hover:bg-industrial-blue/90 text-white rounded-lg font-semibold transition-all">
                            <i class="fas fa-users mr-2"></i>
                            Former mes équipes
                        </a>
                    </div>
                </div>
            </div>
        </div> <!-- Fin de grid -->
    </div> <!-- Fin de container -->
</section> <!-- Fin de Services Detail Section -->

<!-- Interactive Demo Section -->
<section class="py-20 lg:py-32 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Démonstration</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                Visualisez notre <span class="text-gradient">approche intelligente</span>
            </h2>
            <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Découvrez comment nos solutions transforment vos opérations de maintenance
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Before/After Comparison -->
            <div class="bg-white rounded-2xl shadow-lg p-8 card-premium" data-aos="fade-right">
                <h3 class="text-2xl font-bold mb-6 font-poppins" style="color: #0B1F3A;">Maintenance Prédictive vs Réactive</h3>
                
                <div class="space-y-6">
                    <!-- Before -->
                    <div class="border-l-4 border-red-500 pl-6">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-exclamation-triangle text-red-500"></i>
                            </div>
                            <h4 class="font-semibold text-red-600">Approche Réactive (Avant)</h4>
                        </div>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-times text-red-500 mr-2 mt-1"></i> Pannes imprévues et coûteuses</li>
                            <li class="flex items-start"><i class="fas fa-times text-red-500 mr-2 mt-1"></i> Temps d'arrêt prolongés</li>
                            <li class="flex items-start"><i class="fas fa-times text-red-500 mr-2 mt-1"></i> Maintenance curative uniquement</li>
                            <li class="flex items-start"><i class="fas fa-times text-red-500 mr-2 mt-1"></i> Coûts de réaction élevés</li>
                        </ul>
                    </div>
                    
                    <!-- Arrow -->
                    <div class="flex justify-center">
                        <div class="w-12 h-12 bg-metallic-gold rounded-full flex items-center justify-center animate-pulse">
                            <i class="fas fa-arrow-right text-white"></i>
                        </div>
                    </div>
                    
                    <!-- After -->
                    <div class="border-l-4 border-green-500 pl-6">
                        <div class="flex items-center mb-2">
                            <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-check-circle text-green-500"></i>
                            </div>
                            <h4 class="font-semibold text-green-600">Approche Prédictive (Après)</h4>
                        </div>
                        <ul class="space-y-2 text-gray-600">
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i> Anticipation des pannes</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i> Disponibilité optimisée</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i> Maintenance planifiée</li>
                            <li class="flex items-start"><i class="fas fa-check text-green-500 mr-2 mt-1"></i> Économies de 15-30%</li>
                        </ul>
                    </div>
                </div>
            </div>
            
            <!-- Interactive Flow Diagram -->
            <div class="bg-white rounded-2xl shadow-lg p-8 card-premium" data-aos="fade-left">
                <h3 class="text-2xl font-bold mb-6 font-poppins" style="color: #0B1F3A;">Notre Processus Intelligent</h3>
                
                <div class="space-y-4">
                    <!-- Step 1 -->
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-industrial-blue rounded-full flex items-center justify-center text-white font-bold group-hover:bg-metallic-gold transition-colors">
                            1
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold mb-1">Collecte de Données</h4>
                            <p class="text-gray-600 text-sm">Capteurs IoT et monitoring continu</p>
                        </div>
                    </div>
                    
                    <!-- Arrow -->
                    <div class="flex justify-center">
                        <i class="fas fa-chevron-down text-metallic-gold animate-bounce"></i>
                    </div>
                    
                    <!-- Step 2 -->
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-industrial-blue rounded-full flex items-center justify-center text-white font-bold group-hover:bg-metallic-gold transition-colors">
                            2
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold mb-1">Analyse IA</h4>
                            <p class="text-gray-600 text-sm">Algorithmes prédictifs et machine learning</p>
                        </div>
                    </div>
                    
                    <!-- Arrow -->
                    <div class="flex justify-center">
                        <i class="fas fa-chevron-down text-metallic-gold animate-bounce"></i>
                    </div>
                    
                    <!-- Step 3 -->
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-industrial-blue rounded-full flex items-center justify-center text-white font-bold group-hover:bg-metallic-gold transition-colors">
                            3
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold mb-1">Planification Optimale</h4>
                            <p class="text-gray-600 text-sm">Interventions au moment optimal</p>
                        </div>
                    </div>
                    
                    <!-- Arrow -->
                    <div class="flex justify-center">
                        <i class="fas fa-chevron-down text-metallic-gold animate-bounce"></i>
                    </div>
                    
                    <!-- Step 4 -->
                    <div class="flex items-center group">
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center text-white font-bold">
                            ✓
                        </div>
                        <div class="ml-4 flex-1">
                            <h4 class="font-semibold mb-1 text-green-600">Résultats Optimaux</h4>
                            <p class="text-gray-600 text-sm">Performance maximale, coûts minimaux</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Expertise Section -->
<section class="py-20 lg:py-32 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Expertise</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                Domaines d'<span class="text-gradient">excellence</span>
            </h2>
            <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-cogs text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">Équipements Lourds</h3>
                <p class="text-gray-600">
                    Concasseurs, broyeurs, convoyeurs et engins miniers
                </p>
            </div>
            
            <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-bolt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">Systèmes Électriques</h3>
                <p class="text-gray-600">
                    Réseaux haute tension, automatisation et contrôle
                </p>
            </div>
            
            <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-wrench text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">Mécanique</h3>
                <p class="text-gray-600">
                    Systèmes hydrauliques, pompes et moteurs industriels
                </p>
            </div>
            
            <div class="text-center group" data-aos="fade-up" data-aos-delay="400">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-microchip text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">Automatisation</h3>
                <p class="text-gray-600">
                    PLC, SCADA et systèmes de contrôle industriels
                </p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 lg:py-32" style="background: linear-gradient(135deg, #0B1F3A 0%, #1a2f4a 100%);">
    <div class="container mx-auto px-4 text-center">
        <div data-aos="fade-up">
            <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-white font-poppins">
                Prêt à optimiser votre <span class="text-metallic-gold">disponibilité opérationnelle</span> ?
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto mb-12 leading-relaxed">
                Nos experts analysent gratuitement vos besoins et vous proposent une solution sur mesure pour maximiser la performance de vos équipements
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/contact" class="btn-premium inline-flex items-center px-10 py-4 bg-metallic-gold hover:bg-yellow-600 text-white rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 text-lg">
                    <i class="fas fa-rocket mr-3"></i>
                    Demander une expertise gratuite
                </a>
                <a href="/projects" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 border-2 border-white text-white hover:bg-blue-900 hover:border-blue-900 inline-flex items-center justify-center">
                    <i class="fas fa-briefcase mr-3"></i>
                    Voir nos réalisations
                </a>
            </div>
        </div>
    </div>
</section>
@endsection