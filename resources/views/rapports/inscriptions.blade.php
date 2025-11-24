@extends('layouts.app')

@section('title', 'Rapport Inscriptions')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Rapport des Inscriptions</h1>
    <div>
        <a href="{{ route('rapports.inscriptions', ['export' => 1]) }}" class="btn btn-danger">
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
                <p class="mb-0">Total Inscriptions</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['boursiers'] }}</h3>
                <p class="mb-0">Boursiers</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['payants'] }}</h3>
                <p class="mb-0">Payants</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3>{{ $stats['par_filiere']->count() }}</h3>
                <p class="mb-0">Filières</p>
            </div>
        </div>
    </div>
</div>

<!-- Liste des inscriptions groupées -->
@foreach($groupedInscriptions as $filiere => $niveaux)
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="bi bi-book me-2"></i>{{ $filiere }}</h5>
    </div>
    <div class="card-body p-0">
        @foreach($niveaux as $niveau => $inscriptions)
        <div class="border-bottom">
            <div class="bg-light p-3">
                <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>{{ $niveau }} ({{ $inscriptions->count() }} étudiants)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Matricule</th>
                            <th>Nom & Prénom</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inscriptions as $inscription)
                        <tr>
                            <td>{{ $inscription->matricule }}</td>
                            <td>{{ $inscription->nom }} {{ $inscription->prenom }}</td>
                            <td>
                                @if($inscription->boursier)
                                    <span class="badge bg-success">Boursier</span>
                                @else
                                    <span class="badge bg-info">Payant</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection