@extends('layouts.app')

@section('title', 'Modifier la réparation')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="card">
        <div class="card-header">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-bold">Modifier la réparation</h1>
                    <p class="text-gray-600 mt-1">ID: {{ $reparation->id }} - {{ $reparation->date->format('d/m/Y') }}</p>
                </div>
                <div class="badge badge-accent">
                    <i class="fas fa-wrench mr-1"></i>Réparation
                </div>
            </div>
        </div>
        
        <div class="card-body">
            <form action="{{ route('reparations.update', $reparation) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="space-y-8">
                    <!-- Véhicule -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">
                            <i class="fas fa-car mr-2 text-blue-500"></i>Véhicule
                        </h3>
                        
                        <div class="form-group">
                            <label for="vehicule_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span> Véhicule
                            </label>
                            <select name="vehicule_id" id="vehicule_id" class="form-select" required>
                                <option value="">Choisir un véhicule...</option>
                                @foreach($vehicules as $vehicule)
                                    <option value="{{ $vehicule->id }}" 
                                        {{ old('vehicule_id', $reparation->vehicule_id) == $vehicule->id ? 'selected' : '' }}>
                                        {{ $vehicule->marque }} {{ $vehicule->modele }} - {{ $vehicule->immatriculation }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Technicien -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">
                            <i class="fas fa-user-cog mr-2 text-green-500"></i>Technicien
                        </h3>
                        
                        <div class="form-group">
                            <label for="technicien_id" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span> Technicien assigné
                            </label>
                            <select name="technicien_id" id="technicien_id" class="form-select" required>
                                <option value="">Choisir un technicien...</option>
                                @foreach($techniciens as $technicien)
                                    <option value="{{ $technicien->id }}"
                                        {{ old('technicien_id', $reparation->technicien_id) == $technicien->id ? 'selected' : '' }}>
                                        {{ $technicien->prenom }} {{ $technicien->nom }}
                                        @if($technicien->specialite)
                                            ({{ $technicien->specialite }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Détails -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4 text-gray-700 border-b pb-2">
                            <i class="fas fa-clipboard-list mr-2 text-red-500"></i>Détails
                        </h3>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="form-group">
                                <label for="date" class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-500">*</span> Date
                                </label>
                                <input type="date" 
                                       name="date" 
                                       id="date"
                                       value="{{ old('date', $reparation->date->format('Y-m-d')) }}"
                                       class="form-input"
                                       required>
                            </div>

                            <div class="form-group">
                                <label for="duree_main_oeuvre" class="block text-sm font-medium text-gray-700 mb-2">
                                    Durée (minutes)
                                </label>
                                <input type="number" 
                                       name="duree_main_oeuvre" 
                                       id="duree_main_oeuvre"
                                       value="{{ old('duree_main_oeuvre', $reparation->duree_main_oeuvre) }}"
                                       class="form-input"
                                       min="1"
                                       max="480">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="objet_reparation" class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span> Description
                            </label>
                            <textarea name="objet_reparation" 
                                      id="objet_reparation" 
                                      rows="6"
                                      class="form-input"
                                      required>{{ old('objet_reparation', $reparation->objet_reparation) }}</textarea>
                            <div class="flex justify-between items-center mt-1">
                                <p class="text-sm text-gray-500">
                                    {{ strlen($reparation->objet_reparation) }} caractères
                                </p>
                                <span id="charCount" class="text-sm text-gray-500">
                                    {{ strlen($reparation->objet_reparation) }}/2000
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Métadonnées -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-semibold mb-3 text-gray-700">Informations</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500">Créée le:</span>
                                <p class="font-medium">{{ $reparation->created_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Modifiée le:</span>
                                <p class="font-medium">{{ $reparation->updated_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">ID:</span>
                                <p class="font-medium">{{ $reparation->id }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500">Statut:</span>
                                <p class="font-medium">
                                    <span class="status-indicator status-active"></span>
                                    Enregistrée
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Boutons -->
                    <div class="flex flex-col-reverse md:flex-row justify-between items-center pt-6 border-t border-gray-200">
                        <div class="mt-4 md:mt-0">
                            <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-outline">
                                <i class="fas fa-times mr-2"></i>Annuler
                            </a>
                        </div>
                        
                        <div class="flex space-x-3">
                            <a href="{{ route('reparations.show', $reparation) }}" class="btn btn-outline">
                                <i class="fas fa-eye mr-2"></i>Voir la fiche
                            </a>
                            <button type="submit" class="btn btn-accent">
                                <i class="fas fa-save mr-2"></i>Enregistrer les modifications
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Compteur de caractères
        const textarea = document.getElementById('objet_reparation');
        const charCount = document.getElementById('charCount');
        
        textarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length}/2000`;
            
            if (length > 2000) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-gray-500');
            } else {
                charCount.classList.remove('text-red-500');
                charCount.classList.add('text-gray-500');
            }
        });
    });
</script>
@endsection