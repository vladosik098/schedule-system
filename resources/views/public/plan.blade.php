<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Plan Zajęć – Widok Studenta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', system-ui, sans-serif;
            background-color: #0f172a;
            color: #e2e8f0;
            min-height: 100vh;
        }
        .public-navbar {
            background-color: #0b1120;
            border-bottom: 1px solid #1e293b;
            padding: 1rem 0;
        }
        .brand-badge {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, #6366f1, #818cf8);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.1rem;
        }
        .dark-card {
            background-color: #1e293b;
            border: 1px solid #293548;
            border-radius: 12px;
            padding: 1.25rem;
        }
        .form-control, .form-select {
            background-color: #0f172a !important;
            border: 1px solid #334155 !important;
            color: #e2e8f0 !important;
            border-radius: 8px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.18) !important;
        }
        .form-label {
            color: #94a3b8;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .day-header {
            background-color: #162032;
            border-bottom: 1px solid #293548;
            padding: 0.75rem 1.25rem;
            font-weight: 700;
            color: #a5b4fc;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .lesson-row {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #293548;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .lesson-row:last-child {
            border-bottom: none;
        }
        .lesson-row:hover {
            background-color: rgba(99, 102, 241, 0.05);
        }
        .time-pill {
            background-color: rgba(99, 102, 241, 0.15);
            color: #a5b4fc;
            padding: 0.35rem 0.7rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            font-variant-numeric: tabular-nums;
            white-space: nowrap;
        }
    </style>
</head>
<body>

<header class="public-navbar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="brand-badge"><i class="bi bi-calendar3"></i></div>
            <div>
                <div style="font-weight:700;font-size:1.05rem;color:#f1f5f9;">Plan Zajęć dla Studentów</div>
                <div style="font-size:0.78rem;color:#64748b;">Publiczny podgląd harmonogramu</div>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            @if($aktywnySemestr)
                <span class="badge" style="background:rgba(99,102,241,.2);border:1px solid #4f46e5;color:#c7d2fe;padding:0.45rem 0.8rem;border-radius:20px;">
                    <i class="bi bi-calendar2-check me-1"></i> {{ $aktywnySemestr->nazwa }}
                </span>
            @endif
            <a href="{{ route('dashboard') }}" class="btn btn-sm" style="background:#1e293b;border:1px solid #334155;color:#94a3b8;">
                <i class="bi bi-shield-lock"></i> Panel admina
            </a>
        </div>
    </div>
</header>

