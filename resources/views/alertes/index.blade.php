@extends('layouts.app')

@section('title', 'Alertes')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Alertes et Notifications</h1>
        <div>
            <form action="{{ route('alertes.marquer-tout-lu') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-check-all me-2"></i>Tout marquer lu
                </button>
            </form>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['total'] }}</h3>
                    <p class="mb-0">Total Alertes</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['non_lues'] }}</h3>
                    <p class="mb-0">Non Lues</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3>{{ $stats['haute_priorite'] }}</h3>
                    <p class="mb-0">Haute Priorité</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste des alertes -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Liste des Alertes</h5>
        </div>
        <div class="card-body p-0">
            @forelse($alertes as $alerte)
                <div class="border-bottom p-3 {{ !$alerte->lu ? 'bg-light' : '' }}" data-alerte-id="{{ $alerte->id }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center mb-2">
                                <span
                                    class="badge bg-{{ $alerte->priorite == 'haute' ? 'danger' : ($alerte->priorite == 'moyenne' ? 'warning' : 'secondary') }} me-2">
                                    {{ ucfirst($alerte->priorite) }}
                                </span>
                                <span class="badge bg-info me-2">{{ ucfirst(str_replace('_', ' ', $alerte->type)) }}</span>
                                @if (!$alerte->lu)
                                    <span class="badge bg-primary">Nouveau</span>
                                @endif
                            </div>
                            <h6 class="mb-1">{{ $alerte->titre }}</h6>
                            <p class="mb-1 text-muted">{{ $alerte->message }}</p>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>{{ $alerte->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="ms-3">
                            @if (!$alerte->lu)
                                <button class="btn btn-sm btn-outline-primary marquer-lu" data-id="{{ $alerte->id }}">
                                    <i class="bi bi-check"></i>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-4">
                    <i class="bi bi-bell-slash fs-1 text-muted"></i>
                    <p class="mt-2 text-muted">Aucune alerte</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        {{ $alertes->appends(request()->query())->links('pagination.custom') }}
    </div>

@endsection

@push('scripts')
    <script>
        document.querySelectorAll('.marquer-lu').forEach(btn => {
            btn.addEventListener('click', function() {
                const alerteId = this.dataset.id;
                const alerteElement = document.querySelector(`[data-alerte-id="${alerteId}"]`);
                const priorite = alerteElement.querySelector('.badge').textContent.toLowerCase();

                fetch(`/alertes/${alerteId}/marquer-lu`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                }).then(() => {
                    // Mise à jour visuelle
                    alerteElement.classList.remove('bg-light');
                    alerteElement.querySelector('.badge.bg-primary')?.remove();
                    this.remove();

                    // Mise à jour des statistiques
                    const nonLuesCard = document.querySelector('.bg-warning h3');
                    const hautePrioriteCard = document.querySelector('.bg-danger h3');

                    // Décrémenter les non lues
                    const nonLues = parseInt(nonLuesCard.textContent) - 1;
                    nonLuesCard.textContent = nonLues;

                    // Décrémenter haute priorité si applicable
                    if (priorite === 'haute') {
                        const hautePriorite = parseInt(hautePrioriteCard.textContent) - 1;
                        hautePrioriteCard.textContent = hautePriorite;
                    }
                });
            });
        });
    </script>
@endpush
