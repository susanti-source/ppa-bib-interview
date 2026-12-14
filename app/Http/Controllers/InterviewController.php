<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterviewRequest;
use App\Models\InterviewReport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class InterviewController extends Controller
{
    public const ASPECTS = [
        'Penampilan Kesehatan Fisik', 'Kepercayaan Diri', 'Komunikasi', 'Sikap',
        'Motivasi Kerja', 'Pengetahuan & Keahlian',
        'Kemampuan Komputer (MS Word/Excel)', 'Keterampilan Bahasa Inggris',
        'Kesesuaian Minat dengan Kondisi Kerja', 'Safety',
    ];

    public function create()
    {
        return view('public.form', ['aspects' => self::ASPECTS]);
    }

    public function store(InterviewRequest $request)
    {
        $validated = $request->validated();
        $report = DB::transaction(function () use ($validated) {
            $signaturePath = null;
            if (!empty($validated['signature'])) {
                $signaturePath = $this->saveSignature($validated['signature']);
            }
            $report = InterviewReport::create([
                ...collect($validated)->except(['signature', 'aspects'])->all(),
                'signature_path' => $signaturePath,
                'created_by' => auth()->id(),
            ]);
            foreach (self::ASPECTS as $aspect) {
                $assessment = $validated['aspects'][md5($aspect)] ?? null;
                $report->assessments()->create([
                    'aspect' => $aspect,
                    'score' => $assessment['score'],
                    'notes' => $assessment['notes'] ?? null,
                ]);
            }
            return $report;
        });
        return redirect()->route('interview.success', $report)->with('success', 'Laporan hasil interview berhasil disimpan.');
    }

    public function success(InterviewReport $interview)
    {
        return view('public.success', compact('interview'));
    }

    private function saveSignature(string $base64): string
    {
        $data = preg_replace('/^data:image\/\w+;base64,/', '', $base64);
        $binary = base64_decode($data);
        abort_if($binary === false, 422, 'Tanda tangan tidak valid.');
        $path = 'signatures/' . uniqid('signature_', true) . '.png';
        Storage::disk('public')->put($path, $binary);
        return $path;
    }
}
