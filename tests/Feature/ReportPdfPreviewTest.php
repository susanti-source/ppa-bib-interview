<?php

namespace Tests\Feature;

use App\Models\InterviewReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportPdfPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_action_opens_a_preview_for_the_selected_report(): void
    {
        $report = $this->createReport();

        $response = $this->actingAs(User::factory()->create())
            ->get(route('admin.reports.pdf', $report));

        $response->assertOk()
            ->assertViewIs('pdf.preview')
            ->assertViewHas('report', fn (InterviewReport $viewReport) => $viewReport->is($report))
            ->assertSee(route('admin.reports.pdf.inline', $report), false)
            ->assertSee(route('admin.reports.pdf.download', $report), false);
    }

    public function test_dashboard_and_report_list_pdf_actions_link_to_preview(): void
    {
        $report = $this->createReport();
        $this->actingAs(User::factory()->create());

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee(route('admin.reports.pdf', $report), false);

        $this->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee(route('admin.reports.pdf', $report), false);
    }

    public function test_inline_pdf_preview_and_download_have_different_dispositions(): void
    {
        $report = $this->createReport();
        $this->actingAs(User::factory()->create());

        $inline = $this->get(route('admin.reports.pdf.inline', $report));
        $inline->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('inline;', (string) $inline->headers->get('Content-Disposition'));

        $download = $this->get(route('admin.reports.pdf.download', $report));
        $download->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('attachment;', (string) $download->headers->get('Content-Disposition'));
    }

    private function createReport(): InterviewReport
    {
        $report = InterviewReport::create([
            'applicant_name' => 'Pelamar Uji',
            'target_position' => 'Operator',
            'department' => 'Produksi',
            'interview_date' => '2026-12-15',
            'additional_notes' => 'Catatan tambahan',
            'interview_suggestions' => 'Saran interview',
            'recommendation_grade' => 'III',
            'recommendation_position' => 'Operator',
            'decision' => 'Diterima',
            'location' => 'Tanah Bumbu',
            'signature_date' => '2026-12-15',
            'signer_name' => 'Penguji',
        ]);

        $report->assessments()->create([
            'aspect' => 'Komunikasi',
            'score' => 'Baik',
            'notes' => 'Jelas',
        ]);

        return $report;
    }
}
