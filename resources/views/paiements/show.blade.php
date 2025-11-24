@extends('layouts.app')

@section('title', 'Détails du Paiement')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3">Détails du Paiement #{{ $paiement->id }}</h1>
                <a href="{{ route('paiements.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Informations du Paiement</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-primary">Étudiant</h6>
                    <p><strong>Nom:</strong> {{ $paiement->inscription->nom }} {{ $paiement->inscription->prenom }}</p>
                    <p><strong>Matricule:</strong> {{ $paiement->inscription->matricule }}</p>
                    <p><strong>Filière:</strong> {{ $paiement->inscription->filiere->nom ?? 'N/A' }}</p>
                    <p><strong>Niveau:</strong> {{ $paiement->inscription->niveau->nom ?? 'N/A' }}</p>
                </div>
                <div class="col-md-6">
                    <h6 class="text-primary">Détails du Paiement</h6>
                    <p><strong>Montant à payer:</strong> {{ number_format($paiement->montant_a_payer, 2, ',', ' ') }} FCFA</p>
                    <p><strong>Montant payé:</strong> {{ number_format($paiement->montant_paye, 2, ',', ' ') }} FCFA</p>
                    <p><strong>Montant restant:</strong> {{ number_format($paiement->montant_restant, 2, ',', ' ') }} FCFA</p>
                    <p><strong>Statut:</strong> 
                        @if($paiement->statut == 'complet')
                            <span class="badge bg-success">Complet</span>
                        @elseif($paiement->statut == 'partiel')
                            <span class="badge bg-warning">Partiel ({{ $paiement->pourcentage_paiement }}%)</span>
                        @else
                            <span class="badge bg-danger">En attente</span>
                        @endif
                    </p>
                    <p><strong>Date de Paiement:</strong> {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</p>
                    <p><strong>Mode de Paiement:</strong> {{ $paiement->mode_paiement }}</p>
                    <p><strong>Enregistré le:</strong> {{ $paiement->created_at->format('d/m/Y à H:i') }}</p>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <a href="{{ route('paiements.edit', $paiement) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-2"></i>Modifier
            </a>
            <form action="{{ route('paiements.destroy', $paiement) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce paiement ?')">
                    <i class="bi bi-trash me-2"></i>Supprimer
                </button>
            </form>
        </div>
    </div>
</div>
@endsection