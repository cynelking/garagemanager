@extends('layouts.app')

@section('title', 'Fiche technicien')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- En-tête -->
    <div class="bg-gradient-to-r from-green-600 to-green-800 text-white rounded-t-xl p-6">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
            <div class="flex items-center">
                <div class="bg-white p-4 rounded-full mr-4">
                    <i class="fas fa-user-cog text-green-600 text-3xl"></i>
                </div>
                <div>
                    <h1 class="text-3xl font-bold">{{ $technicien->prenom }} {{ $technicien->nom }}</h1>
                    <div class="flex items-center mt-2 space-x-4">
                        @if($technicien->specialite)
                            <div class="flex items-center">
                                <i class="fas fa-certificate mr-2"></i>
                                <span>{{ $technicien->specialite }}</span>
                            </div>
                        @endif
                        <div class="flex items-center">
                            <i class="fas fa-hashtag mr-2"></i>
                            <span>ID: {{ $technicien->id }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4 md:mt-0">
                <div class="badge badge-primary text-lg px-4 py-2">
                    <i class="fas fa-wrench mr-2"></i>{{ $technicien->reparations->count() }} interventions
                </div>
            </div>
        </div>
    </div>

    <!-- Corps -->
    <div class="bg-white rounded-b-xl shadow-lg overflow-hidden">
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Colonne gauche : Informations et statistiques -->
                <div class="lg:col-span-2">
                    <!-- Onglets -->
                    <div class="border-b border-gray-200 mb-6">
                        <nav class="flex space-x-8">
                            <button id="tab-info" class="tab-button active py-3 px-1 border-b-2 border-green-500 font-medium text-green-600">
                                <i class="fas fa-info-circle mr-2"></i>Informations
                            </button>
                            <button id="tab-reparations" class="tab-button py-3 px-1 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700">
                                <i class="fas fa-wrench mr-2"></i>Interventions
                            </button>
                            <button id="tab-statistiques" class="tab-button py-3 px-1 border-b-2 border-transparent font-medium text-gray-500 hover:text-gray-700">
                                <i class="fas fa-chart-bar mr-2"></i>Statistiques
                            </button>
                        </nav>
                    </div>

                    <!-- Contenu des onglets -->
                    <div id="content-info" class="tab-content active">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Informations personnelles -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                    <i class="fas fa-user mr-2 text-blue-500"></i>Informations personnelles
                                </h3>
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Nom complet</span>
                                        <span class="font-semibold">{{ $technicien->prenom }} {{ $technicien->nom }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Spécialité</span>
                                        <span>
                                            @if($technicien->specialite)
                                                <span class="badge badge-secondary">{{ $technicien->specialite }}</span>
                                            @else
                                                <span class="text-gray-400">Généraliste</span>
                                            @endif
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">ID Technicien</span>
                                        <span class="font-mono">{{ $technicien->id }}</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Statistiques rapides -->
                            <div>
                                <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                    <i class="fas fa-chart-line mr-2 text-green-500"></i>Statistiques rapides
                                </h3>
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Total interventions</span>
                                        <span class="text-2xl font-bold text-green-600">{{ $technicien->reparations->count() }}</span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Ce mois-ci</span>
                                        <span class="font-semibold">
                                            @php
                                                $thisMonth = $technicien->reparations->where('date', '>=', now()->startOfMonth())->count();
                                                echo $thisMonth;
                                            @endphp
                                        </span>
                                    </div>
                                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                        <span class="text-gray-600">Dernière intervention</span>
                                        <span>
                                            @php
                                                $lastRep = $technicien->reparations->sortByDesc('date')->first();
                                                echo $lastRep ? $lastRep->date->format('d/m/Y') : 'Aucune';
                                            @endphp
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dernières interventions -->
                        <div class="mt-8">
                            <h3 class="text-lg font-bold text-gray-700 mb-4 flex items-center">
                                <i class="fas fa-history mr-2 text-purple-500"></i>Dernières interventions
                            </h3>
                            @if($technicien->reparations->count() > 0)
                                <div class="space-y-3">
                                    @foreach($technicien->reparations->sortByDesc('date')->take(5) as $reparation)
                                        <div class="border border-gray-200 rounded p-4 hover:bg-gray-50">
                                            <div class="flex justify-between items-start">
                                                <div>
                                                    <div class="flex items-center mb-2">
                                                        <span class="badge badge-gray">
                                                            {{ $reparation->date->format('d/m/Y') }}
                                                        </span>
                                                        @if($reparation->duree_main_oeuvre)
                                                            <span class="ml-2 text-sm text-gray-600">
                                                                <i class="fas fa-clock mr-1"></i>
                                                                {{ $reparation->duree_main_oeuvre }} min
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <p class="text-gray-700 mb-1">
                                                        {{ Str::limit($reparation->objet_reparation, 100) }}
                                                    </p>
                                                    @if($reparation->vehicule)
                                                        <p class="text-sm text-gray-600">
                                                            <i class="fas fa-car mr-1"></i>
                                                            {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                                            <span class="font-mono ml-2">{{ $reparation->vehicule->immatriculation }}</span>
                                                        </p>
                                                    @endif
                                                </div>
                                                <a href="{{ route('reparations.show', $reparation) }}"
                                                   class="text-blue-600 hover:text-blue-800 ml-4">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-4 text-center">
                                    <a href="#tab-reparations" class="text-green-600 hover:text-green-800 tab-link">
                                        <i class="fas fa-list mr-1"></i>Voir toutes les interventions
                                    </a>
                                </div>
                            @else
                                <div class="text-center py-6 text-gray-500">
                                    <i class="fas fa-wrench text-3xl mb-2"></i>
                                    <p>Aucune intervention enregistrée</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Onglet Interventions -->
                    <div id="content-reparations" class="tab-content hidden">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold text-gray-700">
                                Historique des interventions
                                <span class="text-sm font-normal text-gray-500">
                                    ({{ $technicien->reparations->count() }} intervention(s))
                                </span>
                            </h3>
                            <a href="{{ route('reparations.create') }}?technicien_id={{ $technicien->id }}"
                               class="btn btn-accent">
                                <i class="fas fa-plus mr-2"></i>Nouvelle intervention
                            </a>
                        </div>

                        @if($technicien->reparations->count() > 0)
                            <div class="space-y-4">
                                @foreach($technicien->reparations->sortByDesc('date') as $reparation)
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
                                                    @if($reparation->vehicule)
                                                        <p class="text-sm text-gray-600">
                                                            <i class="fas fa-car mr-1"></i>
                                                            Véhicule: {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                                            <span class="font-mono ml-2">{{ $reparation->vehicule->immatriculation }}</span>
                                                        </p>
                                                    @endif
                                                </div>
                                                <div class="mt-3 md:mt-0 md:ml-4 flex space-x-2">
                                                    <a href="{{ route('reparations.show', $reparation) }}"
                                                       class="btn btn-outline py-1 px-3">
                                                        <i class="fas fa-eye"></i>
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
                                <p class="text-gray-500">Aucune intervention enregistrée</p>
                                <a href="{{ route('reparations.create') }}?technicien_id={{ $technicien->id }}"
                                   class="btn btn-accent mt-4">
                                    <i class="fas fa-plus mr-2"></i>Ajouter la première intervention
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Onglet Statistiques -->
                    <div id="content-statistiques" class="tab-content hidden">
                        <h3 class="text-lg font-bold text-gray-700 mb-6">Statistiques détaillées</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                            <div class="bg-green-50 p-4 rounded-lg text-center">
                                <div class="text-3xl font-bold text-green-600">
                                    {{ $technicien->reparations->count() }}
                                </div>
                                <div class="text-sm text-green-800 mt-1">Interventions totales</div>
                            </div>
                            
                            <div class="bg-blue-50 p-4 rounded-lg text-center">
                                <div class="text-3xl font-bold text-blue-600">
                                    @php
                                        $totalMinutes = $technicien->reparations->sum('duree_main_oeuvre');
                                        echo $totalMinutes ? round($totalMinutes / 60) . 'h' : 'N/A';
                                    @endphp
                                </div>
                                <div class="text-sm text-blue-800 mt-1">Temps total travaillé</div>
                            </div>
                            
                            <div class="bg-purple-50 p-4 rounded-lg text-center">
                                <div class="text-3xl font-bold text-purple-600">
                                    @php
                                        $avgPerMonth = $technicien->reparations->count() > 0 
                                            ? round($technicien->reparations->count() / max(1, $technicien->created_at->diffInMonths(now())))
                                            : 0;
                                        echo $avgPerMonth;
                                    @endphp
                                </div>
                                <div class="text-sm text-purple-800 mt-1">Moyenne/mois</div>
                            </div>
                        </div>

                        <!-- Répartition par véhicule -->
                        @if($technicien->reparations->count() > 0)
                            <div class="bg-white border border-gray-200 rounded-lg p-4">
                                <h4 class="font-bold text-gray-700 mb-3">Véhicules les plus fréquents</h4>
                                <div class="space-y-3">
                                    @php
                                        $vehicleStats = $technicien->reparations->groupBy('vehicule_id')->map(function($reps, $vehicleId) {
                                            $vehicle = \App\Models\Vehicule::find($vehicleId);
                                            return [
                                                'vehicle' => $vehicle,
                                                'count' => $reps->count()
                                            ];
                                        })->sortByDesc('count')->take(5);
                                    @endphp
                                    
                                    @foreach($vehicleStats as $stat)
                                        @if($stat['vehicle'])
                                            <div class="flex items-center justify-between p-2 hover:bg-gray-50 rounded">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                                                        <i class="fas fa-car text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <p class="font-medium">{{ $stat['vehicle']->marque }} {{ $stat['vehicle']->modele }}</p>
                                                        <p class="text-xs text-gray-500">{{ $stat['vehicle']->immatriculation }}</p>
                                                    </div>
                                                </div>
                                                <div class="text-right">
                                                    <p class="font-bold">{{ $stat['count'] }} intervention(s)</p>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Colonne droite : Actions et métadonnées -->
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
                                    <span class="text-gray-600">Membre depuis:</span>
                                    <span class="font-medium">{{ $technicien->created_at->format('d/m/Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-600">Dernière modification:</span>
                                    <span class="font-medium">{{ $technicien->updated_at->format('d/m/Y H:i') }}</span>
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

                    <!-- Actions -->
                    <div class="card mb-6">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-tools mr-2"></i>Actions
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="space-y-3">
                                <a href="{{ route('techniciens.edit', $technicien) }}"
                                   class="btn btn-secondary w-full justify-center">
                                    <i class="fas fa-edit mr-2"></i>Modifier le technicien
                                </a>
                                
                                <a href="{{ route('reparations.create') }}?technicien_id={{ $technicien->id }}"
                                   class="btn btn-accent w-full justify-center">
                                    <i class="fas fa-plus-circle mr-2"></i>Nouvelle intervention
                                </a>
                                
                                <a href="{{ route('techniciens.index') }}"
                                   class="btn btn-outline w-full justify-center">
                                    <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
                                </a>
                                
                                <div class="border-t border-gray-200 pt-3">
                                    <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST"
                                          onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce technicien ? Ses interventions seront conservées mais sans technicien assigné.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline text-red-600 hover:text-red-800 w-full justify-center">
                                            <i class="fas fa-trash mr-2"></i>Supprimer le technicien
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Export (optionnel) -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="font-bold text-gray-700">
                                <i class="fas fa-download mr-2"></i>Export
                            </h3>
                        </div>
                        <div class="card-body text-center">
                            <div class="space-y-2">
                                <button class="btn btn-outline w-full justify-center">
                                    <i class="fas fa-file-pdf mr-2"></i>PDF
                                </button>
                                <button class="btn btn-outline w-full justify-center">
                                    <i class="fas fa-file-excel mr-2"></i>Excel
                                </button>
                            </div>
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
                tabs.forEach(t => {
                    t.classList.remove('active', 'border-green-500', 'text-green-600');
                    t.classList.add('border-transparent', 'text-gray-500');
                });
                contents.forEach(c => {
                    c.classList.remove('active');
                    c.style.display = 'none';
                });
                
                // Ajouter les classes actives
                this.classList.add('active', 'border-green-500', 'text-green-600');
                this.classList.remove('border-transparent', 'text-gray-500');
                const targetContent = document.getElementById(target);
                targetContent.classList.add('active');
                targetContent.style.display = 'block';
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
    });
</script>

<style>
    .tab-button.active {
        border-bottom-color: #10B981;
        color: #059669;
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
        animation: fadeIn 0.3s ease-in-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>
@endsection
EOF