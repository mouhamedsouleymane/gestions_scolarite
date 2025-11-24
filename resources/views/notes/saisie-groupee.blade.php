@extends('layouts.app')

@section('title', "Saisie des Notes - {$inscription->nom}")

@section('content')
    <div class="container-fluid">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Saisie Groupée des Notes</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('inscriptions.index') }}">Inscriptions</a></li>
                                <li class="breadcrumb-item"><a
                                        href="{{ route('inscriptions.show', $inscription) }}">{{ $inscription->nom }}</a>
                                </li>
                                <li class="breadcrumb-item active">Saisie notes</li>
                            </ol>
                        </nav>
                    </div>
                    <a href="{{ route('inscriptions.show', $inscription) }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Retour à l'étudiant
                    </a>
                </div>
            </div>
        </div>

        <!-- Informations étudiant -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <div
                                    class="avatar-xl bg-primary rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <i class="bi bi-person-fill text-white display-6"></i>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="row">
                                    <div class="col-md-4">
                                        <strong>Matricule:</strong><br>
                                        <span class="fs-5">{{ $inscription->matricule }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Nom complet:</strong><br>
                                        <span class="fs-5">{{ $inscription->nom }} {{ $inscription->prenom }}</span>
                                    </div>
                                    <div class="col-md-4">
                                        <strong>Filière/Niveau:</strong><br>
                                        <span class="fs-5">{{ $inscription->filiere->nom }} /
                                            {{ $inscription->niveau->nom }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-pencil-square me-2"></i>
                            Saisie des Notes - Semestre {{ $semestre->nom }}
                        </h5>
                        <div>
                            <select name="semestre_id" id="semestre_id" class="form-select"
                                onchange="changeSemestre(this.value)">
                                @foreach ($semestres as $s)
                                    <option value="{{ $s->id }}" {{ $s->id == $semestre->id ? 'selected' : '' }}>
                                        Semestre {{ $s->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="card-body">
                        @if ($matieres->count() > 0)
                            <form action="{{ route('notes.store-groupee', [$inscription, $semestre]) }}" method="POST"
                                id="notesForm">
                                @csrf

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th width="30%">Matière</th>
                                                <th width="15%">Coefficient</th>
                                                <th width="15%">Note /20</th>
                                                <th width="25%">Appréciation</th>
                                                <th width="15%">Points</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($matieres as $index => $matiere)
                                                @php
                                                    $existingNote = $notesExistantes->get($matiere->id);
                                                    $noteValue = $existingNote ? $existingNote->moyenne : '';
                                                    $coefficientValue = $existingNote
                                                        ? $existingNote->coefficient
                                                        : $matiere->coefficient;
                                                    $appreciationValue = $existingNote
                                                        ? $existingNote->appreciation
                                                        : '';
                                                @endphp
                                                <tr class="matiere-row">
                                                    <td>
                                                        <strong>{{ $matiere->nom }}</strong>
                                                        <input type="hidden" name="notes[{{ $index }}][matiere_id]"
                                                            value="{{ $matiere->id }}">
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.1" min="0.1" max="10"
                                                            name="notes[{{ $index }}][coefficient]"
                                                            value="{{ $coefficientValue }}"
                                                            class="form-control coefficient-input" required>
                                                    </td>
                                                    <td>
                                                        <input type="number" step="0.01" min="0" max="20"
                                                            name="notes[{{ $index }}][note]"
                                                            value="{{ $noteValue }}" class="form-control note-input"
                                                            required>
                                                    </td>
                                                    <td>
                                                        <textarea name="notes[{{ $index }}][appreciation]" class="form-control appreciation-input" rows="1"
                                                            placeholder="Appréciation...">{{ $appreciationValue }}</textarea>
                                                    </td>
                                                    <td>
                                                        <input type="text" class="form-control points-display" readonly>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot class="table-light">
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Moyenne générale du
                                                        semestre:</strong></td>
                                                <td colspan="2"><strong><span id="moyenne-generale"
                                                            class="fs-5">0.00</span>/20</strong></td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end"><strong>Appréciation générale:</strong>
                                                </td>
                                                <td colspan="2"><strong><span id="appreciation-generale"
                                                            class="fst-italic">-</span></strong></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <div class="row mt-4">
                                    <div class="col-12">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <button type="submit" class="btn btn-success btn-lg">
                                                    <i class="bi bi-check-circle me-2"></i>Enregistrer toutes les notes
                                                </button>
                                                <button type="button" class="btn btn-outline-secondary"
                                                    onclick="autoFillAppreciations()">
                                                    <i class="bi bi-magic me-2"></i>Appréciations auto
                                                </button>
                                            </div>
                                            <div>
                                                <span class="badge bg-info fs-6">
                                                    {{ $notesExistantes->count() }}/{{ $matieres->count() }} notes saisies
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-journal-x display-1 text-muted"></i>
                                <h4 class="text-muted mt-3">Aucune matière configurée</h4>
                                <p class="text-muted">Aucune matière n'est configurée pour cette filière, niveau et
                                    semestre.</p>
                                <a href="{{ route('matieres.create') }}" class="btn btn-primary mt-2">
                                    <i class="bi bi-plus-circle me-2"></i>Configurer les matières
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function changeSemestre(semestreId) {
            window.location.href = {{ route('notes.saisie-groupee', [$inscription->id, $semestre->id]) }} ? semestre = $ {
                semestreId
            };
        }

        function autoFillAppreciations() {
            document.querySelectorAll('.matiere-row').forEach(row => {
                const noteInput = row.querySelector('.note-input');
                const appreciationInput = row.querySelector('.appreciation-input');
                const note = parseFloat(noteInput.value) || 0;

                if (note > 0) {
                    if (note >= 16) appreciationInput.value = 'Excellent travail';
                    else if (note >= 14) appreciationInput.value = 'Très bon travail';
                    else if (note >= 12) appreciationInput.value = 'Bon travail';
                    else if (note >= 10) appreciationInput.value = 'Satisfaisant';
                    else if (note >= 8) appreciationInput.value = 'Peut mieux faire';
                    else appreciationInput.value = 'Insuffisant';
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            function calculatePointsAndMoyenne() {
                let totalPoints = 0;
                let totalCoefficients = 0;
                let notesRemplies = 0;

                document.querySelectorAll('.matiere-row').forEach(row => {
                    const noteInput = row.querySelector('.note-input');
                    const coefficientInput = row.querySelector('.coefficient-input');
                    const pointsDisplay = row.querySelector('.points-display');

                    const note = parseFloat(noteInput.value) || 0;
                    const coefficient = parseFloat(coefficientInput.value) || 0;
                    const points = note * coefficient;

                    pointsDisplay.value = points.toFixed(2);

                    if (note > 0) {
                        totalPoints += points;
                        totalCoefficients += coefficient;
                        notesRemplies++;
                    }
                });

                const moyenne = totalCoefficients > 0 ? (totalPoints / totalCoefficients).toFixed(2) : 0;
                document.getElementById('moyenne-generale').textContent = moyenne;

                // Appréciation générale
                let appreciation = '-';
                if (moyenne >= 16) appreciation = 'Excellente';
                else if (moyenne >= 14) appreciation = 'Très bonne';
                else if (moyenne >= 12) appreciation = 'Bonne';
                else if (moyenne >= 10) appreciation = 'Assez bonne';
                else if (moyenne >= 8) appreciation = 'Passable';
                else if (moyenne > 0) appreciation = 'Insuffisante';

                document.getElementById('appreciation-generale').textContent = appreciation;
            }

            // Écouter les changements sur tous les inputs
            document.querySelectorAll('.note-input, .coefficient-input').forEach(input => {
                input.addEventListener('input', calculatePointsAndMoyenne);
            });

            // Calcul initial
            calculatePointsAndMoyenne();

            // Validation du formulaire
            document.getElementById('notesForm').addEventListener('submit', function(e) {
                const hasNotes = document.querySelectorAll('.note-input[value]').length > 0;
                if (!hasNotes) {
                    e.preventDefault();
                    alert('Veuillez saisir au moins une note avant de soumettre.');
                }
            });
        });
    </script>

    <style>
        .avatar-xl {
            width: 80px;
            height: 80px;
        }

        .matiere-row:hover {
            background-color: #f8f9fa;
        }

        .note-input:valid {
            border-color: #198754;
        }

        .note-input:invalid {
            border-color: #dc3545;
        }
    </style>
@endpush
