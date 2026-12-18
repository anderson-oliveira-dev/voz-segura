<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public const CATEGORIES = [
        'violencia_domestica',
        'furto',
        'roubo',
        'trafico',
        'outros',
    ];

    public function categories(): JsonResponse
    {
        return response()->json(['categories' => self::CATEGORIES]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'category'     => ['required', 'string', Rule::in(self::CATEGORIES)],
            'content'      => ['required', 'string', 'min:20', 'max:2000'],
            'city'         => ['nullable', 'string', 'max:100'],
            'neighborhood' => ['nullable', 'string', 'max:100'],
        ]);

        $report = Report::create($data);

        return response()->json([
            'protocol' => $report->protocol,
            'status'   => $report->status,
        ], 201);
    }

    public function show(Report $report): JsonResponse
    {
        return response()->json([
            'protocol'   => $report->protocol,
            'category'   => $report->category,
            'status'     => $report->status,
            'city'       => $report->city,
            'neighborhood' => $report->neighborhood,
            'created_at' => $report->created_at,
            'updated_at' => $report->updated_at,
        ]);
    }

    public function pdf(Report $report): \Illuminate\Http\Response
    {
        $pdf = Pdf::loadView('pdf.report', [
            'report' => $report,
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

        return $pdf->stream("voz-segura-{$report->protocol}.pdf");
    }
}