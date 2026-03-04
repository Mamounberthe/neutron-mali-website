<!-- Footer Component -->
<footer class="text-white" style="background-color: #0B1F3A;">
    <div class="container mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12">
            <!-- Company Info -->
            <div class="lg:col-span-2">
                <div class="flex items-center space-x-3 mb-6 group">
                    <!-- Logo -->

                    
                    <div class="w-48 h-24 rounded-lg bg-metallic-gold flex items-center justify-center shadow-lg">
                        <div class="flex items-center justify-center mb-2">
                            <img src="{{ asset('images/logo.png') }}" alt="Logo NEUTRON-Mali" class="w-20 h-40">
                        </div>
                    </div>
                    

                    <div>
                        <h3 class="text-2xl font-bold">NEUTRON-Mali</h3>
                        <p class="text-sm" style="color: #D1D5DB;">Maintenance Industrielle Minière</p>
                    </div>
                </div>
                <p class="mb-6 leading-relaxed text-gray-300 max-w-md">
                    Élément essentiel de la réussite de nos clients. Partenaire stratégique en maintenance industrielle pour les mines d'or au Mali.
                </p>
                <div class="flex space-x-4">
                    <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg" style="color: #9CA3AF;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#1F2937'; this.style.color='#9CA3AF'">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg" style="color: #9CA3AF;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#1F2937'; this.style.color='#9CA3AF'">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg" style="color: #9CA3AF;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#1F2937'; this.style.color='#9CA3AF'">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="#" class="w-10 h-10 rounded-lg bg-gray-800 flex items-center justify-center transition-all duration-300 hover:scale-110 hover:shadow-lg" style="color: #9CA3AF;" onmouseover="this.style.backgroundColor='#C8A23A'; this.style.color='white'" onmouseout="this.style.backgroundColor='#1F2937'; this.style.color='#9CA3AF'">
                        <i class="fab fa-instagram"></i>
                    </a>
                </div>
            </div>
            
            <!-- Quick Links -->
            <div>
                <h4 class="text-lg font-semibold mb-6 relative inline-block" style="color: #C8A23A;">
                    Liens Rapides
                    <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-metallic-gold"></span>
                </h4>
                <ul class="space-y-3">
                    <li><a href="/" class="text-gray-300 hover:text-metallic-gold transition-all duration-300 flex items-center group"><i class="fas fa-chevron-right text-xs mr-2 text-metallic-gold opacity-0 group-hover:opacity-100 transition-all duration-300"></i>Accueil</a></li>
                    <li><a href="/about" class="text-gray-300 hover:text-metallic-gold transition-all duration-300 flex items-center group"><i class="fas fa-chevron-right text-xs mr-2 text-metallic-gold opacity-0 group-hover:opacity-100 transition-all duration-300"></i>À Propos</a></li>
                    <li><a href="/services" class="text-gray-300 hover:text-metallic-gold transition-all duration-300 flex items-center group"><i class="fas fa-chevron-right text-xs mr-2 text-metallic-gold opacity-0 group-hover:opacity-100 transition-all duration-300"></i>Services</a></li>
                    <li><a href="/partners" class="text-gray-300 hover:text-metallic-gold transition-all duration-300 flex items-center group"><i class="fas fa-chevron-right text-xs mr-2 text-metallic-gold opacity-0 group-hover:opacity-100 transition-all duration-300"></i>Partenaires</a></li>
                    <li><a href="/projects" class="text-gray-300 hover:text-metallic-gold transition-all duration-300 flex items-center group"><i class="fas fa-chevron-right text-xs mr-2 text-metallic-gold opacity-0 group-hover:opacity-100 transition-all duration-300"></i>Projets</a></li>
                    <li><a href="/contact" class="text-gray-300 hover:text-metallic-gold transition-all duration-300 flex items-center group"><i class="fas fa-chevron-right text-xs mr-2 text-metallic-gold opacity-0 group-hover:opacity-100 transition-all duration-300"></i>Contact</a></li>
                </ul>
            </div>
            
            <!-- Contact Info -->
            <div>
                <h4 class="text-lg font-semibold mb-6 relative inline-block" style="color: #C8A23A;">
                    Contact
                    <span class="absolute bottom-0 left-0 w-12 h-0.5 bg-metallic-gold"></span>
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-start space-x-3 group">
                        <i class="fas fa-phone-alt text-metallic-gold mt-1 group-hover:scale-110 transition-transform duration-300"></i>
                        <div>
                            <p class="text-sm text-gray-400">Téléphone</p>
                            <a href="tel:+22393762238" class="text-gray-300 hover:text-metallic-gold transition-colors">+223 93 76 22 38</a>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3 group">
                        <i class="fas fa-envelope text-metallic-gold mt-1 group-hover:scale-110 transition-transform duration-300"></i>
                        <div>
                            <p class="text-sm text-gray-400">Email</p>
                            <a href="mailto:info@neutronmali.com" class="text-gray-300 hover:text-metallic-gold transition-colors">info@neutronmali.com</a>
                        </div>
                    </li>
                    <li class="flex items-start space-x-3 group">
                        <i class="fas fa-map-marker-alt text-metallic-gold mt-1 group-hover:scale-110 transition-transform duration-300"></i>
                        <div>
                            <p class="text-sm text-gray-400">Siège</p>
                            <p class="text-gray-300">Bamako, Mali</p>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Bottom Bar -->
        <div class="border-t border-gray-800 mt-12 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0">
                    &copy; <span id="currentYear"></span> NEUTRON-Mali. Tous droits réservés.
                </p>
                <p class="text-sm" style="color: #C8A23A;">
                    Élément essentiel de la réussite de nos clients
                </p>
            </div>
        </div>
    </div>
</footer>