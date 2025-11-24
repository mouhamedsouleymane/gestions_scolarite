@extends('layouts.app')

@section('title', 'Saisie Notes par Matière')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Saisie Notes par Matière</h2>
        <a href="{{ route('notes.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Retour
        </a>
    </div>

    <!-- Sélection Filière-Niveau-Semestre-Matière -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('notes.create') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="filiere_id" class="form-label">Filière</label>
                        <select name="filiere_id" id="filiere_id" class="form-select" required>
                            <option value="">Sélectionner une filière</option>
                            @foreach($filieres as $filiere)
                                <option value="{{ $filiere->id }}" {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>
                                    {{ $filiere->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="niveau_id" class="form-label">Niveau</label>
                        <select name="niveau_id" id="niveau_id" class="form-select" required>
                            <option value="">Sélectionner un niveau</option>
                            @foreach($niveaux as $niveau)
                                <option value="{{ $niveau->id }}" {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                    {{ $niveau->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="semestre_id" class="form-label">Semestre</label>
                        <select name="semestre_id" id="semestre_id" class="form-select" required>
                            <option value="">Sélectionner un semestre</option>
                            @foreach($semestres as $semestre)
                                <option value="{{ $semestre->id }}" {{ request('semestre_id') == $semestre->id ? 'selected' : '' }}>
                                    {{ $semestre->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="matiere_id" class="form-label">Matière</label>
                        <select name="matiere_id" id="matiere_id" class="form-select" required>
                            <option value="">Sélectionner une matière</option>
                            @foreach($matieres as $matiere)
                                <option value="{{ $matiere->id }}" {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                    {{ $matiere->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Charger les étudiants</button>
                </div>
            </form>
        </div>
    </div>

    @if(request()->filled(['filiere_id', 'niveau_id', 'semestre_id', 'matiere_id']) && isset($inscriptions))
        <!-- Liste des étudiants pour saisie -->
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">{{ $matiereSelectionnee->nom }} - {{ $filiereSelectionnee->nom }} - {{ $niveauSelectionne->nom }} - {{ $semestreSelectionne->nom }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('notes.store-bulk') }}">
                    @csrf
                    <input type="hidden" name="matiere_id" value="{{ request('matiere_id') }}">
                    <input type="hidden" name="filiere_id" value="{{ request('filiere_id') }}">
                    <input type="hidden" name="niveau_id" value="{{ request('niveau_id') }}">
                    <input type="hidden" name="semestre_id" value="{{ request('semestre_id') }}">

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Matricule</th>
                                    <th>Nom & Prénom</th>
                                    <th>Note Évaluation (/20)</th>
                                    <th>Note Examen (/20)</th>
                                    <th>Moyenne</th>
                                    <th>Appréciation</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($inscriptions as $inscription)
                                    <tr>
                                        <td>{{ $inscription->matricule }}</td>
                                        <td>{{ $inscription->nom }} {{ $inscription->prenom }}</td>
                                        <td>
                                            <input type="hidden" name="notes[{{ $inscription->id }}][inscription_id]" value="{{ $inscription->id }}">
                                            <input type="number" name="notes[{{ $inscription->id }}][note_evaluation]" 
                                                   class="form-control note-input" min="0" max="20" step="0.25" 
                                                   value="{{ $notesExistantes[$inscription->id]->note_evaluation ?? '' }}" 
                                                   data-inscription="{{ $inscription->id }}">
                                        </td>
                                        <td>
                                            <input type="number" name="notes[{{ $inscription->id }}][note_examen]" 
                                                   class="form-control note-input" min="0" max="20" step="0.25" 
                                                   value="{{ $notesExistantes[$inscription->id]->note_examen ?? '' }}" 
                                                   data-inscription="{{ $inscription->id }}">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control moyenne-display" 
                                                   id="moyenne_{{ $inscription->id }}" readonly 
                                                   value="{{ $notesExistantes[$inscription->id]->moyenne ?? '' }}">
                                        </td>
                                        <td>
                                            <input type="text" class="form-control appreciation-display" 
                                                   id="appreciation_{{ $inscription->id }}" readonly 
                                                   value="{{ $notesExistantes[$inscription->id]->appreciation ?? '' }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Enregistrer les notes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Recharger les matières quand filiere, niveau ou semestre change
            const filiereSelect = document.getElementById('filiere_id');
            const niveauSelect = document.getElementById('niveau_id');
            const semestreSelect = document.getElementById('semestre_id');
            const matiereSelect = document.getElementById('matiere_id');
            
            function rechargerMatieres() {
                const filiereId = filiereSelect.value;
                const niveauId = niveauSelect.value;
                const semestreId = semestreSelect.value;
                
                if (filiereId && niveauId && semestreId) {
                    // Construire l'URL avec les paramètres
                    const url = new URL(window.location.href);
                    url.searchParams.set('filiere_id', filiereId);
                    url.searchParams.set('niveau_id', niveauId);
                    url.searchParams.set('semestre_id', semestreId);
                    url.searchParams.delete('matiere_id'); // Supprimer matiere_id pour recharger la liste
                    
                    window.location.href = url.toString();
                } else {
                    // Vider la liste des matières si les critères ne sont pas complets
                    matiereSelect.innerHTML = '<option value="">Sélectionner une matière</option>';
                }
            }
            
            filiereSelect.addEventListener('change', rechargerMatieres);
            niveauSelect.addEventListener('change', rechargerMatieres);
            semestreSelect.addEventListener('change', rechargerMatieres);
            function getAppreciation(moyenne) {
                if (moyenne >= 18) return 'Excellent';
                if (moyenne >= 16) return 'Très bien';
                if (moyenne >= 14) return 'Bien';
                if (moyenne >= 12) return 'Assez bien';
                if (moyenne >= 10) return 'Passable';
                if (moyenne >= 8) return 'Insuffisant';
                if (moyenne >= 6) return 'Médiocre';
                return 'Très faible';
            }

            function calculateMoyenne(inscriptionId) {
                const noteEval = parseFloat(document.querySelector(`input[name="notes[${inscriptionId}][note_evaluation]"]`).value) || 0;
                const noteExamen = parseFloat(document.querySelector(`input[name="notes[${inscriptionId}][note_examen]"]`).value) || 0;
                
                if (noteEval > 0 && noteExamen > 0) {
                    const moyenne = Math.round(((noteEval + (noteExamen * 2)) / 3) * 100) / 100;
                    const appreciation = getAppreciation(moyenne);
                    
                    document.getElementById(`moyenne_${inscriptionId}`).value = moyenne.toFixed(2);
                    document.getElementById(`appreciation_${inscriptionId}`).value = appreciation;
                } else {
                    document.getElementById(`moyenne_${inscriptionId}`).value = '';
                    document.getElementById(`appreciation_${inscriptionId}`).value = '';
                }
            }

            // Ajouter les écouteurs d'événements
            document.querySelectorAll('.note-input').forEach(input => {
                input.addEventListener('input', function() {
                    const inscriptionId = this.dataset.inscription;
                    calculateMoyenne(inscriptionId);
                });
            });

            // Calcul initial pour les notes existantes
            document.querySelectorAll('.note-input').forEach(input => {
                const inscriptionId = input.dataset.inscription;
                calculateMoyenne(inscriptionId);
            });
        });
    </script>

    <style>
        .required::after {
            content: " *";
            color: #dc3545;
        }
    </style>
@endpush
