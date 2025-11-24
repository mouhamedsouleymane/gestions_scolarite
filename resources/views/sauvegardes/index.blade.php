@extends('layouts.app')

@section('title', 'Sauvegardes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Gestion des Sauvegardes</h1>
    <div>
        <form action="{{ route('sauvegardes.creer') }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Nouvelle Sauvegarde
            </button>
        </form>
    </div>
</div>

<!-- Statistiques -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3>{{ count($sauvegardes) }}</h3>
                <p class="mb-0">Total Sauvegardes</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>
                    @if(count($sauvegardes) > 0)
                        {{ $sauvegardes[0]['date']->diffForHumans() }}
                    @else
                        Aucune
                    @endif
                </h3>
                <p class="mb-0">Dernière Sauvegarde</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>
                    {{ array_sum(array_map(function($s) { 
                        return (int) filter_var($s['taille'], FILTER_SANITIZE_NUMBER_INT); 
                    }, $sauvegardes)) }} KB
                </h3>
                <p class="mb-0">Espace Utilisé</p>
            </div>
        </div>
    </div>
</div>

<!-- Liste des sauvegardes -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Liste des Sauvegardes</h5>
    </div>
    <div class="card-body p-0">
        @forelse($sauvegardes as $sauvegarde)
        <div class="border-bottom p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div class="flex-grow-1">
                    <h6 class="mb-1">
                        <i class="bi bi-file-earmark-zip text-primary me-2"></i>
                        {{ $sauvegarde['nom'] }}
                    </h6>
                    <div class="d-flex gap-3 text-muted small">
                        <span>
                            <i class="bi bi-calendar me-1"></i>
                            {{ $sauvegarde['date']->format('d/m/Y à H:i') }}
                        </span>
                        <span>
                            <i class="bi bi-hdd me-1"></i>
                            {{ $sauvegarde['taille'] }}
                        </span>
                        <span>
                            <i class="bi bi-clock me-1"></i>
                            {{ $sauvegarde['date']->diffForHumans() }}
                        </span>
                    </div>
                </div>
                <div class="ms-3">
                    <div class="btn-group">
                        <a href="{{ route('sauvegardes.telecharger', basename($sauvegarde['nom'])) }}" 
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i>
                        </a>
                        <form action="{{ route('sauvegardes.supprimer', basename($sauvegarde['nom'])) }}" 
                              method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" 
                                    onclick="return confirm('Supprimer cette sauvegarde ?')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-4">
            <i class="bi bi-archive fs-1 text-muted"></i>
            <h4 class="text-muted mt-3">Aucune sauvegarde</h4>
            <p class="text-muted">Créez votre première sauvegarde en cliquant sur le bouton ci-dessus.</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Informations -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">Informations</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6><i class="bi bi-info-circle text-primary me-2"></i>Sauvegarde Automatique</h6>
                <p class="text-muted mb-3">
                    Les sauvegardes sont créées automatiquement tous les dimanches à 2h du matin. 
                    Seules les 7 dernières sauvegardes sont conservées.
                </p>
            </div>
            <div class="col-md-6">
                <h6><i class="bi bi-shield-check text-success me-2"></i>Sécurité</h6>
                <p class="text-muted mb-3">
                    Les fichiers de sauvegarde contiennent la structure complète de la base de données. 
                    Conservez-les en lieu sûr.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection