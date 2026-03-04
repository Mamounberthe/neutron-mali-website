@extends('layouts.app')

@section('title', 'Partenaires - NEUTRON-Mali | Maintenance Industrielle Minière')
@section('description', 'Découvrez nos partenaires stratégiques dans l\'industrie minière au Mali. NEUTRON-Mali collabore avec les leaders mondiaux pour offrir des services d\'excellence.')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/partners/partner-hero.jpg') }}" 
                 alt="Partenaires NEUTRON-Mali" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
        </div>
        
        <div class="relative z-10 container mx-auto px-4 text-center text-white">
            <div data-aos="fade-up">
                <nav class="flex justify-center items-center space-x-2 text-sm mb-6">
                    <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
                    <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-metallic-gold">Partenaires</span>
                </nav>
                
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    Nos Partenaires de Confiance
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 font-medium max-w-3xl mx-auto">
                    Des collaborations stratégiques pour l'excellence en maintenance industrielle
                </p>
            </div>
        </div>
    </section>

    <!-- Partners Grid Section -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Notre Écosystème</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Leaders Mondiaux de l'Industrie</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Nous collaborons avec les meilleurs fournisseurs et fabricants mondiaux pour garantir la qualité et la fiabilité de nos interventions
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Partner 1 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="100">
                    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-white/80 backdrop-blur-sm"></div>
                        <div class="w-40 h-32 bg-white rounded-lg flex items-center justify-center shadow-md relative z-10 p-6">
                            <img src="{{ asset('images/partners/perfect.jpeg') }}" 
                                 alt="SuperTech du Mali" 
                                 class="w-full h-full object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">SuperTech du Mali</h3>
                        <p class="text-gray-600 mb-4">
                            Société spécialisée dans la communication visuelle, l'impression et la publicité. Expertise dans la production de supports marketing (cartes, panneaux, affiches) pour les entreprises industrielles au Mali.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Communication</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Impression</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Publicité</span>
                        </div>
                    </div>
                </div>

                <!-- Partner 2 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="200">
                    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-white/80 backdrop-blur-sm"></div>
                        <div class="w-40 h-32 bg-white rounded-lg flex items-center justify-center shadow-md relative z-10 p-6">
                            <img src="{{ asset('images/partners/mbouna.jpeg') }}" 
                                 alt="M'Bouna SA" 
                                 class="w-full h-full object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">M'Bouna SA</h3>
                        <p class="text-gray-600 mb-4">
                            Leader dans la production industrielle de farine de blé et produits dérivés au Mali. Approvisionnement du marché local en farine pour boulangeries, pâtisseries et ménages, avec production de son de blé pour l'alimentation du bétail.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Farine</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Alimentation</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Industrie</span>
                        </div>
                    </div>
                </div>

                <!-- Partner 3 -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-300 group" data-aos="fade-up" data-aos-delay="300">
                    <div class="h-48 bg-gradient-to-br from-gray-100 to-gray-200 flex items-center justify-center relative overflow-hidden">
                        <div class="absolute inset-0 bg-white/80 backdrop-blur-sm"></div>
                        <div class="w-40 h-32 bg-white rounded-lg flex items-center justify-center shadow-md relative z-10 p-6">
                            <img src="{{ asset('images/partners/robex.jpeg') }}" 
                                 alt="Ressources Robex Inc." 
                                 class="w-full h-full object-contain filter grayscale hover:grayscale-0 transition-all duration-300">
                        </div>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-semibold mb-3" style="color: #0B1F3A;">Ressources Robex Inc.</h3>
                        <p class="text-gray-600 mb-4">
                            Société d'exploration et exploitation minière d'or en Afrique de l'Ouest. Opère la mine d'or de Nampala au Mali avec plusieurs permis d'exploration pour projets aurifères dans la région.
                        </p>
                        <div class="flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Or</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Exploration</span>
                            <span class="px-3 py-1 rounded-full text-xs font-medium" style="background-color: rgba(200, 162, 58, 0.1); color: #C8A23A;">Exploitation</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership Benefits Section -->
    <section class="py-24 lg:py-32" style="background-color: #F5F5F5;">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Avantages</span>
                <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Pourquoi Nos Partenariants</h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-lg text-gray-600 max-w-3xl mx-auto">
                    Des collaborations qui créent de la valeur mutuelle et garantissent l'excellence opérationnelle
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Benefit 1 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6" style="background-color: #0B1F3A;">
                        <i class="fas fa-globe text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Accès Mondial</h3>
                    <p class="text-gray-600">
                        Connexion aux meilleures technologies et pratiques mondiales en maintenance industrielle
                    </p>
                </div>

                <!-- Benefit 2 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6" style="background-color: #0B1F3A;">
                        <i class="fas fa-certificate text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Qualité Garantie</h3>
                    <p class="text-gray-600">
                        Standards internationaux et certifications reconnues pour tous nos équipements et services
                    </p>
                </div>

                <!-- Benefit 3 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6" style="background-color: #0B1F3A;">
                        <i class="fas fa-graduation-cap text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Formation Continue</h3>
                    <p class="text-gray-600">
                        Accès aux programmes de formation et aux expertises techniques de nos partenaires mondiaux
                    </p>
                </div>

                <!-- Benefit 4 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6" style="background-color: #0B1F3A;">
                        <i class="fas fa-rocket text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Innovation</h3>
                    <p class="text-gray-600">
                        Accès prioritaire aux dernières innovations et technologies de pointe du secteur
                    </p>
                </div>

                <!-- Benefit 5 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="500">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6" style="background-color: #0B1F3A;">
                        <i class="fas fa-headset text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Support Technique</h3>
                    <p class="text-gray-600">
                        Support technique direct des fabricants pour une résolution rapide des problèmes complexes
                    </p>
                </div>

                <!-- Benefit 6 -->
                <div class="text-center" data-aos="fade-up" data-aos-delay="600">
                    <div class="w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-6" style="background-color: #0B1F3A;">
                        <i class="fas fa-chart-line text-2xl" style="color: #C8A23A;"></i>
                    </div>
                    <h3 class="text-xl font-semibold mb-4" style="color: #0B1F3A;">Performance</h3>
                    <p class="text-gray-600">
                        Solutions optimisées qui garantissent la performance et la fiabilité de vos opérations
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 lg:py-32" style="background-color: #0B1F3A;">
        <div class="container mx-auto px-4 text-center">
            <div data-aos="fade-up">
                <h2 class="text-4xl font-bold mb-6 text-white">Devenez Partenaire</h2>
                <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto">
                    Rejoignez notre réseau de partenaires d'excellence et contribuons ensemble au succès de l'industrie minière malienne
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="/contact" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center justify-center" style="background-color: #C8A23A; color: white;">
                        <i class="fas fa-handshake mr-2"></i>
                        Proposer un partenariat
                    </a>
                   <a href="/services" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 border-2 border-white text-white hover:bg-blue-900 hover:border-blue-900 inline-flex items-center justify-center"> <i class="fas fa-cogs mr-2"></i>
                        Découvrir nos services
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
