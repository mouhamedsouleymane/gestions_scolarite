@extends('layouts.app')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h4 mb-0">Éditer le rôle</h1>
            <small class="text-muted">Modifiez le nom du rôle et ses permissions associées.</small>
        </div>
        <div>
            <a href="{{ route('admin.rbac.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Retour</a>
        </div>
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

    <form method="POST" action="{{ route('admin.rbac.update', $role) }}">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white">
                        <span class="fw-semibold"><i class="bi bi-person-badge me-2"></i>Informations du rôle</span>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Nom du rôle</label>
                            <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control" required {{ $role->name === 'Admin' ? 'readonly' : '' }}>
                            @if($role->name === 'Admin')
                                <small class="text-muted">Le nom du rôle Admin est protégé.</small>
                            @endif
                        </div>
                        <div class="alert alert-info small" role="alert">
                            <i class="bi bi-info-circle me-1"></i> Astuce: utilisez la recherche à droite pour filtrer les permissions.
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>Enregistrer</button>
                            <a href="{{ route('admin.rbac.index') }}" class="btn btn-light">Annuler</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card shadow-sm border-0 h-100">
                    <div class="card-header bg-white d-flex align-items-center justify-content-between">
                        <span class="fw-semibold"><i class="bi bi-shield-check me-2"></i>Permissions</span>
                        <div class="d-flex align-items-center gap-2">
                            <div class="input-group input-group-sm" style="max-width: 280px;">
                                <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                                <input type="text" id="search-perm" class="form-control" placeholder="Rechercher une permission...">
                            </div>
                            <div class="btn-group btn-group-sm" role="group">
                                <button class="btn btn-outline-secondary" type="button" id="checkAll">Tout cocher</button>
                                <button class="btn btn-outline-secondary" type="button" id="uncheckAll">Tout décocher</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-2" id="permContainer">
                            @foreach($permissions as $perm)
                                <div class="col-md-6 perm-item">
                                    <label class="d-flex align-items-center border rounded py-2 px-3 gap-2">
                                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" class="form-check-input" {{ in_array($perm->name, $rolePermissions) ? 'checked' : '' }}>
                                        <span class="small text-truncate" title="{{ $perm->name }}">{{ $perm->name }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@push('scripts')
<script>
    // Recherche côté client
    document.getElementById('search-perm')?.addEventListener('input', function () {
        const q = this.value.toLowerCase();
        document.querySelectorAll('#permContainer .perm-item').forEach(el => {
            const label = el.innerText.toLowerCase();
            el.style.display = label.includes(q) ? '' : 'none';
        });
    });
    // Tout cocher / décocher
    document.getElementById('checkAll')?.addEventListener('click', function () {
        document.querySelectorAll("#permContainer input[type='checkbox']").forEach(cb => cb.checked = true);
    });
    document.getElementById('uncheckAll')?.addEventListener('click', function () {
        document.querySelectorAll("#permContainer input[type='checkbox']").forEach(cb => cb.checked = false);
    });
</script>
@endpush
@endsection
