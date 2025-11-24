@extends('layouts.app')

@section('title', 'Tâches')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Tâches</h1>
        <a href="{{ route('enseignants.taches.create') }}" class="btn btn-primary">Nouvelle tâche</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($taches->isEmpty())
        <p class="text-muted">Aucune tâche pour l'instant.</p>
    @else
        <div class="list-group">
            @foreach ($taches as $t)
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">{{ $t->titre }}</h5>
                        <small>{{ $t->date_echeance?->format('d/m/Y') }}</small>
                    </div>
                    <p class="mb-1">{{ Str::limit(strip_tags($t->description), 150) }}</p>
                    <div>
                        <a href="{{ route('enseignants.taches.edit', $t) }}"
                            class="btn btn-sm btn-outline-primary">Modifier</a>
                        <form action="{{ route('enseignants.taches.update', $t) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="termine" value="1">
                            <button class="btn btn-sm btn-success">Marquer terminé</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-3">{{ $taches->links() }}</div>
    @endif
@endsection
