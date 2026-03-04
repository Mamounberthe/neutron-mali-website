@extends('layouts.app')

@section('title', 'Énergie Solaire Industrielle - NEUTRON-Mali')
@section('description', 'NEUTRON-Mali - Solutions d\'énergie solaire industrielle pour les mines au Mali. Réduisez vos coûts énergétiques et votre empreinte carbone.')

@section('content')
<!-- Hero Section -->
<section class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Background Video/Image -->
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1509391366360-2e959784a276?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" alt="Énergie solaire industrielle" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-gradient-to-r from-industrial-blue/90 via-industrial-blue/70 to-metallic-gold/60"></div>
        <!-- Overlay pattern -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        </div>
    </div>
    
    <!-- Floating Elements -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <div class="absolute top-20 left-10 w-32 h-32 bg-metallic-gold/10 rounded-full blur-xl animate-float"></div>
        <div class="absolute bottom-20 right-10 w-48 h-48 bg-white/10 rounded-full blur-2xl animate-float-delayed"></div>
        <div class="absolute top-1/2 left-1/3 w-24 h-24 bg-industrial-blue/10 rounded-full blur-lg animate-pulse"></div>
    </div>
    
    <!-- Content -->
    <div class="relative z-10 container mx-auto px-4 text-center text-white">
        <div class="max-w-5xl mx-auto" data-aos="fade-up" data-aos-duration="1000">
            <!-- Badge -->
            <div class="inline-flex items-center bg-metallic-gold/20 backdrop-blur-sm border border-metallic-gold/30 rounded-full px-6 py-3 mb-8">
                <div class="w-2 h-2 bg-green-400 rounded-full mr-3 animate-pulse"></div>
                <span class="text-metallic-gold font-semibold">Solution Industrielle 2024</span>
            </div>
            
            <!-- Main Title -->
            <h1 class="text-6xl md:text-7xl lg:text-8xl font-bold mb-6 leading-tight font-poppins">
                L'énergie solaire,<br>
                <span class="text-gradient bg-gradient-to-r from-metallic-gold to-yellow-300 bg-clip-text text-transparent">
                    le nouveau moteur
                </span><br>
                de votre rentabilité
            </h1>
            
            <!-- Subtitle -->
            <p class="text-3xl md:text-4xl text-metallic-gold font-light mb-8 tracking-wide">
                Indépendance énergétique et performance durable
            </p>
            
            <!-- Description -->
            <p class="text-xl text-gray-200 mb-12 max-w-3xl mx-auto leading-relaxed">
                Des solutions sur mesure qui transforment vos coûts énergétiques en avantage compétitif
            </p>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <button onclick="document.getElementById('roi-calculator').scrollIntoView({behavior: 'smooth'})" class="group relative overflow-hidden px-8 py-4 bg-metallic-gold hover:bg-yellow-600 text-white rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105 hover:shadow-2xl">
                    <span class="relative z-10 flex items-center">
                        <i class="fas fa-calculator mr-3"></i>
                        Calculer mon ROI
                    </span>
                    <div class="absolute inset-0 bg-gradient-to-r from-yellow-500 to-metallic-gold transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                </button>
                
                <a href="/contact?service=solaire" class="group px-8 py-4 border-2 border-white/30 hover:border-white hover:bg-white/10 backdrop-blur-sm text-white rounded-xl font-semibold text-lg transition-all duration-300 transform hover:scale-105">
                    <i class="fas fa-phone-alt mr-3 group-hover:animate-pulse"></i>
                    Consulter un expert
                </a>
            </div>
            
            <!-- Trust Indicators -->
            <div class="grid grid-cols-3 gap-8 mt-20 max-w-2xl mx-auto">
                <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="text-4xl font-bold text-metallic-gold mb-2">40%</div>
                    <p class="text-gray-300 text-sm">Économie moyenne</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-4xl font-bold text-metallic-gold mb-2">3.5</div>
                    <p class="text-gray-300 text-sm">Ans ROI</p>
                </div>
                <div class="text-center" data-aos="fade-up" data-aos-delay="400">
                    <div class="text-4xl font-bold text-metallic-gold mb-2">25+</div>
                    <p class="text-gray-300 text-sm">Projets réalisés</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <div class="w-6 h-10 border-2 border-white/30 rounded-full flex justify-center">
            <div class="w-1 h-3 bg-white/60 rounded-full mt-2"></div>
        </div>
    </div>
