<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class InterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $scores = ['Sangat Kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat Baik'];
        $rules = [
            'applicant_name' => ['required', 'string', 'max:255'],
            'target_position' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'interview_date' => ['required', 'date'],
            'additional_notes' => ['nullable', 'string'],
            'interview_suggestions' => ['nullable', 'string'],
            'recommendation_grade' => ['required', 'string', 'max:100'],
            'recommendation_position' => ['required', 'string', 'max:255'],
            'decision' => ['required', Rule::in(['Diterima', 'Ditolak'])],
            'location' => ['nullable', 'string', 'max:255'],
            'signature_date' => ['nullable', 'date'],
            'signer_name' => ['nullable', 'string', 'max:255'],
            'signature' => ['nullable', 'string'],
        ];

        $aspects = [
            'Penampilan Kesehatan Fisik', 'Kepercayaan Diri', 'Komunikasi', 'Sikap',
            'Motivasi Kerja', 'Pengetahuan & Keahlian',
            'Kemampuan Komputer (MS Word/Excel)', 'Keterampilan Bahasa Inggris',
            'Kesesuaian Minat dengan Kondisi Kerja', 'Safety',
        ];
        foreach ($aspects as $aspect) {
            $key = 'aspects.' . md5($aspect);
            $rules[$key . '.score'] = ['required', Rule::in($scores)];
            $rules[$key . '.notes'] = ['nullable', 'string'];
        }
        return $rules;
    }

    public function messages(): array
    {
        return [
            'applicant_name.required' => 'Nama pelamar wajib diisi.',
            'recommendation_grade.required' => 'Rekomendasi grade wajib diisi.',
            'recommendation_position.required' => 'Rekomendasi posisi wajib diisi.',
            'decision.required' => 'Keputusan interview wajib dipilih.',
        ];
    }
}
