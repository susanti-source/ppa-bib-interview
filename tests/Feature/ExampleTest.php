<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/interview');
    }

    public function test_public_interview_form_and_admin_login_work(): void
    {
        $this->get('/interview')->assertOk();
        $this->get('/dashboard')->assertRedirect('/login');

        $user = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => bcrypt('password123'),
        ]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
    }

    public function test_interview_report_can_be_stored(): void
    {
        $aspects = [
            'Penampilan Kesehatan Fisik', 'Kepercayaan Diri', 'Komunikasi', 'Sikap',
            'Motivasi Kerja', 'Pengetahuan & Keahlian',
            'Kemampuan Komputer (MS Word/Excel)', 'Keterampilan Bahasa Inggris',
            'Kesesuaian Minat dengan Kondisi Kerja',
            'Safety - Pengetahuan Keselamatan Kerja', 'Safety - Pemahaman Bahaya',
            'Safety - Safety Talk/P5M',
        ];
        $assessment = [];
        foreach ($aspects as $aspect) {
            $assessment[md5($aspect)] = ['score' => 'Baik', 'notes' => 'Memenuhi'];
        }

        $response = $this->post('/interview', [
            'applicant_name' => 'Pelamar Uji',
            'target_position' => 'Operator',
            'department' => 'Produksi',
            'interview_date' => '2026-12-14',
            'additional_notes' => 'Baik',
            'interview_suggestions' => 'Dapat dipertimbangkan',
            'recommendation_grade' => 'III',
            'recommendation_position' => 'Operator',
            'decision' => 'Diterima',
            'location' => 'Tanah Bumbu',
            'signature_date' => '2026-12-14',
            'signer_name' => 'Penguji',
            'aspects' => $assessment,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('interview_reports', ['applicant_name' => 'Pelamar Uji']);
        $this->assertDatabaseCount('interview_assessments', 12);
    }
}
