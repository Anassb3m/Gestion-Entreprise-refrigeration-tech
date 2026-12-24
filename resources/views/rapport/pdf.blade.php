<html>
<head>
    <meta charset="utf-8">
    <title>Rapport d'Intervention PDF</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            background: #f4f6fa;
            color: #222;
            margin: 0;
            padding: 0;
        }
        .pdf-container {
            max-width: 800px;
            margin: 30px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 32px 40px 32px 40px;
        }
        .header {
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 12px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-title {
            font-size: 2rem;
            font-weight: bold;
            color: #0d6efd;
        }
        .rapport-id {
            font-size: 1.1rem;
            color: #888;
        }
        .section {
            margin-bottom: 22px;
        }
        .label {
            font-weight: bold;
            color: #0d6efd;
            min-width: 120px;
            display: inline-block;
        }
        .value {
            color: #222;
        }
        .badge-tech {
            background: #0dcaf0;
            color: #fff;
            border-radius: 6px;
            padding: 2px 10px;
            font-size: 0.95rem;
            margin-right: 4px;
        }
        .photo {
            max-width: 320px;
            border-radius: 8px;
            margin-top: 10px;
            border: 1px solid #eee;
        }
        .footer {
            border-top: 1px solid #eee;
            margin-top: 32px;
            padding-top: 12px;
            color: #888;
            font-size: 0.95rem;
            text-align: right;
        }
        .table-section {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .table-section th, .table-section td {
            border: 1px solid #e3e3e3;
            padding: 8px 12px;
            font-size: 1rem;
        }
        .table-section th {
            background: #f0f4fa;
            color: #0d6efd;
        }
    </style>
</head>
<body>
    <div class="pdf-container">
        <div class="header">
            <div class="header-title">Rapport d'Intervention</div>
            <div class="rapport-id">#{{ $rapport->id }}</div>
        </div>
        <div class="section">
            <span class="label">Client :</span> <span class="value">{{ $rapport->client->nom ?? '' }}</span><br>
            @if($rapport->workOrder)
                <span class="label">Intervention :</span> <span class="value">{{ $rapport->workOrder->reference }} — {{ $rapport->workOrder->title }}</span><br>
            @endif
            <span class="label">Date début :</span> <span class="value">{{ $rapport->start_date ? $rapport->start_date->format('Y-m-d H:i') : '' }}</span><br>
            <span class="label">Heure fin :</span> <span class="value">{{ $rapport->end_time }}</span><br>
            <span class="label">Techniciens :</span>
            @foreach($rapport->technicians as $tech)
                <span class="badge-tech">{{ $tech->nom }}</span>
            @endforeach
            <br>
            <span class="label">Motif :</span> <span class="value">{{ $rapport->reason }}</span><br>
            <span class="label">Composants :</span>
            <span class="value">
                @if($rapport->components)
                    {{ implode(', ', $rapport->components) }}
                @endif
            </span>
        </div>
        <div class="section">
            <span class="label">Rapport de travail :</span><br>
            <div class="value">{{ $rapport->work_report }}</div>
        </div>
        <div class="section">
            <span class="label">Fournitures :</span><br>
            <div class="value">{{ $rapport->materials }}</div>
        </div>
        <div class="section">
            <span class="label">Recommandations :</span><br>
            <div class="value">{{ $rapport->recommendations }}</div>
        </div>
        <div class="section">
            <span class="label">Créé par :</span> <span class="value">{{ $rapport->creatorUser->username ?? $rapport->creator->nom ?? '' }}</span>
        </div>
        @if($photoDataUri)
            <div class="section">
                <span class="label">Photo :</span><br>
                <img src="{{ $photoDataUri }}" class="photo">
            </div>
        @endif
        @if($rapport->acknowledged_by)
            <p>Visite confirmée par {{ $rapport->acknowledged_by }}</p>
        @endif
        <div class="footer">
            Généré le {{ now()->format('d/m/Y H:i') }} - {{ auth()->user()->organization->name }}
        </div>
    </div>
</body>
</html>
