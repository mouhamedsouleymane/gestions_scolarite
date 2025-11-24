@extends('layouts.app')

@section('title', $cahier->titre)

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">{{ $cahier->titre }}</h1>
        <div>
            <a href="{{ route('enseignants.cahier.edit', $cahier) }}" class="btn btn-sm btn-primary">Modifier</a>
            <form action="{{ route('enseignants.cahier.destroy', $cahier) }}" method="POST" class="d-inline"
                onsubmit="return confirm('Supprimer cette séance ?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Supprimer</button>
            </form>
        </div>
    </div>

    <div class="mb-3 text-muted">{{ $cahier->date_seance?->format('d/m/Y') }} - {{ $cahier->matiere?->nom }}</div>

    <div class="card mb-3">
        <div class="card-body">
            {!! nl2br(e($cahier->contenu)) !!}
        </div>
    </div>

    @if ($cahier->devoirs)
        <div class="card">
            <div class="card-header">Devoirs</div>
            <div class="card-body">{!! nl2br(e($cahier->devoirs)) !!}</div>
        </div>
    @endif

    @if (!empty($cahier->ressources) && is_array($cahier->ressources))
        <div class="card mt-3">
            <div class="card-header">Ressources</div>
            <ul class="list-group list-group-flush">
                @foreach ($cahier->ressources as $i => $path)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <i class="bi bi-paperclip me-2"></i>
                            <a
                                href="{{ route('enseignants.cahier.ressource.download', [$cahier, $i]) }}">{{ basename($path) }}</a>
                        </div>
                        <div>
                            @can('update', $cahier)
                                <form action="{{ route('enseignants.cahier.ressource.remove', [$cahier, $i]) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Supprimer cette ressource ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Supprimer</button>
                                </form>
                            @endcan
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

@endsection
