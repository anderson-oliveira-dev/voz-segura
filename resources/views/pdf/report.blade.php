<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>Comprovante — Voz Segura</title>
    <style>
        @page { margin: 40px; }
        body { font-family: DejaVu Sans, sans-serif; color: #333; font-size: 14px; }
        .header { text-align: center; padding-bottom: 20px; border-bottom: 3px solid #0d6efd; }
        .header h1 { margin: 0; font-size: 24px; color: #0d6efd; }
        .header p { margin: 4px 0 0; color: #666; font-size: 13px; }
        .protocol-box { margin: 30px 0; padding: 20px; background: #f8f9fa; border: 2px dashed #0d6efd; text-align: center; }
        .protocol-label { font-size: 12px; color: #666; text-transform: uppercase; letter-spacing: 1px; }
        .protocol-code { font-size: 36px; font-weight: bold; letter-spacing: 4px; color: #0d6efd; margin: 8px 0; }
        .info-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .info-table th { text-align: left; padding: 8px 0; color: #666; font-weight: normal; width: 40%; font-size: 12px; text-transform: uppercase; }
        .info-table td { padding: 8px 0; font-size: 14px; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; color: #fff; }
        .badge-recebido { background: #6c757d; }
        .badge-encaminhado { background: #ffc107; color: #000; }
        .badge-concluido { background: #198754; }
        .notice { margin-top: 30px; padding: 15px; background: #fff3cd; border-left: 4px solid #ffc107; font-size: 12px; color: #664d03; }
        .footer { margin-top: 40px; padding-top: 15px; border-top: 1px solid #dee2e6; text-align: center; font-size: 11px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Voz Segura</h1>
        <p>Comprovante de denúncia anônima</p>
    </div>

    <div class="protocol-box">
        <div class="protocol-label">Protocolo</div>
        <div class="protocol-code">{{ $report->protocol }}</div>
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

    <div class="notice">
        <strong>Importante:</strong> Guarde este protocolo. Ele é a única forma de acompanhar
        o andamento da sua denúncia. Acesse
        <strong>{{ rtrim(config('app.url'), '/') }}/consultar</strong>
        e informe o código acima.
    </div>

    <div class="footer">
        Nenhum IP ou cookie de sessão foi registrado. Este documento foi gerado automaticamente.
    </div>
</body>
</html>