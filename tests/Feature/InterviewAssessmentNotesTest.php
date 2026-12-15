<?php

namespace Tests\Feature;

use App\Models\InterviewReport;
use App\Models\User;
use App\Support\InterviewCriteria;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InterviewAssessmentNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_safety_indicators_keep_independent_scores_and_notes_when_saved_and_edited(): void
    {
        $payload = $this->validReportPayload();
        $this->post(route('interview.store'), $payload)->assertRedirect();

        $report = InterviewReport::query()
            ->where('applicant_name', $payload['applicant_name'])
            ->firstOrFail();

        $this->assertDatabaseCount('interview_assessments', count(InterviewCriteria::ASPECTS));
        $safetyIndicators = [
            'Safety - Pengetahuan Keselamatan Kerja' => ['Kurang', 'Catatan Safety - Pengetahuan Keselamatan Kerja awal'],
            'Safety - Pemahaman Bahaya' => ['Cukup', 'Catatan Safety - Pemahaman Bahaya awal'],
            'Safety - Safety Talk/P5M' => ['Sangat Baik', 'Catatan Safety - Safety Talk/P5M awal'],
        ];
        foreach ($safetyIndicators as $aspect => [$score, $notes]) {
            $this->assertDatabaseHas('interview_assessments', [
                'interview_report_id' => $report->id,
                'aspect' => $aspect,
                'score' => $score,
                'notes' => $notes,
            ]);
        }

        $this->actingAs(User::factory()->create())
            ->get(route('admin.reports.show', $report))
            ->assertOk()
            ->assertSee('Catatan Safety - Pengetahuan Keselamatan Kerja awal')
            ->assertSee('Catatan Safety - Pemahaman Bahaya awal')
            ->assertSee('Catatan Safety - Safety Talk/P5M awal');

        $payload['aspects'][md5('Safety - Pengetahuan Keselamatan Kerja')] = [
            'score' => 'Sangat Kurang',
            'notes' => 'Catatan Safety pengetahuan diperbarui',
        ];
        $payload['aspects'][md5('Safety - Pemahaman Bahaya')] = [
            'score' => 'Baik',
            'notes' => 'Catatan Safety bahaya diperbarui',
        ];
        $payload['aspects'][md5('Safety - Safety Talk/P5M')] = [
            'score' => 'Cukup',
            'notes' => 'Catatan Safety P5M diperbarui',
        ];
        $this->put(route('admin.reports.update', $report), $payload)->assertRedirect();

        foreach ([
            'Safety - Pengetahuan Keselamatan Kerja' => ['Sangat Kurang', 'Catatan Safety pengetahuan diperbarui'],
            'Safety - Pemahaman Bahaya' => ['Baik', 'Catatan Safety bahaya diperbarui'],
            'Safety - Safety Talk/P5M' => ['Cukup', 'Catatan Safety P5M diperbarui'],
        ] as $aspect => [$score, $notes]) {
            $this->assertDatabaseHas('interview_assessments', [
                'interview_report_id' => $report->id,
                'aspect' => $aspect,
                'score' => $score,
                'notes' => $notes,
            ]);
        }

        $report->refresh()->load('assessments');
        $this->get(route('admin.reports.show', $report))
            ->assertOk()
            ->assertSee('Catatan Safety pengetahuan diperbarui')
            ->assertSee('Catatan Safety bahaya diperbarui')
            ->assertSee('Catatan Safety P5M diperbarui');

        $pdfHtml = view('pdf.report', compact('report'))->render();
        $this->assertStringContainsString('Catatan Safety pengetahuan diperbarui', $pdfHtml);
        $this->assertStringContainsString('Catatan Safety bahaya diperbarui', $pdfHtml);
        $this->assertStringContainsString('Catatan Safety P5M diperbarui', $pdfHtml);
        $this->assertStringContainsString('Catatan Kepercayaan Diri', $pdfHtml);
    }

    public function test_all_assessments_have_independent_score_radios_and_notes_inputs(): void
    {
        $response = $this->get(route('interview.create'))->assertOk();

        foreach (array_keys(InterviewCriteria::ASPECTS) as $aspect) {
            $response->assertSee('name="aspects[' . md5($aspect) . '][notes]"', false);
            $scoreInput = 'name="aspects[' . md5($aspect) . '][score]"';
            $this->assertSame(5, substr_count($response->getContent(), $scoreInput));
        }
    }

    public function test_uploaded_jpg_signature_can_be_replaced_by_a_digital_signature_and_renders_in_reports(): void
    {
        Storage::fake('public');
        $payload = $this->validReportPayload();
        $payload['signature_upload'] = UploadedFile::fake()->createWithContent(
            'signature.jpg',
            file_get_contents(public_path('images/dashboard-mining.jpeg'))
        );

        $this->post(route('interview.store'), $payload)->assertRedirect();
        $report = InterviewReport::query()->where('applicant_name', $payload['applicant_name'])->firstOrFail();
        $jpgPath = $report->signature_path;
        $this->assertStringEndsWith('.jpg', $jpgPath);
        Storage::disk('public')->assertExists($jpgPath);

        $admin = User::factory()->create();
        $this->actingAs($admin)
            ->get(route('admin.reports.show', $report))
            ->assertOk()
            ->assertSee(asset('storage/' . $jpgPath), false);
        $this->get(route('admin.reports.edit', $report))
            ->assertOk()
            ->assertSee(asset('storage/' . $jpgPath), false);
        $this->assertStringContainsString(
            Storage::disk('public')->path($jpgPath),
            view('pdf.report', compact('report'))->render()
        );
        $this->get(route('admin.reports.pdf.inline', $report))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');

        $payload = $this->validReportPayload();
        $png = file_get_contents(public_path('images/logo-ppa.png'));
        $payload['signature'] = 'data:image/png;base64,' . base64_encode($png);
        $this->put(route('admin.reports.update', $report), $payload)->assertRedirect();

        $report->refresh();
        $this->assertNotSame($jpgPath, $report->signature_path);
        $this->assertStringEndsWith('.png', $report->signature_path);
        Storage::disk('public')->assertMissing($jpgPath);
        Storage::disk('public')->assertExists($report->signature_path);
        $this->get(route('admin.reports.show', $report))
            ->assertOk()
            ->assertSee(asset('storage/' . $report->signature_path), false);
        $this->assertStringContainsString(
            Storage::disk('public')->path($report->signature_path),
            view('pdf.report', compact('report'))->render()
        );
        $this->get(route('admin.reports.pdf.inline', $report))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_migration_preserves_legacy_safety_score_and_does_not_invent_new_ratings(): void
    {
        $report = InterviewReport::create([
            'applicant_name' => 'Pelamar Data Lama',
            'target_position' => 'Operator',
            'department' => 'Produksi',
            'interview_date' => '2026-12-15',
            'recommendation_grade' => 'III',
            'recommendation_position' => 'Operator',
            'decision' => 'Diterima',
        ]);
        DB::table('interview_assessments')->insert([
            'interview_report_id' => $report->id,
            'aspect' => 'Safety',
            'score' => 'Baik',
            'notes' => 'Catatan lama tetap',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $migration = require database_path('migrations/2026_12_15_000000_split_safety_assessments_and_allow_signature_images.php');
        $migration->up();

        $this->assertDatabaseHas('interview_assessments', [
            'interview_report_id' => $report->id,
            'aspect' => 'Safety - Pengetahuan Keselamatan Kerja',
            'score' => 'Baik',
            'notes' => 'Catatan lama tetap',
        ]);
        foreach (['Safety - Pemahaman Bahaya', 'Safety - Safety Talk/P5M'] as $aspect) {
            $this->assertDatabaseHas('interview_assessments', [
                'interview_report_id' => $report->id,
                'aspect' => $aspect,
                'score' => null,
                'notes' => null,
            ]);
        }

        $migration->down();
        $this->assertDatabaseHas('interview_assessments', [
            'interview_report_id' => $report->id,
            'aspect' => 'Safety',
            'score' => 'Baik',
            'notes' => 'Catatan lama tetap',
        ]);
    }

    public function test_signature_images_are_limited_to_two_megabytes(): void
    {
        $payload = $this->validReportPayload();
        $payload['signature_upload'] = UploadedFile::fake()->createWithContent(
            'too-large.jpg',
            file_get_contents(public_path('images/dashboard-mining.jpeg')) . str_repeat(' ', 2 * 1024 * 1024)
        );

        $this->from(route('interview.create'))
            ->post(route('interview.store'), $payload)
            ->assertSessionHasErrors('signature_upload');

        $this->assertDatabaseCount('interview_reports', 0);
    }

    public function test_invalid_digital_signature_data_is_rejected(): void
    {
        $payload = $this->validReportPayload();
        $payload['signature'] = 'data:image/png;base64,not-an-image';

        $this->from(route('interview.create'))
            ->post(route('interview.store'), $payload)
            ->assertSessionHasErrors('signature');

        $this->assertDatabaseCount('interview_reports', 0);
    }

    private function validReportPayload(): array
    {
        $aspects = [];
        foreach (array_keys(InterviewCriteria::ASPECTS) as $aspect) {
            $isSafety = str_starts_with($aspect, 'Safety - ');
            $aspects[md5($aspect)] = [
                'score' => match ($aspect) {
                    'Safety - Pengetahuan Keselamatan Kerja' => 'Kurang',
                    'Safety - Pemahaman Bahaya' => 'Cukup',
                    'Safety - Safety Talk/P5M' => 'Sangat Baik',
                    default => 'Baik',
                },
                'notes' => $isSafety
                    ? 'Catatan ' . $aspect . ' awal'
                    : 'Catatan ' . $aspect,
            ];
        }

        return [
            'applicant_name' => 'Pelamar Catatan Uji',
            'target_position' => 'Operator',
            'department' => 'Produksi',
            'interview_date' => '2026-12-15',
            'additional_notes' => 'Keterangan tambahan',
            'interview_suggestions' => 'Catatan interview umum',
            'recommendation_grade' => 'III',
            'recommendation_position' => 'Operator',
            'decision' => 'Diterima',
            'location' => 'Tanah Bumbu',
            'signature_date' => '2026-12-15',
            'signer_name' => 'Penguji',
            'aspects' => $aspects,
        ];
    }
}
