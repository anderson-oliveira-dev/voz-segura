<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Denúncia {{ $report->protocol }} — Voz Segura</title>
    <style>
        @page { margin: 40px; }
        body { font-family: DejaVu Sans, sans-serif; color: #333; font-size: 13px; }
        .header { padding-bottom: 15px; border-bottom: 3px solid #0d6efd; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 20px; color: #0d6efd; }
        .header p { margin: 4px 0 0; color: #666; font-size: 12px; }
        .admin-tag { display: inline-block; margin-top: 8px; padding: 3px 8px;
            background: #dc3545; color: #fff; font-size: 10px; font-weight: bold;
            text-transform: uppercase; border-radius: 3px; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table th { text-align: left; padding: 6px 0; color: #666; font-weight: normal;
            width: 30%; font-size: 11px; text-transform: uppercase; }
        .info-table td { padding: 6px 0; font-size: 13px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 3px;
            font-size: 11px; font-weight: bold; color: #fff; }
        .badge-recebido { background: #6c757d; }
        .badge-encaminhado { background: #ffc107; color: #000; }
        .badge-concluido { background: #198754; }
        .content-box { margin-top: 20px; padding: 15px; background: #f8f9fa;
            border-left: 4px solid #0d6efd; }
        .content-label { font-size: 11px; color: #666; text-transform: uppercase;
            letter-spacing: 1px; margin-bottom: 8px; }
        .content-text { white-space: pre-wrap; line-height: 1.5; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Voz Segura — Denúncia</h1>
        <p>Protocolo: <strong>{{ $report->protocol }}</strong></p>
        <div class="admin-tag">Uso administrativo</div>
    </div>

    <table class="info-table">
        <tr>
            <th>Categoria</th>
            <td>{{ $categoryLabels[$report->category] ?? $report->category }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                <span class="badge badge-{{ $report->status }}">
                    {{ $statusLabels[$report->status] ?? $report->status }}
                </span>
            </td>
        </tr>
        @if($report->city || $report->neighborhood)
        <tr>
            <th>Local</th>
            <td>{{ collect([$report->neighborhood, $report->city])->filter()->join(', ') }}</td>
        </tr>
        @endif
        <tr>
            <th>Enviada em</th>
            <td>{{ $report->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <th>Atualizada em</th>
            <td>{{ $report->updated_at->format('d/m/Y H:i') }}</td>
        </tr>
    </table>

    <div class="content-box">
        <div class="content-label">Descrição da denúncia</div>
        <div class="content-text">{{ $report->content }}</div>
    </div>
</body>
</html>