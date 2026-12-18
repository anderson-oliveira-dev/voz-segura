<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportApiTest extends TestCase
{
    use RefreshDatabase;

    private const PAYLOAD = [
        'category' => 'furto',
        'content'  => 'Texto de denúncia com mais de vinte caracteres para passar na validação.',
    ];

    public function test_categories_endpoint_returns_list(): void
    {
        $response = $this->getJson('/api/categories');

        $response->assertOk()
            ->assertJsonStructure(['categories'])
            ->assertJsonPath('categories', [
                'violencia_domestica',
                'furto',
                'roubo',
                'trafico',
                'outros',
            ]);
    }

    public function test_create_report_returns_protocol_and_status_recebido(): void
    {
        $response = $this->postJson('/api/reports', self::PAYLOAD);

        $response->assertCreated()
            ->assertJsonStructure(['protocol', 'status'])
            ->assertJsonPath('status', 'recebido');

        $protocol = $response->json('protocol');
        $this->assertMatchesRegularExpression('/^[A-Z0-9]{8}$/', $protocol);
    }

    public function test_report_is_persisted_with_status_recebido(): void
    {
        $response = $this->postJson('/api/reports', self::PAYLOAD);

        $protocol = $response->json('protocol');

        $this->assertDatabaseHas('reports', [
            'protocol' => $protocol,
            'status'   => 'recebido',
        ]);
    }

    public function test_create_report_requires_category_and_content(): void
    {
        $response = $this->postJson('/api/reports', []);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['category', 'content']);
    }

    public function test_create_report_validates_content_min_length(): void
    {
        $response = $this->postJson('/api/reports', [
            'category' => 'furto',
            'content'  => 'curto',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['content']);
    }

    public function test_create_report_validates_content_max_length(): void
    {
        $response = $this->postJson('/api/reports', [
            'category' => 'furto',
            'content'  => str_repeat('a', 2001),
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['content']);
    }

    public function test_create_report_validates_category_in_list(): void
    {
        $response = $this->postJson('/api/reports', [
            'category' => 'invalida',
            'content'  => self::PAYLOAD['content'],
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['category']);
    }

    public function test_create_report_accepts_optional_city_and_neighborhood(): void
    {
        $response = $this->postJson('/api/reports', [
            ...self::PAYLOAD,
            'city'         => 'São Paulo',
            'neighborhood' => 'Centro',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('reports', [
            'protocol'     => $response->json('protocol'),
            'city'         => 'São Paulo',
            'neighborhood' => 'Centro',
        ]);
    }

    public function test_create_report_does_not_set_any_cookie(): void
    {
        $response = $this->postJson('/api/reports', self::PAYLOAD);

        $response->assertCreated();
        $response->assertHeaderMissing('Set-Cookie');
    }

    public function test_show_report_by_protocol(): void
    {
        $report = Report::factory()->create();

        $response = $this->getJson("/api/reports/{$report->protocol}");

        $response->assertOk()
            ->assertJsonPath('protocol', $report->protocol)
            ->assertJsonPath('status', $report->status);
    }

    public function test_show_report_does_not_expose_content(): void
    {
        $report = Report::factory()->create();

        $response = $this->getJson("/api/reports/{$report->protocol}");

        $response->assertOk();
        $this->assertArrayNotHasKey('content', $response->json());
    }

    public function test_show_report_returns_404_for_unknown_protocol(): void
    {
        $response = $this->getJson('/api/reports/NAOEXISTE');

        $response->assertNotFound();
    }

    public function test_show_report_does_not_set_any_cookie(): void
    {
        $report = Report::factory()->create();

        $response = $this->getJson("/api/reports/{$report->protocol}");

        $response->assertOk();
        $response->assertHeaderMissing('Set-Cookie');
    }
}