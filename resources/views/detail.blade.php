<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Montre Élégante Classique | Style & Précision</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
        .product-image {
            transition: transform 0.3s ease;
        }
        .product-image:hover {
            transform: scale(1.02);
        }
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(59, 130, 246, 0.3);
        }
        .btn-secondary {
            transition: all 0.3s ease;
        }
        .btn-secondary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .feature-icon {
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- En-tête -->
    <header class="bg-white shadow-sm">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center">
                <i class="fas fa-crown text-blue-600 text-2xl mr-2"></i>
                <span class="text-xl font-bold text-gray-800">Boutique Mobile</span>
            </div>
            <div class="flex items-center space-x-6">
                <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">
                    <i class="fas fa-search"></i>
                </a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">
                    <i class="fas fa-shopping-cart"></i>
                </a>
                <a href="#" class="text-gray-600 hover:text-blue-600 transition-colors">
                    <i class="fas fa-user"></i>
                </a>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <main class="container mx-auto px-4 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Galerie d'images -->
            <div class="lg:w-1/2">
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden product-image">
                    <img src="https://images.unsplash.com/photo-1523170335258-f5ed11844a49?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1180&q=80" 
                         alt="Montre élégante classique" class="w-full h-auto">
                </div>
                <div class="flex mt-4 space-x-2 overflow-x-auto pb-2">
                    <div class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border-2 border-blue-500">
                        <img src="https://images.unsplash.com/photo-1523170335258-f5ed11844a49?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1180&q=80" 
                             alt="Vue de face" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border border-gray-200">
                        <img src="https://images.unsplash.com/photo-1547996160-81dfd58739ec?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1074&q=80" 
                             alt="Vue de côté" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border border-gray-200">
                        <img src="https://images.unsplash.com/photo-1612817159949-195b6eb9e31a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                             alt="Détail du cadran" class="w-full h-full object-cover">
                    </div>
                    <div class="flex-shrink-0 w-20 h-20 rounded-lg overflow-hidden border border-gray-200">
                        <img src="https://images.unsplash.com/photo-1587836374828-4dbafa94cf0e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80" 
                             alt="Bracelet" class="w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Détails du produit -->
            <div class="lg:w-1/2">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <!-- En-tête produit -->
                    <div class="mb-4">
                        <span class="inline-block px-3 py-1 text-xs font-semibold text-blue-700 bg-blue-100 rounded-full">Nouveauté</span>
                        <span class="inline-block ml-2 px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">En stock</span>
                    </div>
                    
                    <!-- Nom et prix -->
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">Montre Élégante Classique</h1>
                    <div class="flex items-center mb-4">
                        <div class="flex text-yellow-400 mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="text-gray-600">(4.5) • 128 avis</span>
                    </div>
                    
                    <div class="mb-6">
                        <span class="text-3xl font-bold text-gray-900">249,00 €</span>
                        <span class="ml-2 text-lg text-gray-500 line-through">299,00 €</span>
                        <span class="ml-2 text-green-600 font-semibold">Économisez 50 €</span>
                    </div>
                    
                    <!-- Description -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">Description</h2>
                        <p class="text-gray-700">
                            Cette montre élégante allie design intemporel et technologie moderne. 
                            Son cadran minimaliste avec chiffres romains et aiguilles bleues 
                            apporte une touche de sophistication. Le bracelet en cuir véritable 
                            garantit confort et durabilité. Résistante à l'eau jusqu'à 50 mètres, 
                            elle convient à un usage quotidien.
                        </p>
                    </div>
                    
                    <!-- Caractéristiques -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">Caractéristiques</h2>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="flex items-center">
                                <div class="feature-icon rounded-full p-2 mr-2">
                                    <i class="fas fa-tachometer-alt text-blue-600"></i>
                                </div>
                                <span class="text-gray-700">Mouvement automatique</span>
                            </div>
                            <div class="flex items-center">
                                <div class="feature-icon rounded-full p-2 mr-2">
                                    <i class="fas fa-shield-alt text-blue-600"></i>
                                </div>
                                <span class="text-gray-700">Résistant à l'eau (50m)</span>
                            </div>
                            <div class="flex items-center">
                                <div class="feature-icon rounded-full p-2 mr-2">
                                    <i class="fas fa-calendar-alt text-blue-600"></i>
                                </div>
                                <span class="text-gray-700">Garantie 2 ans</span>
                            </div>
                            <div class="flex items-center">
                                <div class="feature-icon rounded-full p-2 mr-2">
                                    <i class="fas fa-box-open text-blue-600"></i>
                                </div>
                                <span class="text-gray-700">Livraison gratuite</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Options -->
                    <div class="mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-2">Options</h2>
                        <div class="flex space-x-4">
                            <div>
                                <h3 class="text-sm font-medium text-gray-700 mb-1">Couleur</h3>
                                <div class="flex space-x-2">
                                    <button class="w-8 h-8 rounded-full bg-gray-800 border-2 border-blue-500 focus:outline-none"></button>
                                    <button class="w-8 h-8 rounded-full bg-brown-500 border border-gray-300 focus:outline-none"></button>
                                    <button class="w-8 h-8 rounded-full bg-gray-300 border border-gray-300 focus:outline-none"></button>
                                </div>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-700 mb-1">Taille</h3>
                                <div class="flex space-x-2">
                                    <button class="px-3 py-1 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">38mm</button>
                                    <button class="px-3 py-1 text-sm bg-blue-100 text-blue-700 border border-blue-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">42mm</button>
                                    <button class="px-3 py-1 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">46mm</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Quantité et boutons d'action -->
                    <div class="mb-6">
                        <div class="flex items-center mb-4">
                            <span class="text-sm font-medium text-gray-700 mr-4">Quantité:</span>
                            <div class="flex items-center border border-gray-300 rounded-lg">
                                <button class="px-3 py-2 text-gray-600 hover:text-gray-800">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="px-4 py-2 text-gray-800">1</span>
                                <button class="px-3 py-2 text-gray-600 hover:text-gray-800">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                            <button class="btn-primary flex-1 py-3 px-6 rounded-lg text-white font-semibold flex items-center justify-center">
                                <i class="fas fa-shopping-cart mr-2"></i>
                                Ajouter au panier
                            </button>
                            <button class="btn-secondary flex-1 py-3 px-6 rounded-lg border border-gray-300 text-gray-800 font-semibold flex items-center justify-center">
                                <i class="far fa-heart mr-2"></i>
                                Favoris
                            </button>
                        </div>
                    </div>
                    
                    <!-- Livraison et retours -->
                    <div class="border-t border-gray-200 pt-4">
                        <div class="flex items-center text-sm text-gray-600 mb-2">
                            <i class="fas fa-shipping-fast text-green-500 mr-2"></i>
                            <span>Livraison gratuite et express sous 2-3 jours</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-undo-alt text-blue-500 mr-2"></i>
                            <span>Retours gratuits sous 30 jours</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section avis clients -->
        <div class="mt-12 bg-white rounded-2xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Avis clients</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400 mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="font-semibold text-gray-900">Pierre D.</span>
                    </div>
                    <p class="text-gray-700">
                        "Superbe montre, très élégante et de qualité. La précision est remarquable. 
                        Je la recommande vivement !"
                    </p>
                </div>
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center mb-2">
                        <div class="flex text-yellow-400 mr-2">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                        </div>
                        <span class="font-semibold text-gray-900">Marie L.</span>
                    </div>
                    <p class="text-gray-700">
                        "Cadran magnifique et bracelet très confortable. Livraison rapide. 
                        Un excellent rapport qualité-prix."
                    </p>
                </div>
            </div>
            <div class="text-center mt-6">
                <button class="btn-secondary py-2 px-6 rounded-lg border border-gray-300 text-gray-800 font-semibold">
                    Voir tous les avis
                </button>
            </div>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">LuxeTime</h3>
                    <p class="text-gray-400">
                        Des montres d'exception pour ceux qui valorisent le temps.
                    </p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Informations</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">À propos</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Livraison</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Politique de retour</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Service client</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition-colors">FAQ</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Guide des tailles</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Entretien</a></li>
                        <li><a href="#" class="hover:text-white transition-colors">Garantie</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Newsletter</h3>
                    <p class="text-gray-400 mb-2">Inscrivez-vous pour recevoir nos offres exclusives</p>
                    <div class="flex">
                        <input type="email" placeholder="Votre email" class="px-4 py-2 rounded-l-lg text-gray-800 w-full focus:outline-none">
                        <button class="bg-blue-600 hover:bg-blue-700 px-4 py-2 rounded-r-lg transition-colors">
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-6 text-center text-gray-400">
                <p>&copy; 2023 LuxeTime. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>



