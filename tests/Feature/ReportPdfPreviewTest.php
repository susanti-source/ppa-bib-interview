<?php

namespace Tests\Feature;

use App\Models\InterviewReport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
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

    public function test_pdf_preview_and_download_render_short_and_long_interview_notes(): void
    {
        $report = $this->createReport();
        $this->actingAs(User::factory()->create());

        foreach ([
            'OKE BAIK',
            'Mengetahui terkait Safety Talk/P5M dan pernah mengikutinya, mampu memberikan contoh materi Safety Talk/P5M. ' . str_repeat('Catatan tambahan untuk memastikan teks membungkus secara wajar. ', 5),
        ] as $note) {
            $report->update(['interview_suggestions' => $note]);

            $preview = $this->get(route('admin.reports.pdf.inline', $report));
            $preview->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $preview->getContent());

            $download = $this->get(route('admin.reports.pdf.download', $report));
            $download->assertOk()->assertHeader('Content-Type', 'application/pdf');
            $this->assertStringStartsWith('%PDF', $download->getContent());
        }
    }

    public function test_pdf_signature_block_uses_location_localized_date_and_stacked_order(): void
    {
        $report = $this->createReport();
        Storage::fake('public');
        $signaturePath = 'signatures/digital/pdf-test.png';
        Storage::disk('public')->put($signaturePath, file_get_contents(public_path('images/logo-ppa.png')));
        $report->update(['signature_path' => $signaturePath]);
        $html = view('pdf.report', compact('report'))->render();

        $datePosition = strpos($html, 'Tanah Bumbu, 15 Desember 2026');
        $imageWrapPosition = strpos($html, 'signature-image-wrap', $datePosition);
        $imagePosition = strpos($html, '<img class="signature-image"', $imageWrapPosition);
        $namePosition = strpos($html, 'Penguji</div>', $imageWrapPosition);

        $this->assertNotFalse($datePosition);
        $this->assertNotFalse($imageWrapPosition);
        $this->assertNotFalse($imagePosition);
        $this->assertNotFalse($namePosition);
        $this->assertLessThan($imagePosition, $datePosition);
        $this->assertLessThan($namePosition, $imagePosition);
        $this->assertStringNotContainsString('TTD', $html);
        $this->assertStringContainsString('.signature-image-wrap { width: 48mm; height: 14mm;', $html);
        $this->assertStringContainsString('.signature-name { width: 48mm;', $html);
    }

    public function test_pdf_remarks_follow_the_original_single_note_layout(): void
    {
        $report = $this->createReport();
        $html = view('pdf.report', compact('report'))->render();
        $normalizedHtml = preg_replace('/\s+/', ' ', $html);

        $this->assertStringContainsString('KETERANGAN TAMBAHAN &amp; SARAN', $html);
        $this->assertStringContainsString('Catatan Interview</td>', $html);
        $this->assertStringContainsString('<td class="colon" style="width:3mm">:</td>', $html);
        $this->assertSame(3, substr_count($html, '<td class="colon" style="width:3mm">:</td>'));
        $this->assertStringContainsString('<col style="width:31mm"><col style="width:3mm"><col style="width:160mm">', $html);
        $this->assertStringContainsString('<tr><td colspan="3" class="continuation-line"></td></tr>', $normalizedHtml);
        $this->assertStringContainsString('Catatan Interview</td> <td class="colon" style="width:3mm">:</td> <td class="content" style="width:160mm">Saran interview', $normalizedHtml);
        $this->assertStringContainsString('Rekomendasi Grade</td> <td class="colon" style="width:3mm">:</td> <td class="content" style="width:160mm">III', $normalizedHtml);
        $this->assertStringContainsString('Rekomendasi Posisi</td> <td class="colon" style="width:3mm">:</td> <td class="content" style="width:160mm">Operator', $normalizedHtml);
        $this->assertStringContainsString('.remarks .content { width: 160mm; padding-right: 0; padding-left: 0; text-align: left; }', $html);
        $this->assertStringNotContainsString('Keterangan Tambahan</td>', $html);
        $this->assertStringNotContainsString('Catatan tambahan', $html);
        $this->assertStringNotContainsString('(Wajib diisi)', $html);
        $this->assertStringContainsString('Diterima', $html);
        $this->assertStringContainsString('Ditolak', $html);
        $this->assertStringContainsString('font-size: 6pt; line-height: 1.2;', $html);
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
