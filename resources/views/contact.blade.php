@extends('layouts.app')

@section('title', 'Contact - NEUTRON-Mali | Maintenance Industrielle Minière')
@section('description', 'Contactez NEUTRON-Mali pour une consultation gratuite en maintenance industrielle minière. Notre équipe d\'experts est à votre disposition au Mali.')

@section('content')
<main>
    <!-- Hero Section -->
    <section class="relative h-[60vh] min-h-[500px] flex items-center justify-center overflow-hidden pt-20">
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 alt="Contact NEUTRON-Mali" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-black/80 to-black/60"></div>
        </div>
        
        <div class="relative z-10 container mx-auto px-4 text-center text-white">
            <div data-aos="fade-up">
                <nav class="flex justify-center items-center space-x-2 text-sm mb-6">
                    <a href="/" class="hover:text-metallic-gold transition-colors">Accueil</a>
                    <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                    <span class="text-metallic-gold">Contact</span>
                </nav>
                
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">
                    Contactez Nos Experts
                </h1>
                <p class="text-xl md:text-2xl text-gray-200 font-medium max-w-3xl mx-auto">
                    Prêt à optimiser vos opérations de maintenance industrielle ?
                </p>
            </div>
        </div>
    </section>

    <!-- Contact Form & Info Section -->
    <section class="py-24 lg:py-32 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Contact Form -->
                <div data-aos="fade-right">
                    <div class="mb-8">
                        <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Prenez Contact</span>
                        <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Demandez une Consultation</h2>
                        <div class="w-24 h-1 bg-metallic-gold mb-8"></div>
                    </div>

                    <form class="space-y-6" method="POST" action="/contact">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Nom complet *</label>
                                <input type="text" name="name" required 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-metallic-gold focus:ring-2 focus:ring-metallic-gold/20 transition-all duration-300"
                                       placeholder="Votre nom">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Entreprise</label>
                                <input type="text" name="company" 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-metallic-gold focus:ring-2 focus:ring-metallic-gold/20 transition-all duration-300"
                                       placeholder="Nom de votre entreprise">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Email *</label>
                                <input type="email" name="email" required 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-metallic-gold focus:ring-2 focus:ring-metallic-gold/20 transition-all duration-300"
                                       placeholder="votre@email.com">
                            </div>
                            <div>
                                <label class="block text-sm font-medium mb-2" style="color: #374151;">Téléphone</label>
                                <input type="tel" name="phone" 
                                       class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-metallic-gold focus:ring-2 focus:ring-metallic-gold/20 transition-all duration-300"
                                       placeholder="+223 XX XX XX XX">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #374151;">Service intéressé *</label>
                            <select name="service" required 
                                    class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-metallic-gold focus:ring-2 focus:ring-metallic-gold/20 transition-all duration-300">
                                <option value="">Sélectionnez un service</option>
                                <option value="maintenance">Maintenance Préventive</option>
                                <option value="corrective">Maintenance Corrective</option>
                                <option value="audit">Audit & Optimisation</option>
                                <option value="formation">Formation Technique</option>
                                <option value="urgence">Intervention d'Urgence</option>
                                <option value="autre">Autre</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #374151;">Message *</label>
                            <textarea name="message" rows="5" required 
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:border-metallic-gold focus:ring-2 focus:ring-metallic-gold/20 transition-all duration-300"
                                      placeholder="Décrivez vos besoins et objectifs..."></textarea>
                        </div>

                        <button type="submit" 
                                class="w-full px-8 py-4 rounded-lg font-semibold transition-all duration-300 transform hover:scale-105 hover:shadow-xl flex items-center justify-center btn-premium"
                                style="background-color: #C8A23A; color: white;">
                            <i class="fas fa-paper-plane mr-2"></i>
                            Envoyer la demande
                        </button>
                        
                        <!-- Validation Message -->
                        <div id="successMessage" class="hidden mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                            <i class="fas fa-check-circle mr-2"></i>
                            Votre message a été envoyé avec succès. Nous vous répondrons dans les plus brefs délais.
                        </div>
                        
                        <div id="errorMessage" class="hidden mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            Une erreur est survenue. Veuillez réessayer ou nous contacter directement.
                        </div>
                    </form>
                </div>

                <!-- Contact Information -->
                <div data-aos="fade-left">
                    <div class="mb-8">
                        <span class="text-metallic-gold font-semibold text-sm uppercase tracking-wider">Informations</span>
                        <h2 class="text-4xl font-bold mt-4 mb-6" style="color: #0B1F3A;">Nos Coordonnées</h2>
                        <div class="w-24 h-1 bg-metallic-gold mb-8"></div>
                    </div>

                    <div class="space-y-8">
                        <!-- Adresse -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: #0B1F3A;">
                                <i class="fas fa-map-marker-alt" style="color: #C8A23A;"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="color: #0B1F3A;">Adresse</h3>
                                <p class="text-gray-600">
                                    Quartier du Fleuve, Route de Kouloublé<br>
                                    Bamako, Mali<br>
                                    BP: 2233
                                </p>
                            </div>
                        </div>

                        <!-- Téléphone -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: #0B1F3A;">
                                <i class="fas fa-phone" style="color: #C8A23A;"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="color: #0B1F3A;">Téléphone</h3>
                                <p class="text-gray-600">
                                    <a href="tel:+22320222333" class="hover:text-metallic-gold transition-colors">+223 20 22 23 33</a><br>
                                    <a href="tel:+22376422333" class="hover:text-metallic-gold transition-colors">+223 76 42 23 33</a>
                                </p>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: #0B1F3A;">
                                <i class="fas fa-envelope" style="color: #C8A23A;"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="color: #0B1F3A;">Email</h3>
                                <p class="text-gray-600">
                                    <a href="mailto:contact@neutron-mali.ml" class="hover:text-metallic-gold transition-colors">contact@neutron-mali.ml</a><br>
                                    <a href="mailto:info@neutron-mali.ml" class="hover:text-metallic-gold transition-colors">info@neutron-mali.ml</a>
                                </p>
                            </div>
                        </div>

                        <!-- Horaires -->
                        <div class="flex items-start space-x-4">
                            <div class="w-12 h-12 rounded-lg flex items-center justify-center flex-shrink-0" style="background-color: #0B1F3A;">
                                <i class="fas fa-clock" style="color: #C8A23A;"></i>
                            </div>
                            <div>
                                <h3 class="font-semibold text-lg mb-2" style="color: #0B1F3A;">Horaires</h3>
                                <p class="text-gray-600">
                                    Lundi - Vendredi: 8h00 - 18h00<br>
                                    Samedi: 8h00 - 12h00<br>
                                    Dimanche: Fermé<br>
                                    <span class="text-metallic-gold font-medium">Urgence 24/7 disponible</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Réseaux Sociaux -->
                    <div class="mt-12">
                        <h3 class="font-semibold text-lg mb-6" style="color: #0B1F3A;">Suivez-nous</h3>
                        <div class="flex space-x-4">
                            <a href="#" class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center transition-all duration-300 hover:scale-110" style="color: #374151;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#F3F4F6'; this.style.color='#374151'">
                                <i class="fab fa-linkedin-in"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center transition-all duration-300 hover:scale-110" style="color: #374151;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#F3F4F6'; this.style.color='#374151'">
                                <i class="fab fa-twitter"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center transition-all duration-300 hover:scale-110" style="color: #374151;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#F3F4F6'; this.style.color='#374151'">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                            <a href="#" class="w-12 h-12 rounded-lg bg-gray-100 flex items-center justify-center transition-all duration-300 hover:scale-110" style="color: #374151;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#F3F4F6'; this.style.color='#374151'">
                                <i class="fab fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Interactive Map Section -->
    <section class="relative h-96 overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" 
                 alt="Carte de Bamako" 
                 class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-industrial-blue/90 to-industrial-blue/70"></div>
        </div>
        
        <!-- Interactive Map Overlay -->
        <div class="relative z-10 h-full flex items-center justify-center">
            <div class="text-center text-white" data-aos="fade-up">
                <div class="mb-8">
                    <div class="inline-flex items-center space-x-4 bg-white/10 backdrop-blur-sm px-6 py-3 rounded-full">
                        <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                        <span class="font-medium">Disponible 24/7 pour vos urgences</span>
                    </div>
                </div>
                <i class="fas fa-map-marked-alt text-6xl text-metallic-gold mb-6"></i>
                <h2 class="text-3xl font-bold mb-4">Nous Sommes à Bamako</h2>
                <p class="text-lg text-gray-200 max-w-2xl mx-auto mb-8">
                    Facilement accessibles depuis tous les quartiers de la capitale<br>
                    Intervention rapide sur tout le territoire malien
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <button onclick="openGoogleMaps()" class="inline-flex items-center px-6 py-3 bg-metallic-gold hover:bg-yellow-600 text-white rounded-lg font-semibold transition-all">
                        <i class="fas fa-directions mr-2"></i>
                        Obtenir l'itinéraire
                    </button>
                    <a href="tel:+22320222333" class="inline-flex items-center px-6 py-3 border-2 border-white text-white hover:bg-white hover:text-industrial-blue rounded-lg font-semibold transition-all">
                        <i class="fas fa-phone-alt mr-2"></i>
                        Appeler maintenant
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Live Chat Widget -->
    <div id="chatWidget" class="fixed bottom-6 right-6 z-50">
        <button id="chatToggle" class="w-16 h-16 bg-metallic-gold hover:bg-yellow-600 text-white rounded-full shadow-lg transition-all duration-300 transform hover:scale-110 flex items-center justify-center">
            <i class="fas fa-comments text-xl"></i>
        </button>
        
        <div id="chatBox" class="hidden absolute bottom-20 right-0 w-80 bg-white rounded-lg shadow-2xl overflow-hidden">
            <div class="bg-industrial-blue text-white p-4">
                <h3 class="font-semibold">Chat en direct</h3>
                <p class="text-sm opacity-90">Nos experts sont en ligne</p>
            </div>
            <div class="p-4 h-64 overflow-y-auto bg-gray-50">
                <div class="space-y-3">
                    <div class="bg-white p-3 rounded-lg shadow">
                        <p class="text-sm text-gray-800">Bonjour! Je suis là pour vous aider. Comment puis-je vous assister aujourd'hui?</p>
                    </div>
                </div>
            </div>
            <div class="p-4 border-t">
                <div class="flex space-x-2">
                    <input type="text" placeholder="Tapez votre message..." class="flex-1 px-3 py-2 border rounded-lg focus:outline-none focus:border-metallic-gold">
                    <button class="px-4 py-2 bg-metallic-gold text-white rounded-lg hover:bg-yellow-600">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
