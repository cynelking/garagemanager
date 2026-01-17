@extends('layouts.app')

@section('title', 'Détails de la réparation')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tête -->
    <div class="bg-gradient-to-r from-red-600 to-red-800 text-white rounded-t-xl p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="flex items-center">
                <div class="bg-white p-4 rounded-full mr-4">
                    <i class="fas fa-wrench text-red-600 text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">Réparation #{{ $reparation->id }}</h1>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="flex items-center">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            <span class="text-xl">{{ $reparation->date->format('d/m/Y') }}</span>
                        </div>
                        @if($reparation->duree_main_oeuvre)
                            <div class="flex items-center">
                                <i class="fas fa-clock mr-2"></i>
                                <span>{{ $reparation->duree_main_oeuvre }} minutes</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="badge badge-primary text-lg px-4 py-2">
                    <i class="fas fa-hashtag mr-2"></i>ID: {{ $reparation->id }}
                </div>
            </div>
        </div>
    </div>

    <!-- Corps -->
    <div class="bg-white rounded-b-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne gauche : Informations principales -->
                <div class="lg:col-span-2">
                    <!-- Description -->
                    <div class="card mb-6">
                        <div class="card-header">
                            <h3 class="text-lg font-bold text-gray-700">
                                <i class="fas fa-clipboard-list mr-2 text-red-500"></i>Description des travaux
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="prose max-w-none">
                                <p class="text-gray-700 whitespace-pre-line">{{ $reparation->objet_reparation }}</p>
                            </div>
                            <div class="mt-4 flex justify-between items-center text-sm text-gray-500">
                                <div>
                                    <i class="fas fa-text-width mr-1"></i>
                                    {{ strlen($reparation->objet_reparation) }} caractères
                                </div>
                                <div>
                                    <i class="fas fa-file-word mr-1"></i>
                                    {{ str_word_count($reparation->objet_reparation) }} mots
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations connexes -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Véhicule -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="font-bold text-gray-700">
                                    <i class="fas fa-car mr-2 text-blue-500"></i>Véhicule
                                </h3>
                            </div>
                            <div class="card-body">
                                @if($reparation->vehicule)
                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-car text-blue-600"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-800">
                                                    {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                                </h4>
                                                <p class="text-gray-600 font-mono">
                                                    {{ $reparation->vehicule->immatriculation }}
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 gap-2 text-sm">
                                            <div>
                                                <span class="text-gray-500">Année:</span>
                                                <p>{{ $reparation->vehicule->annee ?? 'N/A' }}</p>
                                            </div>
                                            <div>
                                                <span class="text-gray-500">Kilométrage:</span>
                                                <p>
                                                    @if($reparation->vehicule->kilometrage)
                                                        {{ number_format($reparation->vehicule->kilometrage, 0, ',', ' ') }} km
                                                    @else
                                                        N/A
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        
                                        <div class="pt-2">
                                            <a href="{{ route('vehicules.show', $reparation->vehicule) }}"
                                               class="btn btn-outline w-full justify-center">
                                                <i class="fas fa-external-link-alt mr-2"></i>Voir la fiche du véhicule
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-gray-500">
                                        <i class="fas fa-car text-3xl mb-2"></i>
                                        <p>Véhicule supprimé</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Technicien -->
                        <div class="card">
                            <div class="card-header">
                                <h3 class="font-bold text-gray-700">
                                    <i class="fas fa-user-cog mr-2 text-green-500"></i>Technicien
                                </h3>
                            </div>
                            <div class="card-body">
                                @if($reparation->technicien)
                                    <div class="space-y-3">
                                        <div class="flex items-center">
                                            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                                <i class="fas fa-user-cog text-green-600"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-bold text-gray-800">
                                                    {{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }}
                                                </h4>
                                                @if($reparation->technicien->specialite)
                                                    <p class="text-gray-600">{{ $reparation->technicien->specialite }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        
                                        <div class="text-sm">
                                            <div class="flex justify-between items-center mb-1">
                                                <span class="text-gray-500">Total interventions:</span>
                                                <span class="font-medium">{{ $reparation->technicien->reparations->count() }}</span>
                                            </div>
                                            <div class="flex justify-between items-center">
                                                <span class="text-gray-500">Membre depuis:</span>
                                                <span>{{ $reparation->technicien->created_at->format('d/m/Y') }}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="pt-2">
                                            <a href="{{ route('techniciens.show', $reparation->technicien) }}"
                                               class="btn btn-outline w-full justify-center">
                                                <i class="fas fa-external-link-alt mr-2"></i>Voir le profil
                                            </a>
                                        </div>
                                    </div>
                                @else
                                    <div class="text-center py-4 text-gray-500">
                                        <i class="fas fa-user-slash text-3xl mb-2"></i>
                                        <p>Technicien non assigné</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite : Métadonnées et actions -->
                <div>
                    <!-- Détails techniques -->
                    <div class="card mb-6">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-cogs mr-2"></i>Détails techniques
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Date:</span>
                                    <span class="font-medium">{{ $reparation->date->format('d/m/Y') }}</span>
                                </div>
                                
                                @if($reparation->duree_main_oeuvre)
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">Durée:</span>
                                        <span class="font-medium">{{ $reparation->duree_main_oeuvre }} minutes</span>
                                    </div>
                                    
                                    <div class="flex justify-between items-center">
                                        <span class="text-gray-600">En heures:</span>
                                        <span class="font-medium">
                                            @php
                                                $hours = floor($reparation->duree_main_oeuvre / 60);
                                                $minutes = $reparation->duree_main_oeuvre % 60;
                                                echo $hours > 0 ? "{$hours}h " : '';
                                                echo $minutes > 0 ? "{$minutes}min" : '';
                                            @endphp
                                        </span>
                                    </div>
                                @endif
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Statut:</span>
                                    <span class="badge badge-primary">
                                        <i class="fas fa-check-circle mr-1"></i>Terminée
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Historique -->
                    <div class="card mb-6">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-history mr-2"></i>Historique
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Créée le:</span>
                                    <span class="font-medium">{{ $reparation->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Modifiée le:</span>
                                    <span class="font-medium">{{ $reparation->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                                
                                <div class="pt-2 border-t border-gray-200">
                                    <div class="text-xs text-gray-500">
                                        @if($reparation->created_at != $reparation->updated_at)
                                            <i class="fas fa-sync-alt mr-1"></i>
                                            Modifiée {{ $reparation->updated_at->diffForHumans() }}
                                        @else
                                            <i class="fas fa-plus-circle mr-1"></i>
                                            Créée {{ $reparation->created_at->diffForHumans() }}
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-tools mr-2"></i>Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                <a href="{{ route('reparations.edit', $reparation) }}"
                                   class="btn btn-secondary w-full justify-center">
                                    <i class="fas fa-edit mr-2"></i>Modifier
                                </a>
                                
                                <a href="{{ route('reparations.create') }}"
                                   class="btn btn-accent w-full justify-center">
                                    <i class="fas fa-plus mr-2"></i>Nouvelle réparation
                                </a>
                                
                                <a href="{{ route('reparations.index') }}"
                                   class="btn btn-outline w-full justify-center">
                                    <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
                                </a>
                                
                                <div class="border-t border-gray-200 pt-3">
                                    <form action="{{ route('reparations.destroy', $reparation) }}" method="POST"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette réparation ? Cette action est irréversible.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline text-red-600 hover:text-red-800 w-full justify-center">
                                            <i class="fas fa-trash mr-2"></i>Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- QR Code (optionnel) -->
                    <div class="card mt-6">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-qrcode mr-2"></i>QR Code
                            </h3>
                        </div>
                        <div class="card-body text-center">
                            <div class="bg-gray-100 p-4 rounded-lg inline-block">
                                <div class="w-24 h-24 bg-gray-300 rounded flex items-center justify-center mx-auto">
                                    <i class="fas fa-qrcode text-gray-500 text-3xl"></i>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-3">
                                Scan pour voir cette fiche
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection