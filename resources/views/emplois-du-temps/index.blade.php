@extends('layouts.app')

@section('title', 'Emplois du Temps')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Emplois du Temps</h1>
    <a href="{{ route('emplois-du-temps.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Nouveau Créneau
    </a>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3" id="filterForm">
            <div class="col-md-3">
                <select name="filiere_id" class="form-select" id="filiere_select">
                    <option value="">Toutes les filières</option>
                    @foreach($filieres as $filiere)
                        <option value="{{ $filiere->id }}" {{ request('filiere_id') == $filiere->id ? 'selected' : '' }}>
                            {{ $filiere->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="niveau_id" class="form-select" id="niveau_select">
                    <option value="">Tous les niveaux</option>
                    @foreach($niveaux as $niveau)
                        <option value="{{ $niveau->id }}" {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                            {{ $niveau->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-funnel me-2"></i>Filtrer
                </button>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn btn-danger" id="exportPdf" disabled>
                    <i class="bi bi-file-pdf me-2"></i>Export PDF
                </button>
            </div>
        </form>
        

        <div class="d-none">
        </form>
    </div>
</div>

<!-- Emplois du temps par filière/niveau -->
@forelse($emplois as $filiere => $niveaux)
    @foreach($niveaux as $niveau => $creneaux)
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $filiere }} - {{ $niveau }}</h5>
            @php
                $premierCreneau = $creneaux->first();
            @endphp
            <form action="{{ route('emplois-du-temps.destroy-niveau') }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <input type="hidden" name="filiere_id" value="{{ $premierCreneau->filiere_id }}">
                <input type="hidden" name="niveau_id" value="{{ $premierCreneau->niveau_id }}">
                <button type="submit" class="btn btn-sm btn-outline-light" onclick="return confirm('Supprimer tout l\'emploi du temps de {{ $filiere }} - {{ $niveau }}?')">
                    <i class="bi bi-trash"></i> Supprimer tout
                </button>
            </form>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="100">Horaire</th>
                            <th>Lundi</th>
                            <th>Mardi</th>
                            <th>Mercredi</th>
                            <th>Jeudi</th>
                            <th>Vendredi</th>
                            <th>Samedi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $horaires = $creneaux->groupBy(function($item) {
                                return $item->heure_debut->format('H:i') . '-' . $item->heure_fin->format('H:i');
                            });
                        @endphp
                        @foreach($horaires as $horaire => $creneauxHoraire)
                        <tr>
                            <td class="fw-bold text-center">{{ $horaire }}</td>
                            @foreach(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'] as $jour)
                                @php
                                    $creneau = $creneauxHoraire->where('jour_semaine', $jour)->first();
                                @endphp
                                <td class="text-center">
                                    @if($creneau)
                                        <div class="p-2 bg-light rounded d-flex flex-column align-items-center justify-content-center" style="min-height: 80px;">
                                            <strong>{{ $creneau->matiere->nom }}</strong><br>
                                            <small class="text-muted">{{ $creneau->enseignant->nom }} {{ $creneau->enseignant->prenom }}</small><br>
                                            @if($creneau->salle)
                                                <small class="badge bg-info">{{ $creneau->salle }}</small>
                                            @endif
                                            <div class="mt-1">
                                                <a href="{{ route('emplois-du-temps.edit', $creneau) }}" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endforeach
@empty
    <div class="card">
        <div class="card-body text-center">
            <i class="bi bi-calendar-x display-1 text-muted"></i>
            <h4 class="text-muted mt-3">Aucun emploi du temps configuré</h4>
        </div>
    </div>
@endforelse
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filiereSelect = document.getElementById('filiere_select');
    const niveauSelect = document.getElementById('niveau_select');
    const exportBtn = document.getElementById('exportPdf');
    
    function checkExportAvailability() {
        const filiereId = filiereSelect.value;
        const niveauId = niveauSelect.value;
        
        if (filiereId && niveauId) {
            exportBtn.disabled = false;
            
            exportBtn.onclick = function() {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("emplois-du-temps.export-pdf") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                const filiereInput = document.createElement('input');
                filiereInput.type = 'hidden';
                filiereInput.name = 'filiere_id';
                filiereInput.value = filiereId;
                
                const niveauInput = document.createElement('input');
                niveauInput.type = 'hidden';
                niveauInput.name = 'niveau_id';
                niveauInput.value = niveauId;
                
                form.appendChild(csrfToken);
                form.appendChild(filiereInput);
                form.appendChild(niveauInput);
                
                document.body.appendChild(form);
                form.submit();
                document.body.removeChild(form);
            };
        } else {
            exportBtn.disabled = true;
            exportBtn.onclick = null;
        }
    }
    
    filiereSelect.addEventListener('change', checkExportAvailability);
    niveauSelect.addEventListener('change', checkExportAvailability);
    
    // Vérifier au chargement de la page
    checkExportAvailability();
});
</script>
@endpush