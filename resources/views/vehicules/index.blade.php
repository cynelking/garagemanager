@extends('layouts.app')

@section('title', 'Véhicules')
@section('subtitle', 'Gestion du parc automobile')

@section('breadcrumb')
    <li><i class="fas fa-car mr-1"></i>Véhicules</li>
@endsection

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Liste des Véhicules</h1>
    <a href="{{ route('vehicules.create') }}" class="btn btn-primary">
        <i class="fas fa-plus mr-2"></i>Ajouter un véhicule
    </a>
</div>

<!-- Filtres -->
<div class="mb-6 bg-white p-4 rounded-lg shadow">
    <form method="GET" action="{{ route('vehicules.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input type="text" name="search" 
                   value="{{ request('search') }}"
                   placeholder="Rechercher par immatriculation, marque, modèle..."
                   class="form-input">
        </div>
        <div>
            <select name="energie" class="form-select">
                <option value="">Toutes les énergies</option>
                <option value="essence" {{ request('energie') == 'essence' ? 'selected' : '' }}>Essence</option>
                <option value="diesel" {{ request('energie') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                <option value="hybride" {{ request('energie') == 'hybride' ? 'selected' : '' }}>Hybride</option>
                <option value="électrique" {{ request('energie') == 'électrique' ? 'selected' : '' }}>Électrique</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-search mr-2"></i>Rechercher
            </button>
            <a href="{{ route('vehicules.index') }}" class="btn btn-outline">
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

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Immatriculation</th>
                    <th>Marque/Modèle</th>
                    <th>Année</th>
                    <th>Kilométrage</th>
                    <th>Énergie</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vehicules as $vehicule)
                    <tr>
                        <td class="font-mono font-bold">{{ $vehicule->immatriculation }}</td>
                        <td>
                            <div class="font-medium">{{ $vehicule->marque }} {{ $vehicule->modele }}</div>
                            @if($vehicule->couleur)
                                <div class="text-sm text-gray-600">{{ $vehicule->couleur }}</div>
                            @endif
                        </td>
                        <td>{{ $vehicule->annee ?? '-' }}</td>
                        <td>
                            @if($vehicule->kilometrage)
                                {{ number_format($vehicule->kilometrage, 0, ',', ' ') }} km
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($vehicule->energie)
                                <span class="badge 
                                    {{ $vehicule->energie == 'essence' ? 'badge-accent' : '' }}
                                    {{ $vehicule->energie == 'diesel' ? 'badge-gray' : '' }}
                                    {{ $vehicule->energie == 'électrique' ? 'badge-primary' : '' }}
                                    {{ $vehicule->energie == 'hybride' ? 'badge-secondary' : '' }}">
                                    {{ ucfirst($vehicule->energie) }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex space-x-2">
                                <a href="{{ route('vehicules.show', $vehicule) }}" 
                                   class="text-blue-600 hover:text-blue-800" title="Voir">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('vehicules.edit', $vehicule) }}" 
                                   class="text-green-600 hover:text-green-800" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('vehicules.destroy', $vehicule) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800"
                                            title="Supprimer"
                                            onclick="return confirm('Supprimer ce véhicule ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-500">
                            <i class="fas fa-car text-3xl mb-2"></i>
                            <p class="text-lg">Aucun véhicule enregistré</p>
                            <p class="text-sm mt-1">Commencez par ajouter un véhicule</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-4">
    {{ $vehicules->links() }}
</div>

<!-- Statistiques -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-blue-600">{{ $vehicules->total() }}</div>
        <div class="text-sm text-gray-600">Véhicules au total</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-green-600">
            {{ $vehicules->where('energie', 'essence')->count() }}
        </div>
        <div class="text-sm text-gray-600">Véhicules essence</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-gray-600">
            {{ $vehicules->where('energie', 'diesel')->count() }}
        </div>
        <div class="text-sm text-gray-600">Véhicules diesel</div>
    </div>
    <div class="bg-white p-4 rounded-lg shadow text-center">
        <div class="text-2xl font-bold text-yellow-600">
            {{ $vehicules->whereIn('energie', ['électrique', 'hybride'])->count() }}
        </div>
        <div class="text-sm text-gray-600">Véhicules écologiques</div>
    </div>
</div>
@endsection