@extends('layouts.app')

@section('title', 'Détails de l\'Enseignant')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Détails de l'Enseignant</h2>
    <a href="{{ route('enseignants.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">{{ $enseignant->nom_complet }}</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <h6 class="text-primary">Informations personnelles</h6>
                <p><strong>Nom :</strong> {{ $enseignant->nom }}</p>
                <p><strong>Prénom :</strong> {{ $enseignant->prenom }}</p>
                <p><strong>Email :</strong> {{ $enseignant->email }}</p>
                <p><strong>Téléphone :</strong> {{ $enseignant->telephone ?? 'N/A' }}</p>
                <p><strong>Spécialité :</strong> {{ $enseignant->specialite ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6">
                <h6 class="text-primary">Affectation</h6>
                <p><strong>Matière :</strong> {{ $enseignant->matiere->nom ?? 'N/A' }}</p>
                <p><strong>Filière :</strong> {{ $enseignant->matiere->filiere->nom ?? 'N/A' }}</p>
                <p><strong>Niveau :</strong> {{ $enseignant->niveau->nom ?? 'N/A' }}</p>
                <p><strong>Semestre :</strong> {{ $enseignant->semestre->nom ?? 'N/A' }}</p>
                <p><strong>Coefficient :</strong> {{ $enseignant->matiere->coefficient ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
    <div class="card-footer">
        <a href="{{ route('enseignants.edit', $enseignant) }}" class="btn btn-warning">
            <i class="bi bi-pencil"></i> Modifier
        </a>
        <form action="{{ route('enseignants.destroy', $enseignant) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet enseignant ?')">
                <i class="bi bi-trash"></i> Supprimer
            </button>
        </form>
    </div>
</div>
@endsection