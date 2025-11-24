@extends('layouts.app')

@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="h4 mb-0">Salles</h1>
                <small class="text-muted">Gérez les salles de classe, amphithéâtres et laboratoires.</small>
            </div>
            @can('salles.manage')
                <a href="{{ route('salles.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nouvelle salle</a>
            @endcan
        </div>



        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Nom</th>
                                <th>Type</th>
                                <th>Capacité</th>
                                <th>Localisation</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($salles as $salle)
                                <tr>
                                    <td class="fw-semibold">{{ $salle->nom }}</td>
                                    <td><span class="badge text-bg-primary">{{ ucfirst($salle->type) }}</span></td>
                                    <td>{{ $salle->capacite ?? '-' }}</td>
                                    <td>{{ $salle->localisation ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('salles.show', $salle) }}"
                                            class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                                        @can('salles.manage')
                                            <a href="{{ route('salles.edit', $salle) }}"
                                                class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                                            <form action="{{ route('salles.destroy', $salle) }}" method="POST" class="d-inline"
                                                onsubmit="return confirm('Supprimer cette salle ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i
                                                        class="bi bi-trash"></i></button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Aucune salle enregistrée.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white">
                {{ $salles->links() }}
            </div>
        </div>
    </div>
@endsection
