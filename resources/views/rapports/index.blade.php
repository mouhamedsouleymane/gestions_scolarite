@extends('layouts.app')

@section('title', 'Rapports')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-dark fw-bold">Rapports</h1>
</div>

<div class="row g-4">
    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body p-4 text-center">
                <div class="bg-white rounded-3 p-3 mx-auto mb-3" style="width: fit-content;">
                    <i class="bi bi-people fs-4 text-primary"></i>
                </div>
                <h5 class="text-white mb-3">Rapport Inscriptions</h5>
                <a href="{{ route('rapports.inscriptions') }}" class="btn btn-light btn-sm me-2">
                    <i class="bi bi-eye me-1"></i>Voir
                </a>
                <a href="{{ route('rapports.inscriptions', ['export' => 1]) }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body p-4 text-center">
                <div class="bg-white rounded-3 p-3 mx-auto mb-3" style="width: fit-content;">
                    <i class="bi bi-clipboard-data fs-4 text-danger"></i>
                </div>
                <h5 class="text-white mb-3">Rapport Bulletins</h5>
                <a href="{{ route('rapports.bulletins') }}" class="btn btn-light btn-sm me-2">
                    <i class="bi bi-eye me-1"></i>Voir
                </a>
                <a href="{{ route('rapports.bulletins', ['export' => 1]) }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body p-4 text-center">
                <div class="bg-white rounded-3 p-3 mx-auto mb-3" style="width: fit-content;">
                    <i class="bi bi-cash-coin fs-4 text-info"></i>
                </div>
                <h5 class="text-white mb-3">Rapport Paiements</h5>
                <a href="{{ route('rapports.paiements') }}" class="btn btn-light btn-sm me-2">
                    <i class="bi bi-eye me-1"></i>Voir
                </a>
                <a href="{{ route('rapports.paiements', ['export' => 1]) }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body p-4 text-center">
                <div class="bg-white rounded-3 p-3 mx-auto mb-3" style="width: fit-content;">
                    <i class="bi bi-person-workspace fs-4 text-warning"></i>
                </div>
                <h5 class="text-white mb-3">Rapport Enseignants</h5>
                <a href="{{ route('rapports.enseignants') }}" class="btn btn-light btn-sm me-2">
                    <i class="bi bi-eye me-1"></i>Voir
                </a>
                <a href="{{ route('rapports.enseignants', ['export' => 1]) }}" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-file-pdf me-1"></i>PDF
                </a>
            </div>
        </div>
    </div>
</div>
@endsection