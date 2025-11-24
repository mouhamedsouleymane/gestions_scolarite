@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Détails de la salle</h1>
        <div>
            <a href="{{ route('salles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
            @can('salles.manage')
            <a href="{{ route('salles.edit', $salle) }}" class="btn btn-primary"><i class="bi bi-pencil me-1"></i>Modifier</a>
            @endcan
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="mb-2"><span class="text-muted">Nom</span><div class="fw-semibold">{{ $salle->nom }}</div></div>
                    <div class="mb-2"><span class="text-muted">Type</span><div><span class="badge text-bg-secondary">{{ ucfirst($salle->type) }}</span></div></div>
                    <div class="mb-2"><span class="text-muted">Capacité</span><div>{{ $salle->capacite ?? '-' }}</div></div>
                    <div class="mb-2"><span class="text-muted">Localisation</span><div>{{ $salle->localisation ?? '-' }}</div></div>
                </div>
                <div class="col-md-6">
                    <div class="mb-2"><span class="text-muted">Ressources</span>
                        <pre class="bg-light p-2 rounded small mb-0">{{ json_encode($salle->ressources, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                    </div>
                    <div class="mb-2"><span class="text-muted">Commentaires</span>
                        <div class="border rounded p-2 bg-light">{{ $salle->commentaires ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer bg-white small text-muted d-flex justify-content-between">
            <span>Créée le: {{ $salle->created_at->format('d/m/Y H:i') }}</span>
            <span>Dernière mise à jour: {{ $salle->updated_at->format('d/m/Y H:i') }}</span>
        </div>
    </div>
</div>
@endsection
