@extends('layouts.app')

@section('title', 'Gestion des Années Académiques')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0 text-gray-800">
                        <i class="bi bi-calendar-event me-2"></i>Années Académiques
                    </h1>
                    <a href="{{ route('annee-academiques.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Nouvelle Année
                    </a>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-body">
                        @if ($annees->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>#</th>
                                            <th>Année Académique</th>
                                            <th>Statut</th>
                                            <th>Nombre d'Inscriptions</th>
                                            <th>Date de Création</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($annees as $annee)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>
                                                    <strong>{{ $annee->annee }}</strong>
                                                    @if ($annee->est_actuelle)
                                                        <span class="badge bg-success ms-2">Actuelle</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($annee->est_actuelle)
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">
                                                        {{ $annee->inscriptions_count }} inscription(s)
                                                    </span>
                                                </td>
                                                <td>{{ $annee->created_at->format('d/m/Y H:i') }}</td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="{{ route('annee-academiques.show', $annee->id) }}"
                                                            class="btn btn-sm btn-info" title="Voir">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                        <a href="{{ route('annee-academiques.edit', $annee->id) }}"
                                                            class="btn btn-sm btn-warning" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                        <button type="button" class="btn btn-sm btn-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal{{ $annee->id }}"
                                                            title="Supprimer">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </div>

                                                    <!-- Modal de suppression -->
                                                    <div class="modal fade" id="deleteModal{{ $annee->id }}"
                                                        tabindex="-1">
                                                        <div class="modal-dialog">
                                                            <div class="modal-content">
                                                                <div class="modal-header">
                                                                    <h5 class="modal-title">Confirmation de suppression</h5>
                                                                    <button type="button" class="btn-close"
                                                                        data-bs-dismiss="modal"></button>
                                                                </div>
                                                                <div class="modal-body">
                                                                    <p>Êtes-vous sûr de vouloir supprimer l'année académique
                                                                        <strong>{{ $annee->annee }}</strong> ?
                                                                    </p>
                                                                    @if ($annee->inscriptions_count > 0)
                                                                        <div class="alert alert-warning">
                                                                            <i class="bi bi-exclamation-triangle"></i>
                                                                            Cette année académique contient
                                                                            {{ $annee->inscriptions_count }}
                                                                            inscription(s).
                                                                            La suppression n'est pas recommandée.
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary"
                                                                        data-bs-dismiss="modal">Annuler</button>
                                                                    <form
                                                                        action="{{ route('annee-academiques.destroy', $annee->id) }}"
                                                                        method="POST">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class="btn btn-danger">Supprimer</button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center py-5">
                                <i class="bi bi-calendar-x display-1 text-muted"></i>
                                <h4 class="text-muted mt-3">Aucune année académique</h4>
                                <p class="text-muted">Commencez par créer votre première année académique.</p>
                                <a href="{{ route('annee-academiques.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-circle me-2"></i>Créer une année académique
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animation pour les modales
            const deleteModals = document.querySelectorAll('.modal');
            deleteModals.forEach(modal => {
                modal.addEventListener('show.bs.modal', function() {
                    this.style.display = 'block';
                });
            });
        });
    </script>
@endpush
