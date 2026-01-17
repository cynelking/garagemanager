@extends('layouts.app')

@section('title', 'Réparations')
@section('subtitle', 'Historique des interventions')

@section('breadcrumb')
    <li><i class="fas fa-wrench mr-1"></i>Réparations</li>
@endsection

@section('content')
<div class="container mx-auto px-4">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Gestion des Réparations</h1>
            <p class="text-gray-600 mt-1">Historique complet des interventions</p>
        </div>
        <a href="{{ route('reparations.create') }}" class="btn btn-accent">
            <i class="fas fa-plus mr-2"></i>Nouvelle réparation
        </a>
    </div>

    <!-- Statistiques rapides -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-red-600">{{ $reparations->total() }}</div>
            <div class="text-sm text-gray-600">Réparations totales</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-green-600">
                @php
                    $thisMonth = \App\Models\Reparation::whereMonth('date', now()->month)->count();
                    echo $thisMonth;
                @endphp
            </div>
            <div class="text-sm text-gray-600">Ce mois-ci</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-blue-600">
                @php
                    $avgTime = \App\Models\Reparation::whereNotNull('duree_main_oeuvre')->avg('duree_main_oeuvre');
                    echo $avgTime ? round($avgTime) . ' min' : 'N/A';
                @endphp
            </div>
            <div class="text-sm text-gray-600">Durée moyenne</div>
        </div>
        <div class="bg-white p-4 rounded-lg shadow text-center">
            <div class="text-2xl font-bold text-purple-600">
                @php
                    $today = \App\Models\Reparation::whereDate('date', today())->count();
                    echo $today;
                @endphp
            </div>
            <div class="text-sm text-gray-600">Aujourd'hui</div>
        </div>
    </div>

    <!-- Filtres avancés -->
    <div class="mb-6 bg-white p-6 rounded-lg shadow">
        <form method="GET" action="{{ route('reparations.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Recherche</label>
                    <div class="relative">
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Description, pièces, observations..."
                               class="form-input pl-10">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date début</label>
                    <input type="date" 
                           name="date_from" 
                           value="{{ request('date_from') }}"
                           class="form-input">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date fin</label>
                    <input type="date" 
                           name="date_to" 
                           value="{{ request('date_to') }}"
                           class="form-input">
                </div>
                
                <div class="flex items-end space-x-2">
                    <button type="submit" class="btn btn-accent flex-1">
                        <i class="fas fa-filter mr-2"></i>Appliquer
                    </button>
                    <a href="{{ route('reparations.index') }}" class="btn btn-outline">
                        <i class="fas fa-redo"></i>
                    </a>
                </div>
            </div>
            
            <!-- Filtres supplémentaires -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée minimale (min)</label>
                    <input type="number" 
                           name="duree_min" 
                           value="{{ request('duree_min') }}"
                           placeholder="0"
                           min="0"
                           class="form-input">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Durée maximale (min)</label>
                    <input type="number" 
                           name="duree_max" 
                           value="{{ request('duree_max') }}"
                           placeholder="480"
                           max="480"
                           class="form-input">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tri par</label>
                    <select name="sort" class="form-select">
                        <option value="date_desc" {{ request('sort') == 'date_desc' ? 'selected' : '' }}>Date (récent → ancien)</option>
                        <option value="date_asc" {{ request('sort') == 'date_asc' ? 'selected' : '' }}>Date (ancien → récent)</option>
                        <option value="duree_desc" {{ request('sort') == 'duree_desc' ? 'selected' : '' }}>Durée (long → court)</option>
                        <option value="duree_asc" {{ request('sort') == 'duree_asc' ? 'selected' : '' }}>Durée (court → long)</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Liste des réparations -->
    <div class="bg-white rounded-lg shadow overflow-hidden mb-6">
        @if($reparations->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Véhicule</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Technicien</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($reparations as $reparation)
                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex flex-col">
                                        <div class="text-sm font-medium text-gray-900">{{ $reparation->date->format('d/m/Y') }}</div>
                                        <div class="text-xs text-gray-500">{{ $reparation->date->format('H:i') }}</div>
                                        <div class="text-xs text-gray-400 mt-1">
                                            {{ $reparation->date->diffForHumans() }}
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4">
                                    @if($reparation->vehicule)
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-car text-blue-600"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $reparation->vehicule->marque }} {{ $reparation->vehicule->modele }}
                                                </div>
                                                <div class="text-sm text-gray-500 font-mono">
                                                    {{ $reparation->vehicule->immatriculation }}
                                                </div>
                                                @if($reparation->vehicule->annee)
                                                    <div class="text-xs text-gray-400">
                                                        {{ $reparation->vehicule->annee }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-gray-400 italic">
                                            <i class="fas fa-car-crash mr-1"></i>
                                            Véhicule supprimé
                                        </div>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4">
                                    @if($reparation->technicien)
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10 bg-green-100 rounded-full flex items-center justify-center">
                                                <i class="fas fa-user-cog text-green-600"></i>
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $reparation->technicien->prenom }} {{ $reparation->technicien->nom }}
                                                </div>
                                                @if($reparation->technicien->specialite)
                                                    <div class="text-xs text-gray-600">
                                                        {{ $reparation->technicien->specialite }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @else
                                        <div class="text-gray-400 italic">
                                            <i class="fas fa-user-slash mr-1"></i>
                                            Non assigné
                                        </div>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4">
                                    <div class="max-w-xs">
                                        <div class="text-sm text-gray-900 font-medium mb-1">
                                            {{ Str::limit($reparation->objet_reparation, 80) }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ Str::limit($reparation->objet_reparation, 120) }}
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($reparation->duree_main_oeuvre)
                                        <div class="flex items-center">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                                {{ $reparation->duree_main_oeuvre > 120 ? 'bg-red-100 text-red-800' : 
                                                   ($reparation->duree_main_oeuvre > 60 ? 'bg-yellow-100 text-yellow-800' : 
                                                   'bg-green-100 text-green-800') }}">
                                                <i class="fas fa-clock mr-1"></i>
                                                {{ $reparation->duree_main_oeuvre }} min
                                            </span>
                                            @if($reparation->duree_main_oeuvre >= 60)
                                                <span class="ml-2 text-xs text-gray-500">
                                                    ({{ floor($reparation->duree_main_oeuvre / 60) }}h{{ $reparation->duree_main_oeuvre % 60 }})
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-gray-400 italic">Non spécifiée</span>
                                    @endif
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('reparations.show', $reparation) }}" 
                                           class="text-blue-600 hover:text-blue-900 transition-colors"
                                           title="Voir détails">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('reparations.edit', $reparation) }}" 
                                           class="text-green-600 hover:text-green-900 transition-colors"
                                           title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-900 transition-colors"
                                                    title="Supprimer"
                                                    onclick="return confirm('Supprimer cette réparation ? Cette action est irréversible.')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        <a href="{{ route('reparations.create') }}?clone={{ $reparation->id }}" 
                                           class="text-purple-600 hover:text-purple-900 transition-colors"
                                           title="Dupliquer">
                                            <i class="fas fa-copy"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-12">
                <div class="inline-block p-6 bg-gray-100 rounded-full mb-4">
                    <i class="fas fa-wrench text-gray-400 text-4xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Aucune réparation enregistrée</h3>
                <p class="text-gray-600 mb-6">Commencez par enregistrer une intervention.</p>
                <a href="{{ route('reparations.create') }}" class="btn btn-accent">
                    <i class="fas fa-plus mr-2"></i>Ajouter la première réparation
                </a>
            </div>
        @endif
    </div>

    <!-- Pagination -->
    @if($reparations->hasPages())
        <div class="mt-6">
            {{ $reparations->links() }}
        </div>
    @endif

    <!-- Résumé et export -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <!-- Résumé statistique -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4 text-gray-800">
                <i class="fas fa-chart-pie mr-2 text-blue-500"></i>Résumé
            </h3>
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Total réparations:</span>
                    <span class="font-bold">{{ $reparations->total() }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Sur la période:</span>
                    <span>
                        @if(request('date_from') || request('date_to'))
                            {{ request('date_from') ?: 'Début' }} → {{ request('date_to') ?: 'Fin' }}
                        @else
                            Toute période
                        @endif
                    </span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Temps total estimé:</span>
                    <span class="font-bold">
                        @php
                            $totalMinutes = $reparations->sum('duree_main_oeuvre');
                            if ($totalMinutes) {
                                $hours = floor($totalMinutes / 60);
                                $minutes = $totalMinutes % 60;
                                echo $hours > 0 ? "{$hours}h " : '';
                                echo $minutes > 0 ? "{$minutes}min" : '';
                            } else {
                                echo 'N/A';
                            }
                        @endphp
                    </span>
                </div>
            </div>
        </div>

        <!-- Actions d'export -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4 text-gray-800">
                <i class="fas fa-file-export mr-2 text-green-500"></i>Export
            </h3>
            <div class="space-y-3">
                <button class="btn btn-outline w-full justify-center">
                    <i class="fas fa-file-pdf mr-2 text-red-500"></i>Exporter en PDF
                </button>
                <button class="btn btn-outline w-full justify-center">
                    <i class="fas fa-file-excel mr-2 text-green-500"></i>Exporter en Excel
                </button>
                <button class="btn btn-outline w-full justify-center">
                    <i class="fas fa-print mr-2 text-blue-500"></i>Imprimer la liste
                </button>
            </div>
        </div>

        <!-- Actions rapides -->
        <div class="bg-white p-6 rounded-lg shadow">
            <h3 class="text-lg font-bold mb-4 text-gray-800">
                <i class="fas fa-bolt mr-2 text-yellow-500"></i>Actions rapides
            </h3>
            <div class="space-y-3">
                <a href="{{ route('reparations.create') }}" class="btn btn-accent w-full justify-center">
                    <i class="fas fa-plus-circle mr-2"></i>Nouvelle réparation
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-outline w-full justify-center">
                    <i class="fas fa-chart-bar mr-2"></i>Tableau de bord
                </a>
                <button onclick="window.print()" class="btn btn-outline w-full justify-center">
                    <i class="fas fa-print mr-2"></i>Imprimer cette page
                </button>
            </div>
        </div>
    </div>

    <!-- Graphique d'activité (simplifié) -->
    @if($reparations->count() > 0)
        <div class="mt-8 bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4 text-gray-800">
                <i class="fas fa-chart-line mr-2 text-purple-500"></i>Activité des 6 derniers mois
            </h2>
            <div class="h-64">
                <div class="flex items-end h-48 space-x-2 justify-center mt-4">
                    @php
                        $months = [];
                        for ($i = 5; $i >= 0; $i--) {
                            $month = now()->subMonths($i);
                            $months[$month->format('M Y')] = \App\Models\Reparation::whereMonth('date', $month->month)
                                ->whereYear('date', $month->year)
                                ->count();
                        }
                        $maxCount = max($months) ?: 1;
                    @endphp
                    
                    @foreach($months as $monthName => $count)
                        <div class="flex flex-col items-center flex-1">
                            <div class="text-xs text-gray-500 mb-1">{{ $monthName }}</div>
                            <div class="w-full bg-gradient-to-t from-purple-500 to-purple-300 rounded-t hover:from-purple-600 hover:to-purple-400 transition-all cursor-pointer" 
                                 style="height: {{ ($count / $maxCount) * 160 }}px;"
                                 title="{{ $count }} réparation(s)">
                            </div>
                            <div class="text-xs font-medium mt-1">{{ $count }}</div>
                        </div>
                    @endforeach
                </div>
                <div class="text-center mt-4 text-sm text-gray-500">
                    Nombre de réparations par mois
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    // Script pour les filtres
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-submit quand les dates changent
        const dateInputs = document.querySelectorAll('input[type="date"]');
        dateInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value) {
                    this.closest('form').submit();
                }
            });
        });
        
        // Focus sur le champ de recherche
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.focus();
        }
        
        // Confirmation avant suppression avec plus d'infos
        document.querySelectorAll('form[method="POST"][action*="destroy"]').forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Êtes-vous sûr de vouloir supprimer cette réparation ?\n\nCette action supprimera définitivement l\'enregistrement.')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>

<style>
    @media print {
        .no-print {
            display: none !important;
        }
        
        body {
            font-size: 12px;
        }
        
        table {
            font-size: 10px;
        }
    }
    
    .hover\:bg-gray-50:hover {
        background-color: #f9fafb;
    }
    
    .transition-colors {
        transition: color 0.2s ease-in-out, background-color 0.2s ease-in-out;
    }
</style>
@endsection