<main class="container py-4">

    <div class="dark-card mb-4">
        <form method="GET" action="{{ route('public.plan') }}">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-3">
                    <label class="form-label">Kierunek</label>
                    <select name="kierunek_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Wszystkie kierunki</option>
                        @foreach($kierunki as $k)
                            <option value="{{ $k->id }}" {{ $wybranyKierunekId == $k->id ? 'selected' : '' }}>
                                {{ $k->nazwa }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Grupa dziekańska</label>
                    <select name="grupa_id" class="form-select" onchange="this.form.submit()">
                        <option value="">— Wybierz grupę —</option>
                        @foreach($grupy as $g)
                            <option value="{{ $g->id }}" {{ $wybranaGrupaId == $g->id ? 'selected' : '' }}>
                                {{ $g->nazwa }} {{ $g->kierunek ? '(' . $g->kierunek->nazwa . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <label class="form-label">Semestr</label>
                    <select name="semestr_id" class="form-select" onchange="this.form.submit()">
                        <option value="all" {{ $wybranySemestrId === 'all' ? 'selected' : '' }}>Wszystkie semestry</option>
                        @foreach($semestry as $sem)
                            <option value="{{ $sem->id }}" {{ $wybranySemestrId == $sem->id ? 'selected' : '' }}>
                                {{ $sem->nazwa }} {{ $sem->czy_aktywny ? '★' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-2">
                    <label class="form-label">Dzień</label>
                    <select name="dzien" class="form-select" onchange="this.form.submit()">
                        <option value="">Cały tydzień</option>
                        @foreach(['Poniedziałek', 'Wtorek', 'Środa', 'Czwartek', 'Piątek'] as $dz)
                            <option value="{{ $dz }}" {{ $wybranyDzien === $dz ? 'selected' : '' }}>{{ $dz }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-1 d-grid">
                    <a href="{{ route('public.plan') }}" class="btn btn-secondary" title="Wyczyść filtry">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    @if(!$wybranaGrupaId && !$wybranyKierunekId)
        <div class="dark-card text-center py-5">
            <i class="bi bi-mortarboard fs-1 d-block mb-3" style="color:#818cf8;"></i>
            <h5 style="color:#f1f5f9;">Wybierz swoją grupę lub kierunek</h5>
            <p class="mb-0" style="color:#94a3b8;">Skorzystaj z filtrów powyżej, aby zobaczyć aktualny plan zajęć.</p>
        </div>
    @else
        @if($wybranaGrupa)
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h4 class="mb-0" style="color:#f1f5f9;font-weight:700;">
                        Grupa: {{ $wybranaGrupa->nazwa }}
                    </h4>
                    <div style="color:#94a3b8;font-size:0.85rem;">
                        {{ $wybranaGrupa->kierunek ? $wybranaGrupa->kierunek->nazwa : '' }}
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('grupy.plan.export-pdf', ['id' => $wybranaGrupa->id, 'semestr_id' => $wybranySemestrId]) }}"
                       class="btn btn-danger btn-sm">
                        <i class="bi bi-file-earmark-pdf"></i> Pobierz PDF
                    </a>
                    <a href="{{ route('grupy.plan.export-ics', ['id' => $wybranaGrupa->id, 'semestr_id' => $wybranySemestrId]) }}"
                       class="btn btn-info btn-sm text-white">
                        <i class="bi bi-calendar-plus"></i> Pobierz (.ics)
                    </a>
                </div>
            </div>
        @endif

        @forelse($zajeciaWgDni as $dzien => $lista)
            <div class="dark-card p-0 mb-3" style="overflow:hidden;">
                <div class="day-header">
                    <span><i class="bi bi-calendar-day me-2"></i>{{ $dzien }}</span>
                    <span class="badge" style="background:#334155;color:#cbd5e1;">{{ $lista->count() }}</span>
                </div>
                @foreach($lista as $z)
                    <div class="lesson-row">
                        <div class="d-flex align-items-center gap-3 flex-wrap">
                            <div class="time-pill">
                                {{ \Carbon\Carbon::parse($z->od)->format('H:i') }} – {{ \Carbon\Carbon::parse($z->do)->format('H:i') }}
                            </div>
                            <div>
                                <div style="font-weight:600;color:#f1f5f9;">
                                    <span style="{{ $z->status === 'Odwołane' ? 'text-decoration:line-through;color:#64748b;' : '' }}">{{ $z->nazwa }}</span>
                                    <span class="badge ms-1" style="background:rgba(99,102,241,.2);color:#a5b4fc;font-size:.72rem;">{{ $z->typ }}</span>
                                    @if($z->status === 'Odwołane')
                                        <span class="badge ms-1" style="background:rgba(239,68,68,.2);color:#f87171;">Odwołane</span>
                                    @elseif($z->status === 'Zastępstwo')
                                        <span class="badge ms-1" style="background:rgba(245,158,11,.2);color:#fbbf24;">Zastępstwo</span>
                                    @endif
                                </div>
                                <div style="font-size:0.82rem;color:#94a3b8;margin-top:2px;">
                                    <i class="bi bi-person me-1"></i>
                                    @if($z->status === 'Zastępstwo' && $z->zastepca)
                                        <span style="color:#fbbf24;">{{ $z->zastepca->imie }} {{ $z->zastepca->nazwisko }}</span>
                                        <span style="color:#64748b;">(zastępstwo za {{ $z->wykladowca ? $z->wykladowca->imie . ' ' . $z->wykladowca->nazwisko : '' }})</span>
                                    @else
                                        {{ $z->wykladowca ? $z->wykladowca->imie . ' ' . $z->wykladowca->nazwisko : '—' }}
                                    @endif
                                    @if(!$wybranaGrupaId && $z->grupa)
                                        • <i class="bi bi-people ms-1 me-1"></i>{{ $z->grupa->nazwa }}
                                    @endif
                                </div>
                                @if($z->uwagi)
                                    <div style="font-size:0.78rem;color:#cbd5e1;margin-top:2px;">
                                        <i class="bi bi-info-circle me-1"></i>{{ $z->uwagi }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge" style="background:#0f172a;border:1px solid #334155;color:#cbd5e1;padding:0.4rem 0.7rem;font-size:0.8rem;">
                                <i class="bi bi-door-open me-1" style="color:#38bdf8;"></i>
                                Sala {{ $z->sala ? $z->sala->nazwa : '—' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="dark-card text-center py-5" style="color:#94a3b8;">
                <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                Brak zaplanowanych zajęć dla wybranych kryteriów.
            </div>
        @endforelse
    @endif

</main>

</body>
</html>
