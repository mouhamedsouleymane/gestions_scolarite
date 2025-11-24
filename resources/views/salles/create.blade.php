@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0">Nouvelle salle</h1>
        <a href="{{ route('salles.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST" action="{{ route('salles.store') }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Nom</label>
                        <input type="text" name="nom" value="{{ old('nom') }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Type</label>
                        <select name="type" class="form-select">
                            <option value="classe">Classe</option>
                            <option value="amphi">Amphithéâtre</option>
                            <option value="labo">Laboratoire</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Capacité</label>
                        <input type="number" name="capacite" value="{{ old('capacite') }}" class="form-control" min="1">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Localisation</label>
                        <input type="text" name="localisation" value="{{ old('localisation') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ressources (JSON optionnel)</label>
                        <input type="text" name="ressources" value='{{ old('ressources') }}' class="form-control" placeholder='{"projecteur":true,"ordinateurs":20}'>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Commentaires</label>
                        <textarea name="commentaires" rows="3" class="form-control">{{ old('commentaires') }}</textarea>
                    </div>
                </div>

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Enregistrer</button>
                    <a href="{{ route('salles.index') }}" class="btn btn-light">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
