@extends('layouts.app')

@section('title', 'Modifier le technicien')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="card-header">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">Modifier le technicien</h1>
                    <p class="text-gray-600 mt-1">{{ $technicien->prenom }} {{ $technicien->nom }}</p>
                </div>
                <div class="badge badge-primary">ID: {{ $technicien->id }}</div>
            </div>
        </div>
        
        <div class="card-body">
            <form action="{{ route('techniciens.update', $technicien) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-6">
                    <!-- Informations personnelles -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700">Informations personnelles</h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Prénom -->
                            <div class="form-group">
                                <label for="prenom" class="block text-sm font-medium text-gray-700 mb-1">
                                    Prénom <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="prenom" 
                                       id="prenom"
                                       value="{{ old('prenom', $technicien->prenom) }}"
                                       class="form-input"
                                       required>
                            </div>

                            <!-- Nom -->
                            <div class="form-group">
                                <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nom <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="nom" 
                                       id="nom"
                                       value="{{ old('nom', $technicien->nom) }}"
                                       class="form-input"
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Spécialité -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700">Compétences</h3>
                        
                        <div class="form-group">
                            <label for="specialite" class="block text-sm font-medium text-gray-700 mb-1">
                                Spécialité
                            </label>
                            <select name="specialite" id="specialite" class="form-select">
                                <option value="">Sélectionner une spécialité...</option>
                                <option value="Mécanique moteur" {{ old('specialite', $technicien->specialite) == 'Mécanique moteur' ? 'selected' : '' }}>Mécanique moteur</option>
                                <option value="Carrosserie" {{ old('specialite', $technicien->specialite) == 'Carrosserie' ? 'selected' : '' }}>Carrosserie</option>
                                <option value="Électricité automobile" {{ old('specialite', $technicien->specialite) == 'Électricité automobile' ? 'selected' : '' }}>Électricité automobile</option>
                                <option value="Climatisation" {{ old('specialite', $technicien->specialite) == 'Climatisation' ? 'selected' : '' }}>Climatisation</option>
                                <option value="Freinage" {{ old('specialite', $technicien->specialite) == 'Freinage' ? 'selected' : '' }}>Freinage</option>
                                <option value="Diagnostic électronique" {{ old('specialite', $technicien->specialite) == 'Diagnostic électronique' ? 'selected' : '' }}>Diagnostic électronique</option>
                                <option value="Pneumatiques" {{ old('specialite', $technicien->specialite) == 'Pneumatiques' ? 'selected' : '' }}>Pneumatiques</option>
                                <option value="Autre" {{ old('specialite', $technicien->specialite) == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                        </div>
                    </div>

                    <!-- Statistiques -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold mb-3 text-gray-700">Statistiques</h3>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-2xl font-bold text-green-600">
                                    {{ $technicien->reparations->count() }}
                                </div>
                                <div class="text-sm text-gray-600">Réparations effectuées</div>
                            </div>
                            <div>
                                <div class="text-2xl font-bold text-blue-600">
                                    @php
                                        $lastRep = $technicien->reparations->sortByDesc('date')->first();
                                        echo $lastRep ? $lastRep->date->format('d/m/Y') : 'Jamais';
                                    @endphp
                                </div>
                                <div class="text-sm text-gray-600">Dernière intervention</div>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                        <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-outline">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </a>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('techniciens.show', $technicien) }}" class="btn btn-outline">
                                <i class="fas fa-eye mr-2"></i>Voir la fiche
                            </a>
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-save mr-2"></i>Enregistrer
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection