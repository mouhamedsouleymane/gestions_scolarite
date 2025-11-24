@extends('layouts.app')

@section('title', 'Rapport Enseignants')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Rapport des Enseignants</h1>
    <div>
        <a href="{{ route('rapports.enseignants', ['export' => 1]) }}" class="btn btn-danger">
            <i class="bi bi-file-pdf me-2"></i>Exporter PDF
        </a>
        <a href="{{ route('rapports.index') }}" class="btn btn-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour
        </a>
    </div>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['total'] }}</h3>
                <p class="mb-0">Total Enseignants</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['avec_matieres'] }}</h3>
                <p class="mb-0">Avec Matières</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['sans_matieres'] }}</h3>
                <p class="mb-0">Sans Matières</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['matieres_total'] }}</h3>
                <p class="mb-0">Total Matières</p>
            </div>
        </div>
    </div>
</div>

<!-- Liste des enseignants -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Liste des Enseignants</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nom & Prénom</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Matières Assignées</th>
                        <th>Nombre de Matières</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enseignants as $enseignant)
                    <tr>
                        <td>{{ $enseignant->nom }} {{ $enseignant->prenom }}</td>
                        <td>{{ $enseignant->email }}</td>
                        <td>{{ $enseignant->telephone }}</td>
                        <td>
                            @if($enseignant->matiere)
                                <span class="badge bg-primary me-1">{{ $enseignant->matiere->nom }}</span>
                            @else
                                <span class="text-muted">Aucune matière</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $enseignant->matiere ? 1 : 0 }}</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection