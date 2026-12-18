<?php

namespace Tests\Feature;

use App\Models\Report;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'voz-segura.admin_user'     => 'admin',
            'voz-segura.admin_password' => 'secret-test',
        ]);
    }

    public function test_admin_reports_requires_authentication(): void
    {
        $response = $this->getJson('/api/admin/reports');

        $response->assertUnauthorized();
    }

    public function test_admin_reports_rejects_wrong_password(): void
    {
        $response = $this->withBasicAuth('admin', 'errada')
            ->getJson('/api/admin/reports');

        $response->assertUnauthorized();
    }

    public function test_admin_reports_rejects_unknown_user(): void
    {
        $response = $this->withBasicAuth('outro', 'secret-test')
            ->getJson('/api/admin/reports');

        $response->assertUnauthorized();
    }

    public function test_json_401_does_not_include_www_authenticate_header(): void
    {
        $response = $this->getJson('/api/admin/reports');

        $response->assertUnauthorized();
        $response->assertHeaderMissing('WWW-Authenticate');
    }

    public function test_non_json_401_includes_www_authenticate_header(): void
    {
        $response = $this->withHeaders(['Accept' => 'text/html'])
            ->get('/api/admin/reports');

        $response->assertUnauthorized();
        $response->assertHeader('WWW-Authenticate');
    }

    public function test_admin_can_list_reports_with_valid_credentials(): void
    {
        Report::factory()->count(3)->create();

        $response = $this->withBasicAuth('admin', 'secret-test')
            ->getJson('/api/admin/reports');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'protocol', 'category', 'content',
                        'city', 'neighborhood', 'status',
                        'created_at', 'updated_at',
                    ],
                ],
                'current_page', 'last_page', 'total', 'per_page',
            ])
            ->assertJsonPath('total', 3);
    }

    public function test_admin_listing_includes_content_for_details_modal(): void
    {
        $report = Report::factory()->create([
            'content' => 'Texto que precisa aparecer no modal de detalhes.',
        ]);

        $response = $this->withBasicAuth('admin', 'secret-test')
            ->getJson('/api/admin/reports');

        $response->assertOk()
            ->assertJsonPath('data.0.content', $report->content);
    }

    public function test_admin_listing_paginates(): void
    {
        Report::factory()->count(25)->create();

        $response = $this->withBasicAuth('admin', 'secret-test')
            ->getJson('/api/admin/reports?per_page=10');

        $response->assertOk()
            ->assertJsonPath('per_page', 10)
            ->assertJsonPath('total', 25)
            ->assertJsonCount(10, 'data');
    }

    public function test_admin_can_update_report_status(): void
    {
        $report = Report::factory()->create(['status' => 'recebido']);

        $response = $this->withBasicAuth('admin', 'secret-test')
            ->patchJson("/api/admin/reports/{$report->protocol}/status", [
                'status' => 'encaminhado',
            ]);

        $response->assertOk()
            ->assertJsonPath('protocol', $report->protocol)
            ->assertJsonPath('status', 'encaminhado');

        $this->assertDatabaseHas('reports', [
            'protocol' => $report->protocol,
            'status'   => 'encaminhado',
        ]);
    }

    public function test_admin_update_status_requires_authentication(): void
    {
        $report = Report::factory()->create();

        $response = $this->patchJson("/api/admin/reports/{$report->protocol}/status", [
            'status' => 'concluido',
        ]);

        $response->assertUnauthorized();

        $this->assertDatabaseHas('reports', [
            'protocol' => $report->protocol,
            'status'   => 'recebido',
        ]);
    }

    public function test_admin_update_status_validates_value(): void
    {
        $report = Report::factory()->create();

        $response = $this->withBasicAuth('admin', 'secret-test')
            ->patchJson("/api/admin/reports/{$report->protocol}/status", [
                'status' => 'invalido',
            ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['status']);
    }

    public function test_admin_update_status_returns_404_for_unknown_protocol(): void
    {
        $response = $this->withBasicAuth('admin', 'secret-test')
            ->patchJson('/api/admin/reports/NAOEXISTE/status', [
                'status' => 'concluido',
            ]);

        $response->assertNotFound();
    }
}