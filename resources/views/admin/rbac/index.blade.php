@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Gestion des rôles et permissions</h1>
            <small class="text-muted">Créez, modifiez et assignez des permissions aux rôles.</small>
        </div>
        <div>
            <a href="{{ route('admin.rbac.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Nouveau rôle</a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><i class="bi bi-people me-2"></i>Rôles</span>
                    <div class="input-group input-group-sm" style="max-width: 260px;">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="search-role" class="form-control" placeholder="Rechercher un rôle...">
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="rolesTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 15%">Nom</th>
                                    <th>Permissions</th>
                                    <th class="text-end" style="width: 15%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                    <tr>
                                        <td class="fw-semibold">{{ $role->name }}</td>
                                        <td>
                                            @if($role->permissions->isEmpty())
                                                <span class="text-muted">Aucune permission</span>
                                            @else
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($role->permissions as $perm)
                                                        <span class="badge rounded-pill text-bg-secondary">{{ $perm->name }}</span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('admin.rbac.edit', $role) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                            @if($role->name !== 'Admin')
                                            <form action="{{ route('admin.rbac.destroy', $role) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce rôle ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Aucun rôle disponible.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white d-flex align-items-center justify-content-between">
                    <span class="fw-semibold"><i class="bi bi-shield-check me-2"></i>Permissions disponibles</span>
                    <span class="badge text-bg-light">{{ $permissions->count() }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-2" id="permissionsList">
                        @foreach($permissions as $perm)
                            <div class="col-6">
                                <div class="d-flex align-items-center border rounded py-1 px-2 small bg-light">
                                    <i class="bi bi-check2-circle text-success me-2"></i>
                                    <span class="text-truncate" title="{{ $perm->name }}">{{ $perm->name }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Filtre simple côté client pour les rôles
    document.getElementById('search-role')?.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#rolesTable tbody tr').forEach(tr => {
            const name = tr.querySelector('td')?.innerText?.toLowerCase() || '';
            tr.style.display = name.includes(q) ? '' : 'none';
        });
    });
</script>
@endpush
@endsection
