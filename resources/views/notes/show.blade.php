@extends('layouts.app')

@section('title', 'Détails de la Note')

@section('content')
    <div class="container-fluid">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Détails de la Note</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('notes.index') }}">Notes</a></li>
                                <li class="breadcrumb-item active">Détails</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Modifier
                        </a>
                        <a href="{{ route('notes.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8">
                <!-- Carte des informations principales -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-info-circle me-2"></i>Informations de la Note
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informations de l'étudiant</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Matricule:</strong></td>
                                        <td>{{ $note->inscription->matricule }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Nom complet:</strong></td>
                                        <td>{{ $note->inscription->nom }} {{ $note->inscription->prenom }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Filière:</strong></td>
                                        <td>{{ $note->inscription->filiere->nom }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Niveau:</strong></td>
                                        <td>{{ $note->inscription->niveau->nom }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Détails de la note</h6>
                                <table class="table table-sm table-borderless">
                                    <tr>
                                        <td width="40%"><strong>Matière:</strong></td>
                                        <td>{{ $note->matiere->nom }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Semestre:</strong></td>
                                        <td>{{ $note->semestre->nom }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Note:</strong></td>
                                        <td>
                                            <span class="badge bg-{{ $note->moyenne >= 10 ? 'success' : 'danger' }} fs-6">
                                                {{ $note->moyenne }}/20
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Coefficient:</strong></td>
                                        <td>{{ $note->coefficient }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Points:</strong></td>
                                        <td><strong>{{ number_format($note->points, 2) }}</strong></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Appréciation -->
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-chat-text me-2"></i>Appréciation
                        </h5>
                    </div>
                    <div class="card-body">
                        @if ($note->appreciation)
                            <div class="alert alert-info">
                                <p class="mb-0">{{ $note->appreciation }}</p>
                            </div>
                        @else
                            <p class="text-muted fst-italic">Aucune appréciation n'a été saisie pour cette note.</p>
                        @endif

                        <div class="mt-3">
                            <small class="text-muted">
                                <strong>Appréciation automatique:</strong> {{ $note->appreciation_auto }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Métadonnées -->
                <div class="card shadow mb-4">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-gear me-2"></i>Métadonnées
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Année académique:</span>
                                <strong>{{ $note->anneeAcademique->annee }}</strong>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Créée le:</span>
                                <small class="text-muted">{{ $note->created_at->format('d/m/Y H:i') }}</small>
                            </div>
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <span>Modifiée le:</span>
                                <small class="text-muted">{{ $note->updated_at->format('d/m/Y H:i') }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Actions rapides -->
                <div class="card shadow">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="bi bi-lightning me-2"></i>Actions Rapides
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <a href="{{ route('notes.edit', $note) }}" class="btn btn-warning">
                                <i class="bi bi-pencil me-2"></i>Modifier la note
                            </a>
                            <a href="{{ route('notes.saisie-groupee', [$note->inscription, $note->semestre]) }}"
                                class="btn btn-outline-primary">
                                <i class="bi bi-journal-text me-2"></i>Voir toutes les notes
                            </a>
                            <a href="{{ route('inscriptions.show', $note->inscription) }}" class="btn btn-outline-info">
                                <i class="bi bi-person me-2"></i>Fiche étudiant
                            </a>
                        </div>

                        <hr>

                        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-grid">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-outline-danger"
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette note?')">
                                <i class="bi bi-trash me-2"></i>Supprimer la note
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
