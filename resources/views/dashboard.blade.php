@extends('layouts.app')
@section('title', 'Dashboard – System Plan Zajęć')
@section('breadcrumb', 'Dashboard')
@section('content')

<div class="page-title">Panel główny</div>
<div class="page-subtitle">System zarządzania planem zajęć</div>

<div class="row g-3 mt-1">

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(99,102,241,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-person-badge" style="color:#818cf8;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Moduł</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Wykładowcy</div>
                </div>
            </div>
            <a href="{{ route('wykladowcy.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(16,185,129,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-journal-bookmark" style="color:#34d399;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Moduł</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Kierunki</div>
                </div>
            </div>
            <a href="{{ route('kierunki.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(245,158,11,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-people" style="color:#fbbf24;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Moduł</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Grupy</div>
                </div>
            </div>
            <a href="{{ route('grupy.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(239,68,68,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-door-open" style="color:#f87171;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Moduł</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Sale</div>
                </div>
            </div>
            <a href="{{ route('sale.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(168,85,247,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-calendar2-range" style="color:#c084fc;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Moduł</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Semestry</div>
                </div>
            </div>
            <a href="{{ route('semestry.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(14,165,233,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-grid-3x3-gap" style="color:#38bdf8;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Moduł</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Przedmioty</div>
                </div>
            </div>
            <a href="{{ route('przedmioty.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(245,158,11,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-exclamation-triangle" style="color:#fbbf24;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Narzędzie</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Konflikty w planie</div>
                </div>
            </div>
            <a href="{{ route('konflikty.index') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

    <div class="col-md-4">
        <div class="dark-card h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div style="width:42px;height:42px;background:rgba(16,185,129,.18);border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi bi-bar-chart-line" style="color:#34d399;font-size:1.2rem;"></i>
                </div>
                <div>
                    <div style="font-size:.75rem;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Raport</div>
                    <div style="font-size:1rem;font-weight:700;color:#f1f5f9;">Obciążenie wykładowców</div>
                </div>
            </div>
            <a href="{{ route('raporty.obciazenie') }}" class="btn btn-primary mt-auto">Przejdź <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>

</div>
@endsection