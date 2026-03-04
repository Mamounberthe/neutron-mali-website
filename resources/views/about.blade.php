@extends('layouts.app')

@section('title', 'À Propos - NEUTRON-Mali | Maintenance Industrielle Minière')
@section('description', 'Découvrez NEUTRON-Mali - Notre mission, vision, valeurs et expertise en maintenance industrielle minière au Mali. Plus de 10 ans d\'expérience au service des mines d\'or.')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/projects/projet 9.jpg') }}" 
                 alt="Site minier moderne" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
        </div>
        
        <div class="relative z-10 container mx-auto px-4 text-center text-white">
            <div data-aos="fade-up">
                <nav class="flex justify-center items-center space-x-2 text-sm mb-6">
                    <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
                    <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-metallic-gold">À Propos</span>
                </nav>
                
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    À Propos de NEUTRON-Mali
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 font-medium max-w-3xl mx-auto">
                    Votre partenaire de confiance pour l'excellence en maintenance industrielle minière
                </p>
            </div>
        </div>
    </section>

    <!-- Mission & Vision Section -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <!-- Mission -->
                <div data-aos="fade-right">
                    <div class="relative mb-8">
                        <div class="w-20 h-20 rounded-xl flex items-center justify-center mb-6" style="background-color: #0B1F3A;">
                            <i class="fas fa-bullseye text-3xl" style="color: #C8A23A;"></i>
                        </div>
                        <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Raison d'Être</span>
                        <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Notre Mission</h2>
                        <div class="w-24 h-1 bg-metallic-gold mb-8"></div>
                    </div>
                    
                    <p class="text-lg leading-relaxed mb-6 text-gray-600">
                        Garantir la performance opérationnelle et la durabilité des installations minières à travers des services de maintenance industrielle d'excellence, adaptés aux réalités du contexte malien.
                    </p>
                    
                    <p class="text-lg leading-relaxed text-gray-600">
                        Nous nous engageons à être le partenaire stratégique qui permet à nos clients d'atteindre leurs objectifs de production avec un maximum de fiabilité et de sécurité.
                    </p>
                    
                    <div class="mt-8 p-6 rounded-xl" style="background-color: rgba(200, 162, 58, 0.05);">
                        <div class="flex items-start space-x-4">
                            <i class="fas fa-quote-left text-4xl text-metallic-gold opacity-30"></i>
                            <p class="text-lg italic text-gray-700">
                                "Notre mission va au-delà de la simple maintenance - nous contribuons activement à la réussite de nos clients."
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Vision -->
                <div data-aos="fade-left">
                    <div class="relative mb-8">
                        <div class="w-20 h-20 rounded-xl flex items-center justify-center mb-6" style="background-color: #0B1F3A;">
                            <i class="fas fa-eye text-3xl" style="color: #C8A23A;"></i>
                        </div>
                        <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Ambition</span>
                        <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Notre Vision</h2>
                        <div class="w-24 h-1 bg-metallic-gold mb-8"></div>
                    </div>
                    
                    <p class="text-lg leading-relaxed mb-6 text-gray-600">
                        Devenir la référence en maintenance industrielle minière en Afrique de l'Ouest, reconnue pour notre expertise technique, notre fiabilité et notre capacité à créer de la valeur pour nos clients.
                    </p>
                    
                    <p class="text-lg leading-relaxed text-gray-600">
                        Nous aspirons à transformer les défis de maintenance en opportunités d'optimisation pour l'industrie minière africaine.
                    </p>
                    
                    <div class="grid grid-cols-2 gap-4 mt-8">
                        <div class="text-center p-4 rounded-lg border border-gray-200">
                            <div class="text-3xl font-bold text-metallic-gold mb-2">2025</div>
                            <p class="text-sm text-gray-600">Leader régional</p>
                        </div>
                        <div class="text-center p-4 rounded-lg border border-gray-200">
                            <div class="text-3xl font-bold text-metallic-gold mb-2">100%</div>
                            <p class="text-sm text-gray-600">Satisfaction client</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Valeurs Section -->
    <section class="py-24 lg:py-32" style="background-color: #F5F5F5;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre ADN</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Nos Valeurs</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Les principes qui guident chaque action et décision chez NEUTRON-Mali
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Excellence -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110" style="background-color: #0B1F3A;">
                        <i class="fas fa-award text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Excellence</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous visons l'excellence dans chaque intervention, chaque conseil et chaque relation avec nos clients.
                    </p>
                </div>

                <!-- Intégrité -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110" style="background-color: #0B1F3A;">
                        <i class="fas fa-handshake text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Intégrité</h3>
                    <p class="text-gray-600 leading-relaxed">
                        La transparence et l'honnêteté sont les fondements de notre relation avec les clients et partenaires.
                    </p>
                </div>

                <!-- Innovation -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110" style="background-color: #0B1F3A;">
                        <i class="fas fa-lightbulb text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Innovation</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nous intégrons constamment les nouvelles technologies et méthodes pour optimiser nos interventions.
                    </p>
                </div>

                <!-- Sécurité -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110" style="background-color: #0B1F3A;">
                        <i class="fas fa-shield-alt text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Sécurité</h3>
                    <p class="text-gray-600 leading-relaxed">
                        La sécurité de nos équipes et des installations clients est notre priorité absolue.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Timeline Interactive Section -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Histoire</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">10 Ans d'Excellence</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
            </div>

            <div class="relative">
                <!-- Timeline Line -->
                <div class="absolute left-1/2 transform -translate-x-1/2 w-1 h-full bg-gradient-to-b from-metallic-gold to-industrial-blue"></div>
                
                <!-- Timeline Items -->
                <div class="space-y-12">
                    <!-- 2014 -->
                    <div class="flex items-center" data-aos="fade-right">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-premium">
                                <h3 class="text-2xl font-bold mb-2" style="color: #0B1F3A;">2014</h3>
                                <p class="text-metallic-gold font-semibold mb-2">Fondation</p>
                                <p class="text-gray-600">Création de NEUTRON-Mali avec une mission : l'excellence en maintenance industrielle</p>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-metallic-gold rounded-full flex items-center justify-center z-10">
                            <i class="fas fa-flag text-white"></i>
                        </div>
                        <div class="w-1/2 pl-8"></div>
                    </div>
                    
                    <!-- 2018 -->
                    <div class="flex items-center" data-aos="fade-left">
                        <div class="w-1/2 pr-8"></div>
                        <div class="w-12 h-12 bg-industrial-blue rounded-full flex items-center justify-center z-10">
                            <i class="fas fa-award text-white"></i>
                        </div>
                        <div class="w-1/2 pl-8">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-premium">
                                <h3 class="text-2xl font-bold mb-2" style="color: #0B1F3A;">2018</h3>
                                <p class="text-metallic-gold font-semibold mb-2">Premier Grand Contrat</p>
                                <p class="text-gray-600">Partenariat stratégique avec une majeure internationale de l'industrie minière</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- 2021 -->
                    <div class="flex items-center" data-aos="fade-right">
                        <div class="w-1/2 pr-8 text-right">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-premium">
                                <h3 class="text-2xl font-bold mb-2" style="color: #0B1F3A;">2021</h3>
                                <p class="text-metallic-gold font-semibold mb-2">Expansion Solaire</p>
                                <p class="text-gray-600">Lancement de la division énergie solaire industrielle</p>
                            </div>
                        </div>
                        <div class="w-12 h-12 bg-green-600 rounded-full flex items-center justify-center z-10">
                            <i class="fas fa-solar-panel text-white"></i>
                        </div>
                        <div class="w-1/2 pl-8"></div>
                    </div>
                    
                    <!-- 2024 -->
                    <div class="flex items-center" data-aos="fade-left">
                        <div class="w-1/2 pr-8"></div>
                        <div class="w-12 h-12 bg-metallic-gold rounded-full flex items-center justify-center z-10">
                            <i class="fas fa-trophy text-white"></i>
                        </div>
                        <div class="w-1/2 pl-8">
                            <div class="bg-white p-6 rounded-xl shadow-lg border border-gray-100 card-premium">
                                <h3 class="text-2xl font-bold mb-2" style="color: #0B1F3A;">2024</h3>
                                <p class="text-metallic-gold font-semibold mb-2">Leader Régional</p>
                                <p class="text-gray-600">Plus de 25 projets majeurs et reconnaissance comme partenaire de référence</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-24 lg:py-32" style="background-color: #F5F5F5;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Équipe</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Les Experts au Service de Votre Succès</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Une équipe d'experts passionnés, dédiés à l'excellence opérationnelle
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Team Member 1 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                    <div class="relative mb-6 overflow-hidden rounded-2xl">
                        <div class="w-48 h-48 mx-auto bg-gradient-to-br from-industrial-blue to-metallic-gold flex items-center justify-center">
                            <i class="fas fa-user-tie text-6xl text-white"></i>
                        </div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Directeur Technique</h3>
                    <p class="text-metallic-gold font-medium mb-3">15+ ans d'expérience</p>
                    <p class="text-gray-600 text-sm">Spécialiste en systèmes complexes et optimisation industrielle</p>
                </div>

                <!-- Team Member 2 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                    <div class="relative mb-6 overflow-hidden rounded-2xl">
                        <div class="w-48 h-48 mx-auto bg-gradient-to-br from-green-600 to-emerald-500 flex items-center justify-center">
                            <i class="fas fa-user-tie text-6xl text-white"></i>
                        </div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Directeur Énergie</h3>
                    <p class="text-metallic-gold font-medium mb-3">Expert solaire industriel</p>
                    <p class="text-gray-600 text-sm">Conception et réalisation de projets solaires de grande envergure</p>
                </div>

                <!-- Team Member 3 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                    <div class="relative mb-6 overflow-hidden rounded-2xl">
                        <div class="w-48 h-48 mx-auto bg-gradient-to-br from-metallic-gold to-yellow-500 flex items-center justify-center">
                            <i class="fas fa-user-tie text-6xl text-white"></i>
                        </div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Directeur Operations</h3>
                    <p class="text-metallic-gold font-medium mb-3">12+ ans d'expérience</p>
                    <p class="text-gray-600 text-sm">Gestion d'opérations complexes et coordination terrain</p>
                </div>

                <!-- Team Member 4 -->
                <div class="text-center group" data-aos="fade-up" data-aos-delay="400">
                    <div class="relative mb-6 overflow-hidden rounded-2xl">
                        <div class="w-48 h-48 mx-auto bg-gradient-to-br from-industrial-blue to-blue-600 flex items-center justify-center">
                            <i class="fas fa-users text-6xl text-white"></i>
                        </div>
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/20 transition-all duration-300"></div>
                    </div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Équipe Technique</h3>
                    <p class="text-metallic-gold font-medium mb-3">25+ techniciens experts</p>
                    <p class="text-gray-600 text-sm">Spécialisés et certifiés pour vos interventions critiques</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Expertise Section -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Savoir-Faire</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Plus de 10 Ans d'Expertise</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Une expérience approfondie au service des plus grandes mines d'or du Mali
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                <!-- Expérience -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl font-bold text-metallic-gold mb-4 counter" data-target="10">0</div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Années d'Expérience</h3>
                    <p class="text-gray-600">Au service de l'industrie minière malienne</p>
                </div>

                <!-- Projets -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-5xl font-bold text-metallic-gold mb-4 counter" data-target="150">0</div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Projets Réalisés</h3>
                    <p class="text-gray-600">Interventions réussies sur tout le territoire</p>
                </div>

                <!-- Clients -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl font-bold text-metallic-gold mb-4 counter" data-target="25">0</div>
                    <h3 class="text-xl font-semibold mb-2" style="color: #0B1F3A;">Clients Satisfaits</h3>
                    <p class="text-gray-600">Partenariats durables et confiance mutuelle</p>
                </div>
            </div>
        </div>
    </section>
    <section class="py-24 lg:py-32" style="background-color: #0B1F3A;">
        <div class="container mx-auto px-4 text-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-6 text-white">Prêt à Collaborer Avec Nous ?</h2>
                <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    Découvrez comment notre expertise peut transformer vos opérations de maintenance industrielle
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
