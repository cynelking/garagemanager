@extends('layouts.app')

@section('title', 'Nouveau véhicule')
@section('subtitle', 'Ajouter un véhicule au garage')

@section('breadcrumb')
    <li><a href="{{ route('vehicules.index') }}" class="hover:text-blue-600">Véhicules</a></li>
    <li><i class="fas fa-chevron-right text-xs mx-2"></i></li>
    <li>Nouveau</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h2 class="text-xl font-bold text-gray-800">
                <i class="fas fa-car-plus mr-2"></i>Ajouter un nouveau véhicule
            </h2>
        </div>
        
        <div class="card-body">
            <form action="{{ route('vehicules.store') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Section Informations de base -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 pb-2 border-b">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informations de base
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Immatriculation -->
                        <div class="form-group">
                            <label for="immatriculation" class="form-label">
                                <span class="text-red-500">*</span> Immatriculation
                            </label>
                            <input type="text" 
                                   name="immatriculation" 
                                   id="immatriculation"
                                   value="{{ old('immatriculation') }}"
                                   class="form-input uppercase"
                                   placeholder="AB-123-CD"
                                   required>
                            @error('immatriculation')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500 mt-1">Format recommandé : AA-123-BB</p>
                        </div>

                        <!-- Marque -->
                        <div class="form-group">
                            <label for="marque" class="form-label">
                                <span class="text-red-500">*</span> Marque
                            </label>
                            <input type="text" 
                                   name="marque" 
                                   id="marque"
                                   value="{{ old('marque') }}"
                                   class="form-input"
                                   placeholder="Renault, Peugeot, Tesla..."
                                   required>
                            @error('marque')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <!-- Modèle -->
                        <div class="form-group">
                            <label for="modele" class="form-label">
                                <span class="text-red-500">*</span> Modèle
                            </label>
                            <input type="text" 
                                   name="modele" 
                                   id="modele"
                                   value="{{ old('modele') }}"
                                   class="form-input"
                                   placeholder="Clio, 3008, Model 3..."
                                   required>
                            @error('modele')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Couleur -->
                        <div class="form-group">
                            <label for="couleur" class="form-label">Couleur</label>
                            <div class="flex items-center">
                                <input type="color" 
                                       name="couleur_picker" 
                                       id="couleur_picker"
                                       class="w-10 h-10 mr-3 cursor-pointer"
                                       value="#3B82F6"
                                       onchange="document.getElementById('couleur').value = this.value">
                                <input type="text" 
                                       name="couleur" 
                                       id="couleur"
                                       value="{{ old('couleur') }}"
                                       class="form-input flex-1"
                                       placeholder="Bleu, Rouge, Noir...">
                            </div>
                            @error('couleur')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section Caractéristiques techniques -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 pb-2 border-b">
                        <i class="fas fa-cogs mr-2 text-green-500"></i>Caractéristiques techniques
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Année -->
                        <div class="form-group">
                            <label for="annee" class="form-label">Année</label>
                            <select name="annee" id="annee" class="form-select">
                                <option value="">Sélectionner...</option>
                                @for($i = date('Y'); $i >= 1990; $i--)
                                    <option value="{{ $i }}" {{ old('annee') == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            @error('annee')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kilométrage -->
                        <div class="form-group">
                            <label for="kilometrage" class="form-label">Kilométrage (km)</label>
                            <div class="relative">
                                <input type="number" 
                                       name="kilometrage" 
                                       id="kilometrage"
                                       value="{{ old('kilometrage') }}"
                                       class="form-input pl-10"
                                       placeholder="0"
                                       min="0">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tachometer-alt text-gray-400"></i>
                                </div>
                            </div>
                            @error('kilometrage')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Carrosserie -->
                        <div class="form-group">
                            <label for="carrosserie" class="form-label">Type de carrosserie</label>
                            <select name="carrosserie" id="carrosserie" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="Berline" {{ old('carrosserie') == 'Berline' ? 'selected' : '' }}>Berline</option>
                                <option value="SUV" {{ old('carrosserie') == 'SUV' ? 'selected' : '' }}>SUV</option>
                                <option value="Citadine" {{ old('carrosserie') == 'Citadine' ? 'selected' : '' }}>Citadine</option>
                                <option value="Break" {{ old('carrosserie') == 'Break' ? 'selected' : '' }}>Break</option>
                                <option value="Coupé" {{ old('carrosserie') == 'Coupé' ? 'selected' : '' }}>Coupé</option>
                                <option value="Cabriolet" {{ old('carrosserie') == 'Cabriolet' ? 'selected' : '' }}>Cabriolet</option>
                                <option value="Utilitaire" {{ old('carrosserie') == 'Utilitaire' ? 'selected' : '' }}>Utilitaire</option>
                            </select>
                            @error('carrosserie')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <!-- Énergie -->
                        <div class="form-group">
                            <label for="energie" class="form-label">Type d'énergie</label>
                            <select name="energie" id="energie" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="essence" {{ old('energie') == 'essence' ? 'selected' : '' }}>Essence</option>
                                <option value="diesel" {{ old('energie') == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="hybride" {{ old('energie') == 'hybride' ? 'selected' : '' }}>Hybride</option>
                                <option value="électrique" {{ old('energie') == 'électrique' ? 'selected' : '' }}>Électrique</option>
                            </select>
                            @error('energie')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Boîte de vitesse -->
                        <div class="form-group">
                            <label for="boite" class="form-label">Boîte de vitesse</label>
                            <select name="boite" id="boite" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="manuelle" {{ old('boite') == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                                <option value="automatique" {{ old('boite') == 'automatique' ? 'selected' : '' }}>Automatique</option>
                                <option value="séquentielle" {{ old('boite') == 'séquentielle' ? 'selected' : '' }}>Séquentielle</option>
                            </select>
                            @error('boite')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex flex-col-reverse md:flex-row justify-between items-center pt-6 border-t border-gray-200">
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('vehicules.index') }}" class="btn btn-outline">
                            <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
                        </a>
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="reset" class="btn btn-outline">
                            <i class="fas fa-undo mr-2"></i>Réinitialiser
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Enregistrer le véhicule
                        </button>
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
                <h4 class="font-bold text-blue-800">Informations importantes</h4>
                <ul class="mt-2 text-blue-700 text-sm space-y-1">
                    <li><i class="fas fa-check-circle mr-1"></i> Les champs marqués d'un <span class="text-red-500">*</span> sont obligatoires</li>
                    <li><i class="fas fa-check-circle mr-1"></i> L'immatriculation doit être unique pour chaque véhicule</li>
                    <li><i class="fas fa-check-circle mr-1"></i> Vous pourrez ajouter des réparations après l'enregistrement</li>
                    <li><i class="fas fa-check-circle mr-1"></i> Tous les champs peuvent être modifiés ultérieurement</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Script pour la sélection de couleur
    document.addEventListener('DOMContentLoaded', function() {
        const couleurInput = document.getElementById('couleur');
        const couleurPicker = document.getElementById('couleur_picker');
        
        // Synchroniser les deux champs de couleur
        couleurInput.addEventListener('input', function() {
            // Si la valeur est un code hexadécimal, mettre à jour le picker
            if (this.value.match(/^#[0-9A-F]{6}$/i)) {
                couleurPicker.value = this.value;
            }
        });
        
        // Mettre à jour le champ texte quand le picker change
        couleurPicker.addEventListener('input', function() {
            couleurInput.value = this.value;
        });
        
        // Focus sur le premier champ
        document.getElementById('immatriculation').focus();
    });
</script>
@endsection