</section>

<!-- Breadcrumb -->
<section class="py-4 bg-light-gray">
    <div class="container mx-auto px-4">
        <nav class="flex items-center space-x-2 text-sm" style="color: #6B7280;">
            <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
            <i class="fas fa-chevron-right text-xs"></i>
            <span style="color: #C8A23A;">Énergie Solaire Industrielle</span>
        </nav>
    </div>
</section>

<!-- Argumentaire Puissant -->
<section class="py-20 lg:py-32 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Pourquoi le solaire</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                Un accélérateur de <span class="text-gradient">performance</span> pour votre mine
            </h2>
            <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                L'énergie solaire n'est plus une option, c'est un impératif stratégique pour l'industrie minière moderne
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Bénéfice 1 -->
            <div class="card-premium bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-8 border border-green-100" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-chart-line text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                    Bénéfices Financiers
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">ROI en 3-5 ans</p>
                            <p class="text-gray-600">Amortissement rapide avec économies garanties</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Réduction de 40-70% des coûts</p>
                            <p class="text-gray-600">Sur la facture énergétique globale</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Stabilité des prix</p>
                            <p class="text-gray-600">Protection contre la volatilité des carburants</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bénéfice 2 -->
            <div class="card-premium bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-8 border border-blue-100" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-industrial-blue rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-industry text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                    Avantages Opérationnels
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-industrial-blue mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Indépendance énergétique</p>
                            <p class="text-gray-600">Autonomie vis-à-vis des réseaux nationaux</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-industrial-blue mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Fiabilité 99.9%</p>
                            <p class="text-gray-600">Disponibilité garantie avec stockage</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-industrial-blue mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Maintenance minimale</p>
                            <p class="text-gray-600">Opération simple et automatisée</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Bénéfice 3 -->
            <div class="card-premium bg-gradient-to-br from-emerald-50 to-green-50 rounded-2xl p-8 border border-emerald-100" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-emerald-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-leaf text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                    Impact RSE
                </h3>
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Décarbonation</p>
                            <p class="text-gray-600">Réduction de 50-80% des émissions CO₂</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Conformité ESG</p>
                            <p class="text-gray-600">Alignement avec les standards internationaux</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-emerald-600 mt-1"></i>
                        <div>
                            <p class="font-semibold text-gray-800">Image de marque</p>
                            <p class="text-gray-600">Leadership en développement durable</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Nos Offres -->
<section class="py-20 lg:py-32 bg-gradient-to-br from-gray-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Nos Solutions</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                Des solutions sur mesure, de l'<span class="text-gradient">étude</span> à l'exploitation
            </h2>
            <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Une approche intégrée pour garantir le succès de votre transition énergétique
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Offre 1 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 bg-industrial-blue rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-clipboard-list text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                    Ingénierie & Dimensionnement
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Étude complète de faisabilité technique et financière pour dimensionner la solution optimale selon vos besoins.
                </p>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Analyse de consommation et profil de charge</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Simulation de production solaire</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Analyse financière détaillée (ROI, NPV, IRR)</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Conception technique optimisée</span>
                    </li>
                </ul>
                <a href="/contact?service=etude" class="btn-premium w-full inline-flex items-center justify-center px-6 py-3 bg-industrial-blue hover:bg-industrial-blue/90 text-white rounded-lg font-semibold transition-all">
                    <i class="fas fa-calculator mr-2"></i>
                    Étude de faisabilité
                </a>
            </div>
            
            <!-- Offre 2 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 bg-metallic-gold rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-hard-hat text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                    Installation Clé en Main (EPC)
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Gestion complète de votre projet de construction, de la conception à la mise en service, en respectant les délais et budgets.
                </p>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Approvisionnement et logistique</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Génie civil et foundations</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Installation électrique et montage</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Mise en service et tests de performance</span>
                    </li>
                </ul>
                <a href="/contact?service=epc" class="btn-premium w-full inline-flex items-center justify-center px-6 py-3 bg-metallic-gold hover:bg-yellow-600 text-white rounded-lg font-semibold transition-all">
                    <i class="fas fa-tools mr-2"></i>
                    Installation EPC
                </a>
            </div>
            
            <!-- Offre 3 -->
            <div class="card-premium bg-white rounded-2xl shadow-lg p-8 lg:p-10 border border-gray-100" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 bg-green-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fas fa-cogs text-2xl text-white"></i>
                </div>
                <h3 class="text-2xl font-bold mb-4 font-poppins" style="color: #0B1F3A;">
                    Exploitation & Maintenance (O&M)
                </h3>
                <p class="text-gray-600 mb-6 leading-relaxed">
                    Services complets d'exploitation et maintenance pour garantir la performance et la longévité de votre installation solaire.
                </p>
                <ul class="space-y-3 mb-6">
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Monitoring 24/7 et télésurveillance</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Maintenance préventive et corrective</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Optimisation des performances</span>
                    </li>
                    <li class="flex items-center space-x-3">
                        <i class="fas fa-check text-metallic-gold"></i>
                        <span class="text-gray-700">Rapports de performance mensuels</span>
                    </li>
                </ul>
                <a href="/contact?service=om" class="btn-premium w-full inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-all">
                    <i class="fas fa-chart-bar mr-2"></i>
                    Service O&M
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Interactive ROI Calculator -->
<section id="roi-calculator" class="py-20 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-16" data-aos="fade-up">
                <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Simulateur</span>
                <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                    Calculez votre <span class="text-gradient">retour sur investissement</span>
                </h2>
                <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Découvrez en temps réel les économies potentielles pour votre mine
                </p>
            </div>
            
            <div class="max-w-4xl mx-auto bg-gradient-to-br from-gray-50 to-white rounded-2xl shadow-xl p-8 lg:p-12 card-premium">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Input Section -->
                    <div>
                        <h3 class="text-2xl font-bold mb-6 font-poppins" style="color: #0B1F3A;">Paramètres de votre projet</h3>
                        
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Consommation actuelle (kWh/mois)</label>
                                <input type="range" id="consumption" min="10000" max="1000000" value="100000" class="w-full" oninput="updateROI()">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>10,000</span>
                                    <span id="consumptionValue" class="font-bold text-industrial-blue">100,000</span>
                                    <span>1,000,000</span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Coût du diesel (XOF/L)</label>
                                <input type="range" id="dieselCost" min="500" max="1300" step="50" value="980" class="w-full" oninput="updateROI()">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>500 XOF</span>
                                    <span id="dieselCostValue" class="font-bold text-industrial-blue">980 XOF</span>
                                    <span>1,300 XOF</span>
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Ensoleillement moyen (kWh/m²/jour)</label>
                                <input type="range" id="sunshine" min="4" max="7" step="0.1" value="5.5" class="w-full" oninput="updateROI()">
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>4</span>
                                    <span id="sunshineValue" class="font-bold text-industrial-blue">5.5</span>
                                    <span>7</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Results Section -->
                    <div>
                        <h3 class="text-2xl font-bold mb-6 font-poppins" style="color: #0B1F3A;">Résultats estimés</h3>
                        
                        <div class="space-y-4">
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Économies annuelles</span>
                                    <span id="annualSavings" class="text-2xl font-bold text-green-600">78,600,000 XOF</span>
                                </div>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Réduction CO₂</span>
                                    <span id="co2Reduction" class="text-2xl font-bold text-blue-600">850 tonnes</span>
                                </div>
                            </div>
                            
                            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Temps de retour</span>
                                    <span id="paybackTime" class="text-2xl font-bold text-yellow-600">3.2 ans</span>
                                </div>
                            </div>
                            
                            <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">ROI 10 ans</span>
                                    <span id="roi10Years" class="text-2xl font-bold text-purple-600">312%</span>
                                </div>
                            </div>
                        </div>
                        
                        <button onclick="getDetailedQuote()" class="w-full mt-6 btn-premium inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition-all">
                            <i class="fas fa-calculator mr-2"></i>
                            Obtenir une étude détaillée
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

