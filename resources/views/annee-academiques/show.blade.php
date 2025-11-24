@extends('layouts.app')

@section('title', 'Détails de l\'Année Académique')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('annee-academiques.index') }}">Années Académiques</a>
                        </li>
                        <li class="breadcrumb-item active">Détails de {{ $anneeAcademique->annee }}</li>
                    </ol>
                </nav>

                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-calendar-event me-2"></i>Détails de l'Année Académique
                    </h1>
                    <div class="btn-group">
                        <a href="{{ route('annee-academiques.edit', $anneeAcademique->id) }}" class="btn btn-warning">
                            <i class="bi bi-pencil me-2"></i>Modifier
                        </a>
                        <a href="{{ route('annee-academiques.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Retour
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Informations générales</h5>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless">
                            <tr>
                                <th width="40%">Année Académique:</th>
                                <td>
                                    <strong class="fs-5">{{ $anneeAcademique->annee }}</strong>
                                    @if ($anneeAcademique->est_actuelle)
                                        <span class="badge bg-success ms-2">Actuelle</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Statut:</th>
                                <td>
                                    @if ($anneeAcademique->est_actuelle)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th>Nombre d'inscriptions:</th>
                                <td>
                                    <span class="badge bg-info fs-6">
                                        {{ $anneeAcademique->inscriptions_count }} inscription(s)
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th>Date de création:</th>
                                <td>{{ $anneeAcademique->created_at->format('d/m/Y à H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Dernière modification:</th>
                                <td>{{ $anneeAcademique->updated_at->format('d/m/Y à H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card shadow mb-4">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0">Actions rapides</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @if (!$anneeAcademique->est_actuelle)
                                <form action="{{ route('annee-academiques.update', $anneeAcademique->id) }}" method="POST"
                                    class="d-grid">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="est_actuelle" value="1">
                                    <button type="submit" class="btn btn-success btn-lg">
                                        <i class="bi bi-check-circle me-2"></i>Définir comme année actuelle
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-success btn-lg" disabled>
                                    <i class="bi bi-check-circle me-2"></i>Année actuelle
                                </button>
                            @endif

                            <a href="{{ route('inscriptions.create') }}?annee_academique_id={{ $anneeAcademique->id }}"
                                class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus me-2"></i>Nouvelle inscription pour cette année
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Liste des inscriptions de cette année -->
        @if ($anneeAcademique->inscriptions_count > 0)
            <div class="row">
                <div class="col-12">
                    <h4 class="mb-3">
                        <i class="bi bi-people me-2"></i>
                        Inscriptions de l'année {{ $anneeAcademique->annee }}
                        <span class="badge bg-primary ms-2">{{ $anneeAcademique->inscriptions_count }}</span>
                    </h4>

                    @foreach ($inscriptionsGroupees as $groupe => $inscriptions)
                        @php
                            [$filiere, $niveau] = explode('|', $groupe);
                        @endphp
                        <div class="card shadow mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">
                                    <i class="bi bi-diagram-3 me-2"></i>{{ $filiere }} - {{ $niveau }}
                                    <span class="badge bg-light text-dark ms-2">{{ $inscriptions->count() }}
                                        étudiant(s)</span>
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>Matricule</th>
                                                <th>Nom complet</th>
                                                <th>Date d'inscription</th>
                                                <th>Statut</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($inscriptions as $inscription)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('inscriptions.show', $inscription->id) }}">
                                                            {{ $inscription->matricule }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $inscription->nom }} {{ $inscription->prenom }}</td>
                                                    <td>{{ $inscription->created_at->format('d/m/Y') }}</td>
                                                    <td>
                                                        @if ($inscription->boursier)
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
                        </div>
                    @endforeach

                    <div class="mt-4">
                        {{ $inscriptionsPaginated->appends(request()->query())->links('pagination.custom') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
