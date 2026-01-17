@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('content')
<div class="container mx-auto px-4">
    <!-- Section Héros -->\n    <div class="mb-8 -mx-4 relative h-64 bg-gradient-to-r from-blue-600 to-blue-800 overflow-hidden rounded-b-xl">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(30, 58, 138, 0.9) 0%, rgba(30, 64, 175, 0.9) 100%);"></div>
        <div class="relative z-10 h-full flex flex-col justify-center items-center text-white text-center px-6">
            <h1 class="text-4xl md:text-5xl font-bold mb-3">
                <i class="fas fa-car-side mr-3"></i>Garage Manager
            </h1>
            <p class="text-lg md:text-xl opacity-90">Gestion complète de votre garage automobile</p>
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
        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300" style="border-left: 4px solid #3b82f6; background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%); border-radius: 0.5rem;">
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
                <div class="w-full h-20 rounded mt-4" style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.2) 0%, rgba(14, 165, 233, 0.2) 100%);"></div>
                <div class="mt-4">
                    <a href="{{ route('vehicules.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center font-semibold">
                        Voir tous les véhicules
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Techniciens -->
        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300" style="border-left: 4px solid #10b981; background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border-radius: 0.5rem;">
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
                <div class="w-full h-20 rounded mt-4" style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.2) 0%, rgba(52, 211, 153, 0.2) 100%);"></div>
                <div class="mt-4">
                    <a href="{{ route('techniciens.index') }}" class="text-green-600 hover:text-green-800 flex items-center font-semibold">
                        Voir l'équipe
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Réparations -->
        <div class="bg-white rounded-lg shadow-lg hover:shadow-xl transition-shadow duration-300" style="border-left: 4px solid #ef4444; background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%); border-radius: 0.5rem;">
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
                <div class="w-full h-20 rounded mt-4" style="background: linear-gradient(135deg, rgba(239, 68, 68, 0.2) 0%, rgba(248, 113, 113, 0.2) 100%);"></div>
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
            <div class="px-6 py-4 border-b border-gray-200" style="background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%); border-left: 4px solid #3b82f6;">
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
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-blue-50 hover:border-blue-300 transition-all duration-200">
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-sm font-medium text-gray-700">
                                        {{ $reparation->date->format('d/m/Y') }}
                                    </span>
                                    @if($reparation->duree_main_oeuvre)
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded">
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
                        @endforeach
                    </div>
                    <div class="mt-4 text-center">
                        <a href="{{ route('reparations.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                            Voir toutes les réparations →
                        </a>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-wrench text-4xl mb-2 opacity-30"></i>
                        <p>Aucune réparation enregistrée</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Technicien du mois -->
        <div class="bg-white rounded-lg shadow-lg border border-gray-100 overflow-hidden" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-left: 4px solid #eab308;">
            <div class="px-6 py-4 border-b border-yellow-200" style="background: linear-gradient(135deg, #fef08a 0%, #fde047 100%);">
                <h3 class="text-lg font-semibold text-gray-800">
                    <i class="fas fa-trophy mr-2 text-yellow-500"></i>Technicien du mois
                </h3>
            </div>
            <div class="p-6">
                @if($stats['technicien_plus_actif'] && $stats['technicien_plus_actif']->reparations_count > 0)
                    <div class="text-center">
                        <div class="relative inline-block mb-4">
                            <div class="w-24 h-24 rounded-full shadow-lg" style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-user-cog text-white text-4xl"></i>
                            </div>
                            <div class="absolute bottom-0 right-0 bg-yellow-400 rounded-full p-2 border-2 border-white shadow-lg">
                                <i class="fas fa-star text-yellow-700 text-sm"></i>
                            </div>
                        </div>
                        <h4 class="text-xl font-bold text-gray-800">
                            {{ $stats['technicien_plus_actif']->prenom }} {{ $stats['technicien_plus_actif']->nom }}
                        </h4>
                        @if($stats['technicien_plus_actif']->specialite)
                            <p class="text-gray-600 mt-1 text-sm">{{ $stats['technicien_plus_actif']->specialite }}</p>
                        @endif
                        <div class="mt-4">
                            <span class="bg-yellow-200 text-yellow-800 px-4 py-2 rounded-full font-bold inline-block">
                                <i class="fas fa-fire mr-1 text-orange-500"></i>
                                {{ $stats['technicien_plus_actif']->reparations_count }} intervention(s)
                            </span>
                        </div>
                        <div class="mt-6">
                            <a href="{{ route('techniciens.show', $stats['technicien_plus_actif']) }}" 
                               class="inline-block text-white px-6 py-2 rounded-lg font-semibold transition-colors duration-200"
                               style="background: linear-gradient(135deg, #eab308 0%, #d97706 100%); cursor: pointer;">
                                <i class="fas fa-user-circle mr-2"></i>Voir le profil
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <i class="fas fa-users text-4xl mb-2 opacity-30"></i>
                        <p>Pas encore de statistiques ce mois-ci</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Répartition par énergie -->
    <div class="bg-white rounded-lg shadow-lg border border-gray-100 mb-8 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200" style="background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); border-left: 4px solid #8b5cf6;">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-gas-pump mr-2 text-purple-500"></i>Répartition des véhicules par énergie
            </h3>
        </div>
        <div class="p-6">
            @if($stats['vehicules_par_energie']->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($stats['vehicules_par_energie'] as $energie)
                        <div class="text-center p-4 rounded-lg" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(168, 85, 247, 0.1) 100%); border: 1px solid rgba(139, 92, 246, 0.3);">
                            <div class="text-2xl font-bold text-purple-600">
                                {{ $energie->count }}
                            </div>
                            <div class="text-sm text-gray-600 mt-2">
                                @switch($energie->energie)
                                    @case('essence')
                                        <i class="fas fa-gas-pump text-orange-500 mr-1"></i>Essence
                                        @break
                                    @case('diesel')
                                        <i class="fas fa-gas-pump text-gray-700 mr-1"></i>Diesel
                                        @break
                                    @case('électrique')
                                        <i class="fas fa-bolt text-yellow-500 mr-1"></i>Électrique
                                        @break
                                    @case('hybride')
                                        <i class="fas fa-leaf text-green-500 mr-1"></i>Hybride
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
    <div class="bg-white rounded-lg shadow-lg border border-gray-100 p-6 overflow-hidden" style="background: linear-gradient(135deg, #f9fafb 0%, #f3f4f6 100%);">
        <h2 class="text-xl font-bold mb-6 text-gray-800">
            <i class="fas fa-bolt mr-2 text-yellow-500"></i>Actions rapides
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('vehicules.create') }}" 
               class="flex items-center text-white px-6 py-4 rounded-lg hover:shadow-lg transition-all duration-300"
               style="background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%); border-left: 4px solid #1d4ed8;">
                <div class="mr-4" style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 0.5rem; width: 3.5rem; height: 3.5rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus text-2xl"></i>
                </div>
                <div>
                    <div class="font-bold text-lg">Nouveau véhicule</div>
                    <div class="text-sm opacity-90">Ajouter un véhicule</div>
                </div>
            </a>
            
            <a href="{{ route('techniciens.create') }}" 
               class="flex items-center text-white px-6 py-4 rounded-lg hover:shadow-lg transition-all duration-300"
               style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border-left: 4px solid #047857;">
                <div class="mr-4" style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 0.5rem; width: 3.5rem; height: 3.5rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-user-plus text-2xl"></i>
                </div>
                <div>
                    <div class="font-bold text-lg">Nouveau technicien</div>
                    <div class="text-sm opacity-90">Ajouter un technicien</div>
                </div>
            </a>
            
            <a href="{{ route('reparations.create') }}" 
               class="flex items-center text-white px-6 py-4 rounded-lg hover:shadow-lg transition-all duration-300"
               style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-left: 4px solid #b91c1c;">
                <div class="mr-4" style="background: rgba(255,255,255,0.2); padding: 0.75rem; border-radius: 0.5rem; width: 3.5rem; height: 3.5rem; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-wrench text-2xl"></i>
                </div>
                <div>
                    <div class="font-bold text-lg">Nouvelle réparation</div>
                    <div class="text-sm opacity-90">Enregistrer une intervention</div>
                </div>
            </a>
        </div>
    </div>
</div>
@endsection
