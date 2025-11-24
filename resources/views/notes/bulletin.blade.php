@extends('layouts.app')

@section('title', 'Bulletin de Notes')

@section('content')
    <div class="container-fluid">
        <!-- En-tête -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">📄 Bulletin de Notes</h1>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                                <li class="breadcrumb-item"><a href="{{ route('inscriptions.index') }}">Inscriptions</a></li>
                                <li class="breadcrumb-item"><a
                                        href="{{ route('inscriptions.show', $donneesBulletin['inscription']) }}">{{ $donneesBulletin['inscription']->nom }}</a>
                                </li>
                                <li class="breadcrumb-item active">Bulletin</li>
                            </ol>
                        </nav>
                    </div>
                    <div>
                        @if ($canGenerate)
                            <a href="{{ route('notes.generer-pdf', [$donneesBulletin['inscription'], $donneesBulletin['semestre']]) }}"
                                class="btn btn-danger">
                                <i class="bi bi-file-pdf me-2"></i> Télécharger PDF
                            </a>
                        @endif
                        <a href="{{ route('inscriptions.show', $donneesBulletin['inscription']) }}"
                            class="btn btn-outline-primary">
                            <i class="bi bi-arrow-left me-2"></i> Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulletin -->
        <div class="card shadow">
            <div class="card-body">
                <!-- En-tête du bulletin -->
                <div class="text-center mb-4 border-bottom pb-3">
                    <div class="row align-items-center">
                        <div class="col-md-2 text-start">
                            @if (file_exists(public_path('images/logo.png')))
                                <img src="{{ asset('images/logo.png') }}" width="80" alt="Logo" class="img-fluid">
                            @else
                                <div class="bg-light rounded p-3 text-center">
                                    <i class="bi bi-building display-6 text-muted"></i>
                                    <p class="small text-muted mb-0">Logo</p>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h3 class="mb-1">Établissement Secondaire</h3>
                            <p class="mb-1 text-muted">BP 123 - Niamey, Niger</p>
                            <p class="mb-0 text-muted">Année académique :
                                {{ $donneesBulletin['inscription']->anneeAcademique->annee }}</p>
                        </div>
                        <div class="col-md-2 text-end">
                            <div class="badge bg-primary fs-6">Bulletin</div>
                            <p class="small text-muted mb-0 mt-1">{{ now()->format('d/m/Y') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Informations étudiant -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="40%"><strong>Nom :</strong></td>
                                <td>{{ $donneesBulletin['inscription']->nom }}
                                    {{ $donneesBulletin['inscription']->prenom }}</td>
                            </tr>
                            <tr>
                                <td><strong>Matricule :</strong></td>
                                <td>{{ $donneesBulletin['inscription']->matricule }}</td>
                            </tr>
                            <tr>
                                <td><strong>Date de naissance :</strong></td>
                                <td>{{ $donneesBulletin['inscription']->date_naissance->format('d/m/Y') }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-sm table-borderless">
                            <tr>
                                <td width="40%"><strong>Filière :</strong></td>
                                <td>{{ $donneesBulletin['inscription']->filiere->nom }}</td>
                            </tr>
                            <tr>
                                <td><strong>Niveau :</strong></td>
                                <td>{{ $donneesBulletin['inscription']->niveau->nom }}</td>
                            </tr>
                            <tr>
                                <td><strong>Semestre :</strong></td>
                                <td>{{ $donneesBulletin['semestre']->nom }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <!-- Détail des notes -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Matière</th>
                                <th width="12%">Note</th>
                                <th width="12%">Coeff</th>
                                <th width="15%">Points</th>
                                <th width="25%">Appréciation</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($donneesBulletin['notes'] as $note)
                                <tr>
                                    <td>{{ $note['matiere'] }}</td>
                                    <td>
                                        <span class="badge bg-{{ $note['note'] >= 10 ? 'success' : 'danger' }}">
                                            {{ $note['note'] }}/20
                                        </span>
                                    </td>
                                    <td>{{ $note['coefficient'] }}</td>
                                    <td>{{ number_format($note['points'], 2) }}</td>
                                    <td>
                                        <small class="text-muted">{{ $note['appreciation'] }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light fw-bold">
                            <tr>
                                <td colspan="3" class="text-end">Total des points :</td>
                                <td>{{ number_format($donneesBulletin['totalPoints'], 2) }}</td>
                                <td></td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Moyenne générale :</td>
                                <td colspan="2">
                                    <span
                                        class="badge bg-{{ $donneesBulletin['moyenne'] >= 10 ? 'success' : 'danger' }} fs-6">
                                        {{ number_format($donneesBulletin['moyenne'], 2) }}/20
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Appréciation :</td>
                                <td colspan="2">{{ $donneesBulletin['appreciation'] }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Résumé statistique -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card bg-primary text-white text-center">
                            <div class="card-body py-3">
                                <h5 class="card-title mb-1">{{ count($donneesBulletin['notes']) }}</h5>
                                <small>Matières</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-success text-white text-center">
                            <div class="card-body py-3">
                                <h5 class="card-title mb-1">{{ $donneesBulletin['totalCoefficients'] }}</h5>
                                <small>Total Coefficients</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-info text-white text-center">
                            <div class="card-body py-3">
                                <h5 class="card-title mb-1">{{ number_format($donneesBulletin['totalPoints'], 2) }}</h5>
                                <small>Total Points</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning text-dark text-center">
                            <div class="card-body py-3">
                                <h5 class="card-title mb-1">{{ number_format($donneesBulletin['moyenne'], 2) }}/20</h5>
                                <small>Moyenne</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Signatures -->
                <div class="row mt-5 pt-4 border-top">
                    <div class="col-md-4 text-center">
                        <p class="mb-1"><strong>Le Directeur</strong></p>
                        <div class="signature-line mt-4"></div>
                        <p class="text-muted small mt-2">Signature</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <p class="mb-1"><strong>Le Responsable Pédagogique</strong></p>
                        <div class="signature-line mt-4"></div>
                        <p class="text-muted small mt-2">Signature</p>
                    </div>
                    <div class="col-md-4 text-center">
                        <p class="mb-1"><strong>Cachet de l'établissement</strong></p>
                        @if (file_exists(public_path('images/cachet.png')))
                            <img src="{{ asset('images/cachet.png') }}" width="80" alt="Cachet"
                                class="img-fluid mt-2">
                        @else
                            <div class="bg-light rounded p-3 mt-2">
                                <i class="bi bi-stamp display-6 text-muted"></i>
                                <p class="small text-muted mb-0 mt-1">Cachet</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                @if ($canGenerate)
                    <div class="row mt-4">
                        <div class="col-12 text-center">
                            <div class="btn-group">
                                <a href="{{ route('notes.generer-pdf', [$donneesBulletin['inscription'], $donneesBulletin['semestre']]) }}"
                                    class="btn btn-danger">
                                    <i class="bi bi-file-earmark-pdf me-2"></i> Télécharger le PDF
                                </a>
                                <a href="{{ route('notes.saisie-groupee', [$donneesBulletin['inscription'], $donneesBulletin['semestre']]) }}"
                                    class="btn btn-warning">
                                    <i class="bi bi-pencil me-2"></i> Modifier les notes
                                </a>
                                
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .signature-line {
            border-bottom: 2px solid #333;
            width: 80%;
            margin: 0 auto;
            height: 1px;
        }

        .table th {
            font-weight: 600;
        }

        .card .card-title {
            font-size: 1.5rem;
            font-weight: bold;
        }

        .border-bottom {
            border-bottom: 2px solid #dee2e6 !important;
        }
    </style>
@endpush
