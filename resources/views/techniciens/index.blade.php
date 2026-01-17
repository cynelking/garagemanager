@extends('layouts.app')

@section('title', 'Techniciens')
@section('subtitle', 'Gestion de l\'équipe technique')

@section('breadcrumb')
    <li><i class="fas fa-tools mr-1"></i>Techniciens</li>
@endsection

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold">Gestion des Techniciens</h1>
        <p class="text-gray-600 mt-1">Équipe technique du garage</p>
    </div>
    <a href="{{ route('techniciens.create') }}" class="btn btn-secondary">
        <i class="fas fa-user-plus mr-2"></i>Nouveau technicien
    </a>
</div>

<!-- Statistiques rapides -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-green-600">{{ $techniciens->total() }}</div>
        <div class="text-sm text-gray-600">Techniciens actifs</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-blue-600">
            @php
                $totalRep = \App\Models\Reparation::count();
                echo $totalRep;
            @endphp
        </div>
        <div class="text-sm text-gray-600">Interventions totales</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-purple-600">
            @php
                $avgRep = $techniciens->total() > 0 ? round($totalRep / $techniciens->total()) : 0;
                echo $avgRep;
            @endphp
        </div>
        <div class="text-sm text-gray-600">Moyenne par technicien</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-yellow-600">
            @php
                $specialites = $techniciens->where('specialite', '!=', null)->count();
                echo $specialites;
            @endphp
        </div>
        <div class="text-sm text-gray-600">Spécialités déclarées</div>
    </div>
</div>

<!-- Filtres -->
<div class="mb-6 bg-white p-4 rounded-lg shadow">
    <form method="GET" action="{{ route('techniciens.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <div class="relative">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Rechercher par nom, prénom ou spécialité..."
                       class="form-input pl-10">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-secondary">
                <i class="fas fa-filter mr-2"></i>Filtrer
            </button>
            <a href="{{ route('techniciens.index') }}" class="btn btn-outline">
                Réinitialiser
            </a>
        </div>
    </form>
</div>

@if(session('success'))
    <div class="alert alert-success mb-6">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-3 text-green-500"></i>
            <div>{{ session('success') }}</div>
        </div>
    </div>
@endif

<!-- Liste des techniciens -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($techniciens->count() > 0)
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Nom complet</th>
                        <th>Spécialité</th>
                        <th>Interventions</th>
                        <th>Dernière activité</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($techniciens as $technicien)
                        @php
                            $lastReparation = $technicien->reparations->sortByDesc('date')->first();
                            $reparationsCount = $technicien->reparations_count ?? $technicien->reparations->count();
                        @endphp
                        <tr>
                            <td>
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-user-cog text-green-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-bold">{{ $technicien->prenom }} {{ $technicien->nom }}</div>
                                        <div class="text-xs text-gray-500">ID: {{ $technicien->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($technicien->specialite)
                                    <span class="badge badge-secondary">
                                        {{ $technicien->specialite }}
                                    </span>
                                @else
                                    <span class="text-gray-400">Généraliste</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex items-center">
                                    <span class="font-bold text-lg mr-2">{{ $reparationsCount }}</span>
                                    <div class="text-xs text-gray-600">
                                        intervention{{ $reparationsCount > 1 ? 's' : '' }}
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($lastReparation)
                                    <div class="text-sm">{{ $lastReparation->date->format('d/m/Y') }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $lastReparation->date->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="text-gray-400">Aucune</span>
                                @endif
                            </td>
                            <td>
                                <span class="status-indicator status-active"></span>
                                <span class="text-sm">Actif</span>
                            </td>
                            <td>
                                <div class="flex space-x-2">
                                    <a href="{{ route('techniciens.show', $technicien) }}" 
                                       class="text-blue-600 hover:text-blue-800" title="Voir profil">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('techniciens.edit', $technicien) }}" 
                                       class="text-green-600 hover:text-green-800" title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('techniciens.destroy', $technicien) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800"
                                                title="Supprimer"
                                                onclick="return confirm('Supprimer ce technicien ? Ses réparations seront conservées mais sans technicien assigné.')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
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
                <i class="fas fa-users text-gray-400 text-4xl"></i>
            </div>
            <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun technicien enregistré</h3>
            <p class="text-gray-600 mb-6">Commencez par ajouter des membres à votre équipe technique.</p>
            <a href="{{ route('techniciens.create') }}" class="btn btn-secondary">
                <i class="fas fa-user-plus mr-2"></i>Ajouter le premier technicien
            </a>
        </div>
    @endif
</div>

<!-- Pagination -->
@if($techniciens->hasPages())
    <div class="mt-6">
        {{ $techniciens->links() }}
    </div>
@endif

<!-- Équipe en vedette -->
@if($techniciens->count() > 0)
    <div class="mt-8">
        <h2 class="text-xl font-bold mb-4 text-gray-800">
            <i class="fas fa-star mr-2 text-yellow-500"></i>Technicien du mois
        </h2>
        @php
            $topTech = $techniciens->sortByDesc('reparations_count')->first();
        @endphp
        @if($topTech && ($topTech->reparations_count ?? $topTech->reparations->count()) > 0)
            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-lg p-6">
                <div class="flex flex-col md:flex-row items-center">
                    <div class="mb-4 md:mb-0 md:mr-6">
                        <div class="w-20 h-20 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-trophy text-yellow-600 text-3xl"></i>
                        </div>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <h3 class="text-2xl font-bold text-gray-800">
                            {{ $topTech->prenom }} {{ $topTech->nom }}
                        </h3>
                        <p class="text-gray-600 mb-2">
                            {{ $topTech->specialite ?? 'Expert polyvalent' }}
                        </p>
                        <div class="flex flex-wrap justify-center md:justify-start gap-4">
                            <div class="bg-white px-4 py-2 rounded-lg shadow">
                                <div class="text-lg font-bold text-yellow-600">
                                    {{ $topTech->reparations_count ?? $topTech->reparations->count() }}
                                </div>
                                <div class="text-sm text-gray-600">Interventions</div>
                            </div>
                            <div class="bg-white px-4 py-2 rounded-lg shadow">
                                <div class="text-lg font-bold text-blue-600">
                                    @php
                                        $lastActivity = $topTech->reparations->sortByDesc('date')->first();
                                        echo $lastActivity ? $lastActivity->date->format('d/m') : 'N/A';
                                    @endphp
                                </div>
                                <div class="text-sm text-gray-600">Dernière activité</div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('techniciens.show', $topTech) }}" 
                               class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                Voir le profil complet
                                <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-chart-line text-3xl mb-2"></i>
                <p>Pas encore assez de données pour déterminer le technicien du mois</p>
            </div>
        @endif
    </div>
@endif

<!-- Conseils de gestion -->
<div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
    <div class="flex items-start">
        <div class="flex-shrink-0">
            <i class="fas fa-lightbulb text-blue-500 text-2xl"></i>
        </div>
        <div class="ml-4">
            <h3 class="text-lg font-bold text-blue-800">Conseils de gestion d'équipe</h3>
            <div class="mt-2 grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <p class="text-blue-700 text-sm">Assignez les réparations selon les spécialités des techniciens</p>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <p class="text-blue-700 text-sm">Suivez la charge de travail pour équilibrer les interventions</p>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <p class="text-blue-700 text-sm">Mettez à jour régulièrement les spécialités des techniciens</p>
                </div>
                <div class="flex items-start">
                    <i class="fas fa-check text-green-500 mt-1 mr-2"></i>
                    <p class="text-blue-700 text-sm">Archivez les techniciens partis plutôt que de les supprimer</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection