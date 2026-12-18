<?php

namespace Database\Factories;

use App\Models\Report;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'protocol'     => strtoupper(Str::random(8)),
            'category'     => 'furto',
            'content'      => 'Texto de denúncia com mais de vinte caracteres para validar o cenário.',
            'city'         => null,
            'neighborhood' => null,
            'status'       => 'recebido',
        ];
    }

    public function encaminhado(): static
    {
        return $this->state(['status' => 'encaminhado']);
    }

    public function concluido(): static
    {
        return $this->state(['status' => 'concluido']);
    }
}