<!-- Technologies -->
<section class="py-20 lg:py-32 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-16" data-aos="fade-up">
            <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Technologies</span>
            <h2 class="text-4xl lg:text-5xl font-bold mt-4 mb-6 font-poppins" style="color: #0B1F3A;">
                Des <span class="text-gradient">technologies</span> de pointe
            </h2>
            <div class="w-24 h-1 bg-metallic-gold mx-auto mb-8"></div>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group" data-aos="fade-up" data-aos-delay="100">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-solar-panel text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 font-poppins" style="color: #0B1F3A;">Panneaux PV</h3>
                <p class="text-gray-600">
                    Technologies monocristallines haute performance >22% de rendement
                </p>
            </div>
            
            <div class="text-center group" data-aos="fade-up" data-aos-delay="200">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-battery-full text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 font-poppins" style="color: #0B1F3A;">Stockage</h3>
                <p class="text-gray-600">
                    Systèmes lithium-ion et redox flow pour l'indépendance 24/7
                </p>
            </div>
            
            <div class="text-center group" data-aos="fade-up" data-aos-delay="300">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-microchip text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 font-poppins" style="color: #0B1F3A;">Smart Grid</h3>
                <p class="text-gray-600">
                    Systèmes intelligents de gestion et d'optimisation énergétique
                </p>
            </div>
            
            <div class="text-center group" data-aos="fade-up" data-aos-delay="400">
                <div class="w-20 h-20 bg-industrial-blue rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:bg-metallic-gold transition-colors duration-300">
                    <i class="fas fa-bolt text-white text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold mb-3 font-poppins" style="color: #0B1F3A;">Hybridation</h3>
                <p class="text-gray-600">
                    Intégration parfaite avec générateurs diesel existants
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
                Commencez votre <span class="text-metallic-gold">transition énergétique</span> aujourd'hui
            </h2>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto mb-12 leading-relaxed">
                Nos experts vous accompagnent dans chaque étape pour garantir le succès de votre projet solaire industriel
            </p>
            
            <div class="flex flex-col sm:flex-row gap-6 justify-center items-center">
                <a href="/contact" class="btn-premium inline-flex items-center px-10 py-4 bg-metallic-gold hover:bg-yellow-600 text-white rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 text-lg">
                    <i class="fas fa-solar-panel mr-3"></i>
                    Étude solaire gratuite
                </a>
               <a href="/projects" class="px-8 py-4 rounded-lg font-semibold transition-all duration-300 border-2 border-white text-white hover:bg-blue-900 hover:border-blue-900 inline-flex items-center justify-center">  <i class="fas fa-briefcase mr-3"></i>
                    Projets références
                </a>
            </div>
            
            <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto">
                <div class="text-center">
                    <div class="text-3xl font-bold text-metallic-gold mb-2">50MW+</div>
                    <p class="text-white">Puissance installée</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-metallic-gold mb-2">15+</div>
                    <p class="text-white">Projets miniers</p>
                </div>
                <div class="text-center">
                    <div class="text-3xl font-bold text-metallic-gold mb-2">40%</div>
                    <p class="text-white">Économie moyenne</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

