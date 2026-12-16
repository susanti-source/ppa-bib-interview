<?php

namespace App\Http\Controllers;

use App\Http\Requests\InterviewRequest;
use App\Models\InterviewReport;
use App\Support\InterviewCriteria;
use App\Support\SignatureImage;
use Illuminate\Support\Facades\DB;

class InterviewController extends Controller
{
    public function create()
    {
        return view('public.form', [
            'aspects' => InterviewCriteria::ASPECTS,
            'scores' => InterviewCriteria::SCORES,
        ]);
    }

    public function store(InterviewRequest $request)
    {
        $validated = $request->validated();
        $report = DB::transaction(function () use ($validated) {
            $signaturePath = $this->signaturePath($validated);
            $report = InterviewReport::create([
                ...collect($validated)->except(['signature', 'signature_source', 'signature_upload', 'remove_signature', 'aspects'])->all(),
                'signature_path' => $signaturePath,
                'created_by' => auth()->id(),
            ]);
            foreach (array_keys(InterviewCriteria::ASPECTS) as $aspect) {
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

    private function signaturePath(array $validated): ?string
    {
        $signature = new SignatureImage;
        if (isset($validated['signature_upload'])) {
            return $signature->storeUploaded($validated['signature_upload']);
        }

        return ! empty($validated['signature'])
            ? $signature->storeDataUrl($validated['signature'], $validated['signature_source'] ?? 'digital')
            : null;
    }
}
