@extends('layouts.app')

@section('title', 'Cahier de texte')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Cahier de texte</h1>
        <a href="{{ route('enseignants.cahier.create') }}" class="btn btn-primary">Nouvelle séance</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($entries->isEmpty())
        <p class="text-muted">Aucune séance enregistrée.</p>
    @else
        <div class="list-group">
            @foreach ($entries as $e)
                <a href="{{ route('enseignants.cahier.show', $e) }}" class="list-group-item list-group-item-action">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">{{ $e->titre }}</h5>
                        <small>{{ $e->date_seance?->format('d/m/Y') }}</small>
                    </div>
                    <p class="mb-1 text-truncate">{{ Str::limit(strip_tags($e->contenu), 150) }}</p>
                </a>
            @endforeach
        </div>

        <div class="mt-3">{{ $entries->links() }}</div>
    @endif
@endsection
