<!doctype html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Cahier de texte - Export</title>
    <style>
        body {
            font-family: DejaVu Sans, Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .meta {
            margin-bottom: 10px;
        }

        .item {
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid #ddd;
        }

        .titre {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 6px;
        }

        .small {
            font-size: 11px;
            color: #444;
        }

        .matiere {
            font-style: italic;
        }

        .devoirs {
            background: #f8f9fa;
            padding: 8px;
            border-radius: 4px;
        }

        ul.resources {
            margin: 0;
            padding-left: 18px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>{{ config('app.name', 'Gestion Scolarité') }}</h2>
        <div class="small">Cahier de texte — Export généré le {{ now()->format('d/m/Y') }}</div>
    </div>

    @if (isset($enseignant))
        <div class="meta small">Enseignant: {{ $enseignant->nom ?? ($enseignant->user->name ?? '') }}</div>
    @endif

    @foreach ($items as $entry)
        <div class="item">
            <div class="d-flex" style="justify-content: space-between;">
                <div class="titre">{{ $entry->titre }}</div>
                <div class="small">{{ $entry->date_seance?->format('d/m/Y') }}</div>
            </div>
            <div class="small matiere">Matière: {{ $entry->matiere?->nom ?? '-' }}</div>

            @if ($entry->contenu)
                <div style="margin-top:8px;">
                    {!! nl2br(e($entry->contenu)) !!}
                </div>
            @endif

            @if ($entry->devoirs)
                <div class="devoirs" style="margin-top:8px;">
                    <strong>Devoirs:</strong>
                    <div>{!! nl2br(e($entry->devoirs)) !!}</div>
                </div>
            @endif

            @if (!empty($entry->ressources) && is_array($entry->ressources))
                <div style="margin-top:8px;">
                    <strong>Ressources:</strong>
                    <ul class="resources">
                        @foreach ($entry->ressources as $r)
                            <li>{{ basename($r) }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endforeach

    <div style="margin-top:20px; font-size:11px; color:#666; text-align:center;">
        Export généré par {{ config('app.name', 'Gestion Scolarité') }}
    </div>
</body>

</html>
