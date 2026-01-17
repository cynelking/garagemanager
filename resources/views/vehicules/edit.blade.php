@extends('layouts.app')

@section('title', 'Modifier le véhicule')
@section('subtitle', 'Mettre à jour les informations du véhicule')

@section('breadcrumb')
    <li><a href="{{ route('vehicules.index') }}" class="hover:text-blue-600">Véhicules</a></li>
    <li><i class="fas fa-chevron-right text-xs mx-2"></i></li>
    <li><a href="{{ route('vehicules.show', $vehicule) }}" class="hover:text-blue-600">{{ $vehicule->immatriculation }}</a></li>
    <li><i class="fas fa-chevron-right text-xs mx-2"></i></li>
    <li>Modifier</li>
@endsection

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card">
        <div class="card-header">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">
                        <i class="fas fa-edit mr-2"></i>Modifier le véhicule
                    </h2>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ $vehicule->marque }} {{ $vehicule->modele }} - {{ $vehicule->immatriculation }}
                    </p>
                </div>
                <div class="badge badge-primary">
                    <i class="fas fa-car mr-1"></i> ID: {{ $vehicule->id }}
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <form action="{{ route('vehicules.update', $vehicule) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')
                
                <!-- Informations de base -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 pb-2 border-b">
                        <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informations de base
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="form-group">
                            <label for="immatriculation" class="form-label">
                                <span class="text-red-500">*</span> Immatriculation
                            </label>
                            <input type="text" 
                                   name="immatriculation" 
                                   id="immatriculation"
                                   value="{{ old('immatriculation', $vehicule->immatriculation) }}"
                                   class="form-input uppercase"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="marque" class="form-label">
                                <span class="text-red-500">*</span> Marque
                            </label>
                            <input type="text" 
                                   name="marque" 
                                   id="marque"
                                   value="{{ old('marque', $vehicule->marque) }}"
                                   class="form-input"
                                   required>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="form-group">
                            <label for="modele" class="form-label">
                                <span class="text-red-500">*</span> Modèle
                            </label>
                            <input type="text" 
                                   name="modele" 
                                   id="modele"
                                   value="{{ old('modele', $vehicule->modele) }}"
                                   class="form-input"
                                   required>
                        </div>

                        <div class="form-group">
                            <label for="couleur" class="form-label">Couleur</label>
                            <div class="flex items-center">
                                @php
                                    // Convertir le nom de couleur en hex si possible
                                    $colorMap = [
                                        'Rouge' => '#EF4444', 'Bleu' => '#3B82F6', 'Vert' => '#10B981',
                                        'Jaune' => '#F59E0B', 'Noir' => '#000000', 'Blanc' => '#FFFFFF',
                                        'Gris' => '#6B7280', 'Argent' => '#D1D5DB', 'Orange' => '#F97316'
                                    ];
                                    $colorValue = $colorMap[$vehicule->couleur] ?? '#3B82F6';
                                @endphp
                                <input type="color" 
                                       name="couleur_picker" 
                                       id="couleur_picker"
                                       class="w-10 h-10 mr-3 cursor-pointer"
                                       value="{{ $colorValue }}">
                                <input type="text" 
                                       name="couleur" 
                                       id="couleur"
                                       value="{{ old('couleur', $vehicule->couleur) }}"
                                       class="form-input flex-1">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Caractéristiques techniques -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-4 pb-2 border-b">
                        <i class="fas fa-cogs mr-2 text-green-500"></i>Caractéristiques techniques
                    </h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="form-group">
                            <label for="annee" class="form-label">Année</label>
                            <select name="annee" id="annee" class="form-select">
                                <option value="">Sélectionner...</option>
                                @for($i = date('Y'); $i >= 1990; $i--)
                                    <option value="{{ $i }}" {{ old('annee', $vehicule->annee) == $i ? 'selected' : '' }}>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="kilometrage" class="form-label">Kilométrage (km)</label>
                            <div class="relative">
                                <input type="number" 
                                       name="kilometrage" 
                                       id="kilometrage"
                                       value="{{ old('kilometrage', $vehicule->kilometrage) }}"
                                       class="form-input pl-10"
                                       min="0">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-tachometer-alt text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="carrosserie" class="form-label">Carrosserie</label>
                            <select name="carrosserie" id="carrosserie" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="Berline" {{ old('carrosserie', $vehicule->carrosserie) == 'Berline' ? 'selected' : '' }}>Berline</option>
                                <option value="SUV" {{ old('carrosserie', $vehicule->carrosserie) == 'SUV' ? 'selected' : '' }}>SUV</option>
                                <option value="Citadine" {{ old('carrosserie', $vehicule->carrosserie) == 'Citadine' ? 'selected' : '' }}>Citadine</option>
                                <option value="Break" {{ old('carrosserie', $vehicule->carrosserie) == 'Break' ? 'selected' : '' }}>Break</option>
                                <option value="Coupé" {{ old('carrosserie', $vehicule->carrosserie) == 'Coupé' ? 'selected' : '' }}>Coupé</option>
                                <option value="Cabriolet" {{ old('carrosserie', $vehicule->carrosserie) == 'Cabriolet' ? 'selected' : '' }}>Cabriolet</option>
                                <option value="Utilitaire" {{ old('carrosserie', $vehicule->carrosserie) == 'Utilitaire' ? 'selected' : '' }}>Utilitaire</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-4">
                        <div class="form-group">
                            <label for="energie" class="form-label">Énergie</label>
                            <select name="energie" id="energie" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="essence" {{ old('energie', $vehicule->energie) == 'essence' ? 'selected' : '' }}>Essence</option>
                                <option value="diesel" {{ old('energie', $vehicule->energie) == 'diesel' ? 'selected' : '' }}>Diesel</option>
                                <option value="hybride" {{ old('energie', $vehicule->energie) == 'hybride' ? 'selected' : '' }}>Hybride</option>
                                <option value="électrique" {{ old('energie', $vehicule->energie) == 'électrique' ? 'selected' : '' }}>Électrique</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="boite" class="form-label">Boîte de vitesse</label>
                            <select name="boite" id="boite" class="form-select">
                                <option value="">Sélectionner...</option>
                                <option value="manuelle" {{ old('boite', $vehicule->boite) == 'manuelle' ? 'selected' : '' }}>Manuelle</option>
                                <option value="automatique" {{ old('boite', $vehicule->boite) == 'automatique' ? 'selected' : '' }}>Automatique</option>
                                <option value="séquentielle" {{ old('boite', $vehicule->boite) == 'séquentielle' ? 'selected' : '' }}>Séquentielle</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Métadonnées -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h4 class="font-bold text-gray-700 mb-2">
                        <i class="fas fa-database mr-2"></i>Métadonnées
                    </h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Créé le:</span>
                            <p class="font-medium">{{ $vehicule->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Modifié le:</span>
                            <p class="font-medium">{{ $vehicule->updated_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Réparations:</span>
                            <p class="font-medium">{{ $vehicule->reparations_count ?? $vehicule->reparations->count() }}</p>
                        </div>
                        <div>
                            <span class="text-gray-500">Statut:</span>
                            <p class="font-medium">
                                <span class="status-indicator status-active"></span>
                                Actif
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Boutons d'action -->
                <div class="flex flex-col-reverse md:flex-row justify-between items-center pt-6 border-t border-gray-200">
                    <div class="mt-4 md:mt-0">
                        <a href="{{ route('vehicules.show', $vehicule) }}" class="btn btn-outline">
                            <i class="fas fa-times mr-2"></i>Annuler
                        </a>
                    </div>
                    
                    <div class="flex space-x-3">
                        <a href="{{ route('vehicules.show', $vehicule) }}" 
                           class="btn btn-outline">
                            <i class="fas fa-eye mr-2"></i>Voir la fiche
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const couleurInput = document.getElementById('couleur');
        const couleurPicker = document.getElementById('couleur_picker');
        
        // Synchroniser les champs de couleur
        couleurInput.addEventListener('input', function() {
            if (this.value.match(/^#[0-9A-F]{6}$/i)) {
                couleurPicker.value = this.value;
            }
        });
        
        couleurPicker.addEventListener('input', function() {
            couleurInput.value = this.value;
        });
        
        document.getElementById('immatriculation').focus();
    });
</script>
@endsection