@extends('layouts.app')

@section('title', 'Nouvelle réparation')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card">
        <div class="card-header">
            <h1 class="text-2xl font-bold">Nouvelle intervention</h1>
            <p class="text-gray-600 mt-1">Enregistrer une nouvelle réparation</p>
        </div>
        
        <div class="card-body">
            <form action="{{ route('reparations.store') }}" method="POST">
                @csrf
                
                <div class="space-y-8">
                    <!-- Sélection du véhicule -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">
                            <i class="fas fa-car mr-2 text-blue-500"></i>Véhicule
                        </h3>
                        
                        <div class="form-group">
                            <label for="vehicule_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span> Sélectionner un véhicule
                            </label>
                            <select name="vehicule_id" id="vehicule_id" class="form-select" required>
                                <option value="">Choisir un véhicule...</option>
                                @foreach($vehicules as $vehicule)
                                    <option value="{{ $vehicule->id }}" 
                                        {{ old('vehicule_id', request('vehicule_id')) == $vehicule->id ? 'selected' : '' }}>
                                        {{ $vehicule->marque }} {{ $vehicule->modele }} - {{ $vehicule->immatriculation }}
                                        @if($vehicule->annee)
                                            ({{ $vehicule->annee }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('vehicule_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Sélection du technicien -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">
                            <i class="fas fa-user-cog mr-2 text-green-500"></i>Technicien
                        </h3>
                        
                        <div class="form-group">
                            <label for="technicien_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span> Assigner un technicien
                            </label>
                            <select name="technicien_id" id="technicien_id" class="form-select" required>
                                <option value="">Choisir un technicien...</option>
                                @foreach($techniciens as $technicien)
                                    <option value="{{ $technicien->id }}"
                                        {{ old('technicien_id', request('technicien_id')) == $technicien->id ? 'selected' : '' }}>
                                        {{ $technicien->prenom }} {{ $technicien->nom }}
                                        @if($technicien->specialite)
                                            ({{ $technicien->specialite }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('technicien_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Détails de l'intervention -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">
                            <i class="fas fa-clipboard-list mr-2 text-red-500"></i>Détails de l'intervention
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Date -->
                            <div class="form-group">
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-500">*</span> Date de l'intervention
                                </label>
                                <input type="date" 
                                       name="date" 
                                       id="date"
                                       value="{{ old('date', date('Y-m-d')) }}"
                                       class="form-input"
                                       required>
                                @error('date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Durée -->
                            <div class="form-group">
                                <label for="duree_main_oeuvre" class="block text-sm font-medium text-gray-700 mb-2">
                                    Durée (minutes)
                                </label>
                                <div class="relative">
                                    <input type="number" 
                                           name="duree_main_oeuvre" 
                                           id="duree_main_oeuvre"
                                           value="{{ old('duree_main_oeuvre') }}"
                                           class="form-input pl-10"
                                           min="1"
                                           max="480"
                                           placeholder="Ex: 120 (2 heures)">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <i class="fas fa-clock text-gray-400"></i>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500 mt-1">Laisser vide si inconnue</p>
                                @error('duree_main_oeuvre')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="form-group">
                            <label for="objet_reparation" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span> Description détaillée
                            </label>
                            <textarea name="objet_reparation" 
                                      id="objet_reparation" 
                                      rows="6"
                                      class="form-input"
                                      placeholder="Décrire précisément les travaux effectués, les pièces changées, les observations..."
                                      required>{{ old('objet_reparation') }}</textarea>
                            <div class="flex justify-between items-center mt-1">
                                <p class="text-sm text-gray-500">
                                    Minimum 10 caractères, maximum 2000
                                </p>
                                <span id="charCount" class="text-sm text-gray-500">0/2000</span>
                            </div>
                            @error('objet_reparation')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex flex-col-reverse md:flex-row justify-between items-center pt-6 border-t border-gray-200">
                        <div class="mt-4 md:mt-0">
                            <a href="{{ route('reparations.index') }}" class="btn btn-outline">
                                <i class="fas fa-arrow-left mr-2"></i>Retour à la liste
                            </a>
                        </div>
                        
                        <div class="flex space-x-3">
                            <button type="reset" class="btn btn-outline">
                                <i class="fas fa-undo mr-2"></i>Réinitialiser
                            </button>
                            <button type="submit" class="btn btn-accent">
                                <i class="fas fa-save mr-2"></i>Enregistrer la réparation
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
                <h4 class="font-bold text-blue-800">Conseils pour une bonne description</h4>
                <ul class="mt-2 text-blue-700 text-sm space-y-1">
                    <li><i class="fas fa-check-circle mr-1"></i> Soyez précis et détaillé</li>
                    <li><i class="fas fa-check-circle mr-1"></i> Mentionnez les pièces changées</li>
                    <li><i class="fas fa-check-circle mr-1"></i> Notez les observations importantes</li>
                    <li><i class="fas fa-check-circle mr-1"></i> Indiquez les travaux à venir si nécessaire</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Compteur de caractères
        const textarea = document.getElementById('objet_reparation');
        const charCount = document.getElementById('charCount');
        
        function updateCharCount() {
            const length = textarea.value.length;
            charCount.textContent = `${length}/2000`;
            
            if (length > 2000) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-gray-500');
            } else {
                charCount.classList.remove('text-red-500');
                charCount.classList.add('text-gray-500');
            }
        }
        
        textarea.addEventListener('input', updateCharCount);
        updateCharCount(); // Initial count
        
        // Date par défaut à aujourd'hui
        if (!document.getElementById('date').value) {
            document.getElementById('date').value = new Date().toISOString().split('T')[0];
        }
        
        // Focus sur le premier champ
        document.getElementById('vehicule_id').focus();
    });
</script>
@endsection