// Chat Widget functionality
document.getElementById('chatToggle').addEventListener('click', function() {
    const chatBox = document.getElementById('chatBox');
    chatBox.classList.toggle('hidden');
    
    // Animate the button
    this.classList.add('animate-pulse');
    setTimeout(() => this.classList.remove('animate-pulse'), 1000);
});

// Close chat when clicking outside
document.addEventListener('click', function(event) {
    const chatWidget = document.getElementById('chatWidget');
    const chatBox = document.getElementById('chatBox');
    
    if (!chatWidget.contains(event.target) && !chatBox.classList.contains('hidden')) {
        chatBox.classList.add('hidden');
    }
});

// Form validation and submission
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Envoi en cours...';
    submitBtn.disabled = true;
    
    // Simulate form submission
    setTimeout(() => {
        // Show success message
        document.getElementById('successMessage').classList.remove('hidden');
        document.getElementById('errorMessage').classList.add('hidden');
        
        // Reset form
        this.reset();
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        // Hide success message after 5 seconds
        setTimeout(() => {
            document.getElementById('successMessage').classList.add('hidden');
        }, 5000);
    }, 2000);
});

// Google Maps integration
function openGoogleMaps() {
    // Replace with actual coordinates of NEUTRON-Mali office
    const address = 'Quartier du Fleuve, Route de Kouloublé, Bamako, Mali';
    const encodedAddress = encodeURIComponent(address);
    window.open(`https://www.google.com/maps/search/?api=1&query=${encodedAddress}`, '_blank');
}

// Form field animations
document.querySelectorAll('input, textarea, select').forEach(field => {
    field.addEventListener('focus', function() {
        this.parentElement.classList.add('transform', 'scale-105');
    });
    
    field.addEventListener('blur', function() {
        this.parentElement.classList.remove('transform', 'scale-105');
    });
});

// Phone number formatting
document.querySelector('input[name="phone"]').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s/g, '');
    let formattedValue = '';
    
    if (value.length > 0) {
        if (value.length <= 3) {
            formattedValue = value;
        } else if (value.length <= 6) {
            formattedValue = value.slice(0, 3) + ' ' + value.slice(3);
        } else {
            formattedValue = value.slice(0, 3) + ' ' + value.slice(3, 6) + ' ' + value.slice(6, 8);
        }
    }
    
    e.target.value = formattedValue;
});

// Live typing indicator in chat
const chatInput = document.querySelector('#chatBox input');
if (chatInput) {
    chatInput.addEventListener('input', function() {
        // Add typing indicator functionality here
        console.log('User is typing...');
    });
}
</script>
@endsection
