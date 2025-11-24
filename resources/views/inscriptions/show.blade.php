@extends('layouts.app')

@section('title', "Fiche de {$inscription->nom} {$inscription->prenom}")

@section('content')
    <div class="container-fluid">
        <!-- En-tête et autres sections... -->

        <!-- Section Notes - CORRIGÉE -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <h5 class="card-title mb-0">
                    <i class="bi bi-journal-text me-2"></i>Notes par Semestre
                </h5>
            </div>
            <div class="card-body">
                @if ($donneesSemestres)
                    @foreach ($donneesSemestres as $donnee)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-3">
                            <div>
                                <h6 class="mb-1">{{ $donnee['semestre']->nom }}</h6>
                                <span class="badge bg-{{ $donnee['complet'] ? 'success' : 'warning' }}">
                                    {{ $donnee['notes_count'] }}/{{ $donnee['matieres_count'] }} notes
                                </span>
                                @if ($donnee['matieres_count'] > 0)
                                    <small class="text-muted ms-2">
                                        Moyenne: {{ $inscription->calculerMoyenneSemestre($donnee['semestre']->id) }}/20
                                    </small>
                                @endif
                            </div>
                            <div>
                                <a href="{{ route('notes.saisie-groupee', ['inscription' => $inscription, 'semestre' => $donnee['semestre']]) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-pencil me-1"></i>Saisir
                                </a>

                                @if ($donnee['complet'])
                                    <a href="{{ route('notes.bulletin', ['inscription' => $inscription, 'semestre' => $donnee['semestre']]) }}"
                                        class="btn btn-sm btn-success">
                                        <i class="bi bi-eye me-1"></i>Bulletin
                                    </a>
                                    <a href="{{ route('notes.generer-pdf', ['inscription' => $inscription, 'semestre' => $donnee['semestre']]) }}"
                                        class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-file-pdf me-1"></i>PDF
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-journal-x display-1 text-muted"></i>
                        <p class="text-muted mt-3">Aucun semestre configuré</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Section Notes existantes -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title mb-0">Notes Existantes</h5>
            </div>
            <div class="card-body">
                @if ($inscription->notes->count() > 0)
                    @foreach ($inscription->notes->groupBy('semestre.nom') as $semestreNom => $notesGroupe)
                        <div class="card mb-3">
                            <div class="card-header bg-light">
                                <h6 class="card-title mb-0">
                                    <i class="bi bi-calendar me-2"></i>{{ $semestreNom }}
                                    <span class="badge bg-primary ms-2">{{ $notesGroupe->count() }} note(s)</span>
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover mb-0">
                                        <thead>
                                            <tr>
                                                <th>Matière</th>
                                                <th>Note</th>
                                                <th>Coefficient</th>

                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($notesGroupe as $note)
                                                <tr>
                                                    <td>{{ $note->matiere->nom ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="badge bg-{{ $note->moyenne >= 10 ? 'success' : 'danger' }}">
                                                            {{ $note->moyenne }}/20
                                                        </span>
                                                    </td>
                                                    <td>{{ $note->coefficient }}</td>
                                                    
                                                    <td>
                                                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-warning">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-journal-text display-1 text-muted"></i>
                        <p class="text-muted mt-3">Aucune note enregistrée pour cet étudiant</p>
                        <a href="{{ route('notes.create') }}?inscription_id={{ $inscription->id }}"
                            class="btn btn-primary">
                            <i class="bi bi-plus-circle me-2"></i>Ajouter une note
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
