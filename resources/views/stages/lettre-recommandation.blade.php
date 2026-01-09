<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lettre Administrative - Demande de Stage</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            font-family: 'Arial', serif;
            font-size: 11pt;
            line-height: 1.4;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .letterhead {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .institution-name {
            font-size: 14pt;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 3px;
        }

        .institution-details {
            font-size: 9pt;
            margin-bottom: 2px;
        }

        .reference {
            text-align: left;
            margin: 15px 0;
            font-weight: bold;
            font-size: 10pt;
        }

        .date-place {
            text-align: right;
            margin: 15px 0;
            font-style: italic;
            font-size: 10pt;
        }

        .recipient {
            margin: 15px 0;
            font-weight: bold;
            font-size: 10pt;
        }

        .object {
            margin: 15px 0;
            font-weight: bold;
            text-decoration: underline;
            font-size: 11pt;
        }

        .content {
            text-align: justify;
            margin: 15px 0;
        }

        .content p {
            margin-bottom: 12px;
        }

        .signature-block {
            margin-top: 30px;
            text-align: right;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 150px;
            margin: 20px 0 5px auto;
        }

        .copy-to {
            margin-top: 25px;
            font-size: 9pt;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="letterhead">
        <div class="institution-name">République du Niger</div>
        <div class="institution-details">Ministère de l'Enseignement Supérieur</div>
        <div class="institution-details"><strong>Institut Supérieur d'Enseignement TEchnologique</strong></div>
        <div class="institution-details">123 Avenue de l'Éducation, Niamey</div>
        <div class="institution-details">Tél: +227 21 38 45 44 | Email: iset@universite.ne</div>
    </div>

    <div class="reference">
        N° {{ str_pad($stage->id, 4, '0', STR_PAD_LEFT) }}/ISGS/DIR/{{ now()->format('Y') }}
    </div>

    <div class="date-place">
        Niamey, le {{ now()->format('d/m/Y') }}
    </div>

    <div class="recipient">
        <strong>À</strong><br>
        Monsieur le Directeur Général<br>
        {{ $stage->institution_accueil }}
    </div>

    <div class="object">
        <strong>OBJET :</strong> Lettre de recommandation de stage de fin de cycle
    </div>

    <div class="content">
        <p>Monsieur le Directeur Général,</p>

        <p>J'ai l'honneur de vous recommander vivement notre étudiant
            <strong>{{ $stage->inscription?->nom_complet ?? 'Étudiant inconnu' }}</strong>, matricule
            <strong>{{ $stage->inscription?->matricule ?? '-' }}</strong> inscrit en
            <strong>{{ $stage->inscription?->filiere?->nom ?? 'Non définie' }}</strong> niveau
            <strong>{{ $stage->inscription?->niveau?->nom ?? 'Non défini' }}</strong> pour l'année académique
            <strong>{{ $stage->anneeAcademique?->annee ?? 'Non définie' }}</strong>, pour effectuer son stage de fin de
            cycle au sein de votre prestigieuse institution.
        </p>

        <p>Cet étudiant, qui sera encadré par <strong>{{ $stage->enseignant?->nom_complet ?? 'Non défini' }}</strong>
            @if ($stage->date_debut && $stage->date_fin)
                du
                <strong>{{ $stage->date_debut->format('d/m/Y') }}</strong> au
                <strong>{{ $stage->date_fin->format('d/m/Y') }}</strong>
            @endif, a démontré tout au long de sa formation des qualités exceptionnelles
            d'assiduité, de sérieux et de compétence technique.
        </p>

        <p>Nous sommes convaincus que ses compétences académiques et son professionnalisme seront un atout précieux pour
            votre équipe. Il saura s'intégrer parfaitement dans votre environnement de travail et contribuer
            efficacement aux activités qui lui seront confiées.</p>

        <p>En vous remerciant par avance de l'accueil que vous réserverez à notre étudiant, je vous prie d'agréer,
            Monsieur le Directeur Général, l'expression de ma parfaite considération.</p>
    </div>

    <div class="signature-block">
        <p><strong>Le Directeur de l'Institut</strong></p>
        <div class="signature-line"></div><br>
        <p><strong>Dr. SALISSOU Abou</strong></p>
    </div>
</body>

</html>
