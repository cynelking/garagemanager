@extends('layouts.app')

@section('title', 'Nouveau technicien')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h1 class="text-2xl font-bold">Ajouter un nouveau technicien</h1>
        </div>
        
        <div class="card-body">
            <form action="{{ route('techniciens.store') }}" method="POST">
                @csrf
                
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
                                       value="{{ old('prenom') }}"
                                       class="form-input"
                                       placeholder="Jean"
                                       required>
                                @error('prenom')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Nom -->
                            <div class="form-group">
                                <label for="nom" class="block text-sm font-medium text-gray-700 mb-1">
                                    Nom <span class="text-red-500">*</span>
                                </label>
                                <input type="text" 
                                       name="nom" 
                                       id="nom"
                                       value="{{ old('nom') }}"
                                       class="form-input"
                                       placeholder="Dupont"
                                       required>
                                @error('nom')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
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
                                <option value="Mécanique moteur" {{ old('specialite') == 'Mécanique moteur' ? 'selected' : '' }}>Mécanique moteur</option>
                                <option value="Carrosserie" {{ old('specialite') == 'Carrosserie' ? 'selected' : '' }}>Carrosserie</option>
                                <option value="Électricité automobile" {{ old('specialite') == 'Électricité automobile' ? 'selected' : '' }}>Électricité automobile</option>
                                <option value="Climatisation" {{ old('specialite') == 'Climatisation' ? 'selected' : '' }}>Climatisation</option>
                                <option value="Freinage" {{ old('specialite') == 'Freinage' ? 'selected' : '' }}>Freinage</option>
                                <option value="Diagnostic électronique" {{ old('specialite') == 'Diagnostic électronique' ? 'selected' : '' }}>Diagnostic électronique</option>
                                <option value="Pneumatiques" {{ old('specialite') == 'Pneumatiques' ? 'selected' : '' }}>Pneumatiques</option>
                                <option value="Autre" {{ old('specialite') == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            <p class="text-sm text-gray-500 mt-1">Laisser vide si généraliste</p>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                        <a href="{{ route('techniciens.index') }}" class="btn btn-outline">
                            <i class="fas fa-arrow-left mr-2"></i>Retour
                        </a>
                        
                        <div class="flex space-x-3">
                            <button type="reset" class="btn btn-outline">
                                <i class="fas fa-undo mr-2"></i>Réinitialiser
                            </button>
                            <button type="submit" class="btn btn-secondary">
                                <i class="fas fa-user-plus mr-2"></i>Ajouter le technicien
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Aide -->
    <div class="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-start">
            <i class="fas fa-info-circle text-blue-500 text-xl mt-1 mr-3"></i>
            <div>
                <h4 class="font-bold text-blue-800">À propos des techniciens</h4>
                <ul class="mt-2 text-blue-700 text-sm space-y-1">
                    <li><i class="fas fa-check-circle mr-1"></i> Les techniciens peuvent être assignés à des réparations</li>
                    <li><i class="fas fa-check-circle mr-1"></i> Si un technicien est supprimé, ses réparations gardent son historique</li>
                    <li><i class="fas fa-check-circle mr-1"></i> La spécialité aide à filtrer les techniciens par compétence</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection