@extends('layouts.app')

@section('title', 'Fiche véhicule')
@section('subtitle', 'Détails complets du véhicule')

@section('breadcrumb')
    <li><a href="{{ route('vehicules.index') }}" class="hover:text-blue-600">Véhicules</a></li>
    <li><i class="fas fa-chevron-right text-xs mx-2"></i></li>
    <li>{{ $vehicule->immatriculation }}</li>
@endsection

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tête -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white rounded-t-xl p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="flex items-center">
                <div class="bg-white p-4 rounded-full mr-4">
                    <i class="fas fa-car text-blue-600 text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $vehicule->marque }} {{ $vehicule->modele }}</h1>
                    <div class="flex items-center mt-2 space-x-4">
                        <div class="flex items-center">
                            <i class="fas fa-id-card mr-2"></i>
                            <span class="font-mono text-xl">{{ $vehicule->immatriculation }}</span>
                        </div>
                        @if($vehicule->couleur)
                            <div class="flex items-center">
                                <i class="fas fa-palette mr-2"></i>
                                <span>{{ $vehicule->couleur }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="badge badge-primary text-lg px-4 py-2">
                    <i class="fas fa-hashtag mr-2"></i>ID: {{ $vehicule->id }}
                </div>
            </div>
        </div>
    </div>

    <!-- Corps -->
    <div class="bg-white rounded-b-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne gauche : Informations générales -->
                <div class="lg:col-span-2">
                    <!-- Onglets -->
                    <div class="border-b border-gray-200 mb-6">
                        <nav class="flex space-x-8">
                            <button id="tab-info" class="tab-button active py-3 px-1 border-b-2 border-blue-500 font-medium text-blue-600">
                                <i class="fas fa-info-circle mr-2"></i>Informations
                            </button>
                            <button id="tab-reparations" class="tab-button py-3 px-1 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700">
                                <i class="fas fa-wrench mr-2"></i>Réparations
                            </button>
                            <button id="tab-statistiques" class="tab-button py-3 px-1 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700">
                                <i class="fas fa-chart-bar mr-2"></i>Statistiques
                            </button>
                        </nav>
                    </div>

                    <!-- Contenu des onglets -->
                    <div id="content-info" class="tab-content active">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Informations principales -->
                            <div class="space-y-6">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                        <i class="fas fa-car mr-2 text-blue-500"></i>Informations du véhicule
                                    </h3>
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Marque/Modèle</span>
                                            <span class="font-semibold">{{ $vehicule->marque }} {{ $vehicule->modele }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Immatriculation</span>
                                            <span class="font-mono font-bold">{{ $vehicule->immatriculation }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Couleur</span>
                                            <div class="flex items-center">
                                                @if($vehicule->couleur)
                                                    <div class="w-4 h-4 rounded-full mr-2 border border-gray-300" style="background-color: {{ $vehicule->couleur }}"></div>
                                                    <span>{{ $vehicule->couleur }}</span>
                                                @else
                                                    <span class="text-gray-400">Non spécifiée</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Année</span>
                                            <span>{{ $vehicule->annee ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Caractéristiques techniques -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                        <i class="fas fa-cogs mr-2 text-green-500"></i>Caractéristiques techniques
                                    </h3>
                                    <div class="space-y-4">
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Kilométrage</span>
                                            <span class="font-semibold">
                                                @if($vehicule->kilometrage)
                                                    {{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km
                                                @else
                                                    <span class="text-gray-400">Non spécifié</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Type d'énergie</span>
                                            <span>
                                                @if($vehicule->energie)
                                                    @switch($vehicule->energie)
                                                        @case('essence')
                                                            <span class="badge badge-accent">
                                                                <i class="fas fa-gas-pump mr-1"></i>Essence
                                                            </span>
                                                            @break
                                                        @case('diesel')
                                                            <span class="badge badge-gray">
                                                                <i class="fas fa-gas-pump mr-1"></i>Diesel
                                                            </span>
                                                            @break
                                                        @case('électrique')
                                                            <span class="badge badge-primary">
                                                                <i class="fas fa-bolt mr-1"></i>Électrique
                                                            </span>
                                                            @break
                                                        @case('hybride')
                                                            <span class="badge badge-secondary">
                                                                <i class="fas fa-leaf mr-1"></i>Hybride
                                                            </span>
                                                            @break
                                                    @endswitch
                                                @else
                                                    <span class="text-gray-400">Non spécifié</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Boîte de vitesse</span>
                                            <span>{{ $vehicule->boite ? ucfirst($vehicule->boite) : 'N/A' }}</span>
                                        </div>
                                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                            <span class="text-gray-600">Carrosserie</span>
                                            <span>{{ $vehicule->carrosserie ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Historique et actions -->
                            <div class="space-y-6">
                                <!-- Historique des réparations récentes -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                        <i class="fas fa-history mr-2 text-purple-500"></i>Dernières interventions
                                    </h3>
                                    @if($vehicule->reparations->count() > 0)
                                        <div class="space-y-3 max-h-80 overflow-y-auto pr-2">
                                            @foreach($vehicule->reparations->sortByDesc('date')->take(5) as $reparation)
                                                <div class="border border-gray-200 rounded p-3 hover:bg-gray-50">
                                                    <div class="flex justify-between items-start">
                                                        <div>
                                                            <div class="flex items-center mb-1">
                                                                <span class="badge badge-gray text-xs">
                                                                    {{ $reparation->date->format('d/m/Y') }}
                                                                </span>
                                                                @if($reparation->duree_main_oeuvre)
                                                                    <span class="ml-2 text-xs text-gray-500">
                                                                        <i class="fas fa-clock mr-1"></i>
                                                                        {{ $reparation->duree_main_oeuvre }} min
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            <p class="text-sm text-gray-700">
                                                                {{ Str::limit($reparation->objet_reparation, 80) }}
                                                            </p>
                                                            @if($reparation->technicien)
                                                                <p class="text-xs text-gray-500 mt-1">
                                                                    <i class="fas fa-user mr-1"></i>
                                                                    {{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }}
                                                                </p>
                                                            @endif
                                                        </div>
                                                        <a href="{{ route('reparations.show', $reparation) }}"
                                                           class="text-blue-600 hover:text-blue-800 ml-2"
                                                           title="Voir détails">
                                                            <i class="fas fa-external-link-alt text-sm"></i>
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mt-3 text-center">
                                            <a href="#tab-reparations" class="text-blue-600 hover:text-blue-800 text-sm tab-link">
                                                <i class="fas fa-list mr-1"></i>Voir toutes les réparations
                                            </a>
                                        </div>
                                    @else
                                        <div class="text-center py-6 text-gray-500">
                                            <i class="fas fa-wrench text-3xl mb-2"></i>
                                            <p>Aucune réparation enregistrée</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- Actions rapides -->
                                <div>
                                    <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                        <i class="fas fa-bolt mr-2 text-yellow-500"></i>Actions rapides
                                    </h3>
                                    <div class="grid grid-cols-2 gap-3">
                                        <a href="{{ route('reparations.create') }}?vehicule_id={{ $vehicule->id }}"
                                           class="btn btn-accent text-center py-2">
                                            <i class="fas fa-plus mr-1"></i>Nouvelle réparation
                                        </a>
                                        <a href="{{ route('vehicules.edit', $vehicule) }}"
                                           class="btn btn-secondary text-center py-2">
                                            <i class="fas fa-edit mr-1"></i>Modifier
                                        </a>
                                        <a href="{{ route('vehicules.index') }}"
                                           class="btn btn-outline text-center py-2 col-span-2">
                                            <i class="fas fa-arrow-left mr-1"></i>Retour à la liste
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Onglet Réparations -->
                    <div id="content-reparations" class="tab-content hidden">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-700">
                                Historique complet des réparations
                                <span class="text-sm font-normal text-gray-500">
                                    ({{ $vehicule->reparations->count() }} réparation(s))
                                </span>
                            </h3>
                            <a href="{{ route('reparations.create') }}?vehicule_id={{ $vehicule->id }}"
                               class="btn btn-accent">
                                <i class="fas fa-plus mr-2"></i>Nouvelle réparation
                            </a>
                        </div>

                        @if($vehicule->reparations->count() > 0)
                            <div class="space-y-4">
                                @foreach($vehicule->reparations->sortByDesc('date') as $reparation)
                                    <div class="card hover:shadow-md transition-shadow">
                                        <div class="card-body">
                                            <div class="flex flex-col md:flex-row md:items-center justify-between">
                                                <div class="flex-1">
                                                    <div class="flex items-center mb-2">
                                                        <span class="badge badge-primary mr-3">
                                                            {{ $reparation->date->format('d/m/Y') }}
                                                        </span>
                                                        @if($reparation->duree_main_oeuvre)
                                                            <span class="badge badge-gray">
                                                                <i class="fas fa-clock mr-1"></i>
                                                                {{ $reparation->duree_main_oeuvre }} min
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <p class="text-gray-700 mb-2">{{ $reparation->objet_reparation }}</p>
                                                    @if($reparation->technicien)
                                                        <p class="text-sm text-gray-600">
                                                            <i class="fas fa-user-cog mr-1"></i>
                                                            Technicien: {{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }}
                                                            @if($reparation->technicien->specialite)
                                                                <span class="ml-2 text-xs bg-green-100 text-green-800 px-2 py-1 rounded">
                                                                    {{ $reparation->technicien->specialite }}
                                                                </span>
                                                            @endif
                                                        </p>
                                                    @endif
                                                </div>
                                                <div class="mt-3 md:mt-0 md:ml-4 flex space-x-2">
                                                    <a href="{{ route('reparations.show', $reparation) }}"
                                                       class="btn btn-outline py-1 px-3">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('reparations.edit', $reparation) }}"
                                                       class="btn btn-outline py-1 px-3">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <i class="fas fa-wrench text-4xl text-gray-300 mb-3"></i>
                                <p class="text-gray-500">Aucune réparation enregistrée pour ce véhicule</p>
                                <a href="{{ route('reparations.create') }}?vehicule_id={{ $vehicule->id }}"
                                   class="btn btn-accent mt-4">
                                    <i class="fas fa-plus mr-2"></i>Ajouter la première réparation
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Onglet Statistiques -->
                    <div id="content-statistiques" class="tab-content hidden">
                        <h3 class="text-lg font-bold text-gray-700 mb-6">Statistiques du véhicule</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <div class="text-3xl font-bold text-blue-600">
                                    {{ $vehicule->reparations->count() }}
                                </div>
                                <div class="text-sm text-blue-800 mt-1">Réparations totales</div>
                            </div>
                            
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <div class="text-3xl font-bold text-green-600">
                                    @php
                                        $totalMinutes = $vehicule->reparations->sum('duree_main_oeuvre');
                                        echo $totalMinutes ? round($totalMinutes / 60) . 'h' : 'N/A';
                                    @endphp
                                </div>
                                <div class="text-sm text-green-800 mt-1">Temps total de réparation</div>
                            </div>
                            
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <div class="text-3xl font-bold text-purple-600">
                                    @php
                                        $lastRep = $vehicule->reparations->sortByDesc('date')->first();
                                        echo $lastRep ? $lastRep->date->diffForHumans() : 'Jamais';
                                    @endphp
                                </div>
                                <div class="text-sm text-purple-800 mt-1">Dernière intervention</div>
                            </div>
                        </div>

                        <!-- Répartition par technicien -->
                        @if($vehicule->reparations->count() > 0)
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <h4 class="font-bold text-gray-700 mb-3">Répartition par technicien</h4>
                                <div class="space-y-3">
                                    @php
                                        $techStats = $vehicule->reparations->groupBy('technicien_id')->map(function($reps, $techId) {
                                            $tech = \App\Models\Technicien::find($techId);
                                            return [
                                                'technicien' => $tech,
                                                'count' => $reps->count(),
                                                'total_minutes' => $reps->sum('duree_main_oeuvre')
                                            ];
                                        })->sortByDesc('count');
                                    @endphp
                                    
                                    @foreach($techStats as $stat)
                                        @if($stat['technicien'])
                                            <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                        <i class="fas fa-user text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-medium">{{ $stat['technicien']->prenom }} {{ $stat['technicien']->nom }}</p>
                                                        @if($stat['technicien']->specialite)
                                                            <p class="text-xs text-gray-500">{{ $stat['technicien']->specialite }}</p>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-bold">{{ $stat['count'] }} intervention(s)</p>
                                                    @if($stat['total_minutes'])
                                                        <p class="text-sm text-gray-500">{{ $stat['total_minutes'] }} minutes totales</p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Colonne droite : Métadonnées et résumé -->
                <div>
                    <!-- Résumé -->
                    <div class="card mb-6">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-file-alt mr-2"></i>Résumé
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Date d'ajout:</span>
                                    <span class="font-medium">{{ $vehicule->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Dernière modification:</span>
                                    <span class="font-medium">{{ $vehicule->updated_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Âge du véhicule:</span>
                                    <span class="font-medium">
                                        @if($vehicule->annee)
                                            {{ date('Y') - $vehicule->annee }} ans
                                        @else
                                            N/A
                                        @endif
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Statut:</span>
                                    <span class="badge badge-primary">
                                        <i class="fas fa-check-circle mr-1"></i>Actif
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions administratives -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-tools mr-2"></i>Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                <a href="{{ route('vehicules.edit', $vehicule) }}"
                                   class="btn btn-secondary w-full justify-center">
                                    <i class="fas fa-edit mr-2"></i>Modifier le véhicule
                                </a>
                                
                                <a href="{{ route('reparations.create') }}?vehicule_id={{ $vehicule->id }}"
                                   class="btn btn-accent w-full justify-center">
                                    <i class="fas fa-plus-circle mr-2"></i>Nouvelle réparation
                                </a>
                                
                                <div class="border-t border-gray-200 pt-3">
                                    <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ? Toutes ses réparations seront également supprimées.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline text-red-600 hover:text-red-800 w-full justify-center">
                                            <i class="fas fa-trash mr-2"></i>Supprimer le véhicule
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
                                <!-- Placeholder pour QR Code -->
                                <div class="w-32 h-32 bg-gray-300 rounded flex items-center justify-center mx-auto">
                                    <i class="fas fa-qrcode text-gray-500 text-4xl"></i>
                                </div>
                            </div>
                            <p class="text-sm text-gray-600 mt-3">
                                Scannez pour accéder à cette fiche
                            </p>
                            <p class="text-xs text-gray-500 mt-1 font-mono">
                                ID: {{ $vehicule->id }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Gestion des onglets
    document.addEventListener('DOMContentLoaded', function() {
        const tabs = document.querySelectorAll('.tab-button');
        const contents = document.querySelectorAll('.tab-content');
        const tabLinks = document.querySelectorAll('.tab-link');
        
        tabs.forEach(tab => {
            tab.addEventListener('click', function() {
                const target = this.id.replace('tab-', 'content-');
                
                // Retirer les classes actives
                tabs.forEach(t => t.classList.remove('active', 'border-blue-500', 'text-blue-600'));
                tabs.forEach(t => t.classList.add('border-transparent', 'text-gray-500'));
                contents.forEach(c => {
                    c.classList.remove('active');
                    c.classList.add('hidden');
                });
                
                // Ajouter les classes actives
                this.classList.add('active', 'border-blue-500', 'text-blue-600');
                this.classList.remove('border-transparent', 'text-gray-500');
                document.getElementById(target).classList.add('active');
                document.getElementById(target).classList.remove('hidden');
            });
        });
        
        // Gérer les liens vers les onglets
        tabLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const targetTab = this.getAttribute('href').replace('#tab-', 'tab-');
                document.getElementById(targetTab).click();
            });
        });
        
        // Activer l'onglet des réparations si présent dans l'URL
        if (window.location.hash === '#tab-reparations') {
            document.getElementById('tab-reparations').click();
        }
    });
</script>

<style>
    .tab-button.active {
        border-bottom-color: #3B82F6;
        color: #1E40AF;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endsection