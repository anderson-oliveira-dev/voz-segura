<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminReportController extends Controller
{
    public const STATUSES = ['recebido', 'encaminhado', 'concluido'];

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 20);
        $perPage = max(1, min($perPage, 100)); // limita entre 1 e 100

        $reports = Report::query()
            ->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json($reports);
    }

    public function updateStatus(Request $request, Report $report): JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        $report->update(['status' => $data['status']]);

        return response()->json([
            'protocol' => $report->protocol,
            'status'   => $report->status,
            'updated_at' => $report->updated_at,
        ]);
    }

    public function pdf(Report $report): \Illuminate\Http\Response
    {
        $pdf = Pdf::loadView('pdf.admin-report', [
            'report'         => $report,
            'categoryLabels' => [
                'violencia_domestica' => 'Violência doméstica',
                'furto'               => 'Furto',
                'roubo'               => 'Roubo',
                'trafico'             => 'Tráfico',
                'outros'              => 'Outros',
            ],
            'statusLabels' => [
                'recebido'    => 'Recebido',
                'encaminhado' => 'Encaminhado',
                'concluido'   => 'Concluído',
            ],
        ]);

        return $pdf->stream("denuncia-{$report->protocol}.pdf");
    }
}