<script>
// ROI Calculator functionality
function updateROI() {
    const consumption = document.getElementById('consumption').value;
    const dieselCost = document.getElementById('dieselCost').value;
    const sunshine = document.getElementById('sunshine').value;
    
    // Update display values
    document.getElementById('consumptionValue').textContent = parseInt(consumption).toLocaleString();
    document.getElementById('dieselCostValue').textContent = parseInt(dieselCost).toLocaleString() + ' XOF';
    document.getElementById('sunshineValue').textContent = sunshine;
    
    // Calculate ROI (simplified formula for demonstration)
    const annualConsumption = consumption * 12;
    const dieselCostPerKwh = 0.35 * parseFloat(dieselCost) / 655; // Convert XOF/L to €/kWh equivalent for calculation
    const currentAnnualCost = annualConsumption * dieselCostPerKwh;
    
    // Solar potential calculation
    const solarProductionPerKw = sunshine * 365 * 0.8; // 80% efficiency
    const requiredKw = annualConsumption / solarProductionPerKw;
    const installationCost = requiredKw * 800 * 655; // 800€ per kW converted to XOF
    
    // Solar production and savings
    const solarProduction = requiredKw * solarProductionPerKw;
    const annualSavings = Math.min(solarProduction, annualConsumption) * dieselCostPerKwh * 655; // Convert to XOF
    
    // CO2 reduction (0.5kg CO2 per kWh diesel)
    const co2Reduction = Math.min(solarProduction, annualConsumption) * 0.5 / 1000; // tonnes
    
    // Payback time
    const paybackTime = installationCost / annualSavings;
    
    // 10-year ROI
    const tenYearSavings = annualSavings * 10;
    const roi10Years = ((tenYearSavings - installationCost) / installationCost) * 100;
    
    // Update results with animation
    animateValue('annualSavings', 0, Math.round(annualSavings), 1000, '', ' XOF');
    animateValue('co2Reduction', 0, Math.round(co2Reduction), 1000, '', ' tonnes');
    animateValue('paybackTime', 0, paybackTime, 1000, '', ' ans');
    animateValue('roi10Years', 0, Math.round(roi10Years), 1000, '', '%');
}

function animateValue(id, start, end, duration, prefix = '', suffix = '') {
    const element = document.getElementById(id);
    const range = end - start;
    const increment = range / (duration / 16);
    let current = start;
    
    const timer = setInterval(() => {
        current += increment;
        if ((increment > 0 && current >= end) || (increment < 0 && current <= end)) {
            current = end;
            clearInterval(timer);
        }
        
        if (suffix === '%') {
            element.textContent = prefix + Math.round(current) + suffix;
        } else if (suffix === ' ans' || suffix === ' tonnes') {
            element.textContent = prefix + current.toFixed(1) + suffix;
        } else {
            element.textContent = prefix + Math.round(current).toLocaleString() + suffix;
        }
    }, 16);
}

function getDetailedQuote() {
    // Scroll to contact form or open contact modal
    window.location.href = '/contact?service=etude';
}

// Initialize calculator on page load
document.addEventListener('DOMContentLoaded', function() {
    updateROI();
    
    // Add smooth animations to range inputs
    const rangeInputs = document.querySelectorAll('input[type="range"]');
    rangeInputs.forEach(input => {
        input.addEventListener('input', function() {
            this.style.background = `linear-gradient(to right, #C8A23A 0%, #C8A23A ${((this.value - this.min) / (this.max - this.min)) * 100}%, #E5E7EB ${((this.value - this.min) / (this.max - this.min)) * 100}%, #E5E7EB 100%)`;
        });
        
        // Initialize gradient
        input.dispatchEvent(new Event('input'));
    });
});

// Interactive hover effects for technology cards
document.querySelectorAll('.group').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) scale(1.05)';
    });
    
    card.addEventListener('mouseleave', function() {
        this.style.transform = 'translateY(0) scale(1)';
    });
});
</script>
