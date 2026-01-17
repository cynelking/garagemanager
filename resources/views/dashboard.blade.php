@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container mx-auto px-4">
    <!-- Section Héros -->
    <div class="mb-8 -mx-4 -mt-8">
        <div class="relative h-80 bg-gradient-to-r from-blue-600 to-blue-800 overflow-hidden rounded-b-xl" style="background-image: linear-gradient(135deg, rgba(37, 99, 235, 0.95), rgba(29, 78, 216, 0.95)), url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 1200 400%22><rect fill=%22%231e40af%22 width=%221200%22 height=%22400%22/><circle cx=%22100%22 cy=%22100%22 r=%2280%22 fill=%22%232563eb%22 opacity=%220.5%22/><circle cx=%221100%22 cy=%22300%22 r=%22120%22 fill=%22%232563eb%22 opacity=%220.3%22/></svg>'); background-size: cover; background-position: center;">
            <!-- Image de fond -->
            <svg class="absolute inset-0 w-full h-full" viewBox="0 0 1200 400" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <linearGradient id="heroBg" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#1e3a8a;stop-opacity:0.4" />
                        <stop offset="100%" style="stop-color:#1e40af;stop-opacity:0.4" />
                    </linearGradient>
                </defs>
                <rect width="1200" height="400" fill="url(#heroBg)"/>
                <circle cx="200" cy="100" r="80" fill="#ffffff" opacity="0.1"/>
                <circle cx="1000" cy="300" r="120" fill="#ffffff" opacity="0.08"/>
                <path d="M 0 350 Q 300 300 600 350 T 1200 350 L 1200 400 L 0 400 Z" fill="#1e3a8a" opacity="0.2"/>
            </svg>
            <!-- Overlay -->
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/70 to-blue-700/70"></div>
            <!-- Contenu -->
            <div class="relative z-10 h-full flex flex-col justify-center items-center text-white text-center px-6">
                <h1 class="text-4xl md:text-5xl font-bold mb-3">
                    <i class="fas fa-car-side mr-3"></i>Garage Manager
                </h1>
                <p class="text-lg md:text-xl opacity-90">Gestion complète de votre garage automobile</p>
                <p class="text-sm md:text-base opacity-75 mt-2">Bienvenue dans votre système de gestion professionnel</p>
            </div>
        </div>
    </div>

    <!-- En-tête -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Tableau de bord</h1>
        <p class="text-gray-600 mt-2">Bienvenue dans votre système de gestion de garage</p>
    </div>

    <!-- Statistiques principales -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <!-- Véhicules -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-blue-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-blue-500 p-4 rounded-full mr-4 shadow-lg">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-700">Véhicules</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $stats['total_vehicules'] }}</p>
                    </div>
                </div>
                <svg class="w-full h-24 rounded mt-4 opacity-70" viewBox="0 0 400 100" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="car1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#3b82f6;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#1e40af;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <rect width="400" height="100" fill="url(#car1)"/>
                    <circle cx="80" cy="60" r="25" fill="#ffffff" opacity="0.3"/>
                    <circle cx="320" cy="40" r="35" fill="#ffffff" opacity="0.2"/>
                    <text x="200" y="55" text-anchor="middle" font-size="24" fill="#ffffff" opacity="0.8" font-weight="bold">🚗 Véhicules</text>
                </svg>
                <div class="mt-4">
                    <a href="{{ route('vehicules.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center font-semibold">
                        Voir tous les véhicules
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Techniciens -->
        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-green-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-green-500 p-4 rounded-full mr-4 shadow-lg">
                        <i class="fas fa-tools text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-700">Techniciens</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $stats['total_techniciens'] }}</p>
                    </div>
                </div>
                <svg class="w-full h-24 rounded mt-4 opacity-70" viewBox="0 0 400 100" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="tech1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#10b981;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#059669;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <rect width="400" height="100" fill="url(#tech1)"/>
                    <text x="200" y="55" text-anchor="middle" font-size="24" fill="#ffffff" opacity="0.8" font-weight="bold">🔧 Équipe</text>
                </svg>
                <div class="mt-4">
                    <a href="{{ route('techniciens.index') }}" class="text-green-600 hover:text-green-800 flex items-center font-semibold">
                        Voir l'équipe
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Réparations -->
        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-red-200">
            <div class="p-6">
                <div class="flex items-center">
                    <div class="bg-red-500 p-4 rounded-full mr-4 shadow-lg">
                        <i class="fas fa-wrench text-white text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-700">Réparations</h3>
                        <p class="text-3xl font-bold text-red-600">{{ $stats['total_reparations'] }}</p>
                    </div>
                </div>
                <svg class="w-full h-24 rounded mt-4 opacity-70" viewBox="0 0 400 100" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="repair1" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#ef4444;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#dc2626;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <rect width="400" height="100" fill="url(#repair1)"/>
                    <text x="200" y="55" text-anchor="middle" font-size="24" fill="#ffffff" opacity="0.8" font-weight="bold">🔨 Réparations</text>
                </svg>
                <div class="mt-4">
                    <div class="text-sm text-gray-600 mb-2">
                        {{ $stats['reparations_ce_mois'] }} ce mois-ci
                    </div>
                    <a href="{{ route('reparations.index') }}" class="text-red-600 hover:text-red-800 flex items-center font-semibold">
                        Voir l'historique
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Deuxième ligne -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Réparations récentes -->
        <div class="bg-white rounded-lg shadow-lg border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-history mr-2 text-blue-500"></i>Dernières réparations
                </h3>
            </div>
            <div class="p-6">
                @php
                    $recentReparations = \App\Models\Reparation::with(['vehicule', 'technicien'])
                        ->latest()
                        ->take(5)
                        ->get();
                @endphp
                
                @if($recentReparations->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentReparations as $reparation)
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-blue-50 hover:border-blue-300 transition-all duration-200 flex items-start">
                                <div class="flex-shrink-0 mr-4">
                                    <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-red-400 to-red-600 flex items-center justify-center text-white text-2xl shadow-md">
                                        <i class="fas fa-wrench"></i>
                                    </div>
                                </div>
                                <div class="flex-grow">
                                    <div class="flex justify-between items-start mb-1">
                                        <span class="text-sm font-medium text-gray-700">
                                            {{ $reparation->date->format('d/m/Y') }}
                                        </span>
                                        @if($reparation->duree_main_oeuvre)
                                            <span class="ml-2 text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ $reparation->duree_main_oeuvre }} min
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-gray-600 text-sm mb-2">
                                        {{ Str::limit($reparation->objet_reparation, 60) }}
                                    </p>
                                    <div class="flex items-center space-x-3 text-xs text-gray-500">
                                        @if($reparation->vehicule)
                                            <span>
                                                <i class="fas fa-car mr-1"></i>
                                                {{ $reparation->vehicule->immatriculation }}
                                            </span>
                                        @endif
                                        @if($reparation->technicien)
                                            <span>
                                                <i class="fas fa-user mr-1"></i>
                                                {{ $reparation->technicien->prenom }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <a href="{{ route('reparations.show', $reparation) }}" 
                                   class="ml-2 text-blue-600 hover:text-blue-800 flex-shrink-0">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 text-center">
                        <a href="{{ route('reparations.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                            Voir toutes les réparations →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <div class="w-20 h-20 mx-auto rounded-lg bg-gradient-to-br from-gray-300 to-gray-400 flex items-center justify-center text-gray-500 text-3xl mb-3">
                            <i class="fas fa-inbox"></i>
                        </div>
                        <p>Aucune réparation enregistrée</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Technicien du mois -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-trophy mr-2 text-yellow-500"></i>Technicien du mois
                </h3>
            </div>
            <div class="p-6">
                @if($stats['technicien_plus_actif'] && $stats['technicien_plus_actif']->reparations_count > 0)
                    <div class="text-center">
                        <div class="inline-block p-4 bg-yellow-100 rounded-full mb-4">
                            <i class="fas fa-user-cog text-yellow-600 text-3xl"></i>
                        </div>
                        <h4 class="text-xl font-bold text-gray-800">
                            {{ $stats['technicien_plus_actif']->prenom }} {{ $stats['technicien_plus_actif']->nom }}
                        </h4>
                        @if($stats['technicien_plus_actif']->specialite)
                            <p class="text-gray-600 mt-1">{{ $stats['technicien_plus_actif']->specialite }}</p>
                        @endif
                        <div class="mt-4">
                            <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full font-bold">
                                {{ $stats['technicien_plus_actif']->reparations_count }} intervention(s)
                            </span>
                        </div>
                        <div class="mt-6">
                            <a href="{{ route('techniciens.show', $stats['technicien_plus_actif']) }}" 
                               class="btn btn-secondary">
                                <i class="fas fa-user-circle mr-2"></i>Voir le profil
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-users text-3xl mb-2"></i>
                        <p>Pas encore de statistiques ce mois-ci</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Répartition par énergie -->
    <div class="bg-white rounded-lg shadow mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-gas-pump mr-2"></i>Répartition des véhicules par énergie
            </h3>
        </div>
        <div class="p-6">
            @if($stats['vehicules_par_energie']->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($stats['vehicules_par_energie'] as $energie)
                        <div class="text-center p-4 bg-gray-50 rounded-lg">
                            <div class="text-2xl font-bold text-blue-600">
                                {{ $energie->count }}
                            </div>
                            <div class="text-sm text-gray-600 mt-1">
                                @switch($energie->energie)
                                    @case('essence')
                                        <i class="fas fa-gas-pump text-orange-500 mr-1"></i>
                                        @break
                                    @case('diesel')
                                        <i class="fas fa-gas-pump text-gray-700 mr-1"></i>
                                        @break
                                    @case('électrique')
                                        <i class="fas fa-bolt text-yellow-500 mr-1"></i>
                                        @break
                                    @case('hybride')
                                        <i class="fas fa-leaf text-green-500 mr-1"></i>
                                        @break
                                @endswitch
                                {{ ucfirst($energie->energie) }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-4">Aucun véhicule avec énergie spécifiée</p>
            @endif
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="bg-white rounded-lg shadow-lg border border-gray-100 p-6 mb-8">
        <h2 class="text-xl font-bold mb-6 text-gray-800">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>Actions rapides
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('vehicules.create') }}" 
               class="relative overflow-hidden group flex items-center bg-gradient-to-r from-blue-500 to-blue-600 text-white px-6 py-4 rounded-lg hover:shadow-lg transition-all duration-300">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="absolute -right-10 -top-10 w-20 h-20 bg-white opacity-5 group-hover:opacity-10 transition-opacity"></div>
                <div class="w-12 h-12 rounded-full mr-4 bg-white bg-opacity-20 flex items-center justify-center shadow">
                    <i class="fas fa-car text-lg"></i>
                </div>
                <div class="relative z-10">
                    <div class="font-bold text-lg">Nouveau véhicule</div>
                    <div class="text-sm opacity-90">Ajouter un véhicule</div>
                </div>
            </a>
            
            <a href="{{ route('techniciens.create') }}" 
               class="relative overflow-hidden group flex items-center bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-lg hover:shadow-lg transition-all duration-300">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="absolute -right-10 -top-10 w-20 h-20 bg-white opacity-5 group-hover:opacity-10 transition-opacity"></div>
                <div class="w-12 h-12 rounded-full mr-4 bg-white bg-opacity-20 flex items-center justify-center shadow">
                    <i class="fas fa-user-cog text-lg"></i>
                </div>
                <div class="relative z-10">
                    <div class="font-bold text-lg">Nouveau technicien</div>
                    <div class="text-sm opacity-90">Ajouter un technicien</div>
                </div>
            </a>
            
            <a href="{{ route('reparations.create') }}" 
               class="relative overflow-hidden group flex items-center bg-gradient-to-r from-red-500 to-red-600 text-white px-6 py-4 rounded-lg hover:shadow-lg transition-all duration-300">
                <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity duration-300"></div>
                <div class="absolute -right-10 -top-10 w-20 h-20 bg-white opacity-5 group-hover:opacity-10 transition-opacity"></div>
                <div class="w-12 h-12 rounded-full mr-4 bg-white bg-opacity-20 flex items-center justify-center shadow">
                    <i class="fas fa-wrench text-lg"></i>
                </div>
                <div class="relative z-10">
                    <div class="font-bold text-lg">Nouvelle réparation</div>
                    <div class="text-sm opacity-90">Enregistrer une intervention</div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection