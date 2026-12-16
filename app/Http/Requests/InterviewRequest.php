<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Support\InterviewCriteria;

class InterviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'applicant_name' => ['required', 'string', 'max:255'],
            'target_position' => ['required', 'string', 'max:255'],
            'department' => ['required', 'string', 'max:255'],
            'interview_date' => ['required', 'date'],
            'interview_suggestions' => ['nullable', 'string'],
            'recommendation_grade' => ['required', 'string', 'max:100'],
            'recommendation_position' => ['required', 'string', 'max:255'],
            'decision' => ['required', Rule::in(['Diterima', 'Ditolak'])],
            'location' => ['nullable', 'string', 'max:255'],
            'signature_date' => ['nullable', 'date'],
            'signer_name' => ['nullable', 'string', 'max:255'],
            'signature' => ['nullable', 'string', 'max:2800000'],
            'signature_source' => ['nullable', Rule::in(['digital', 'uploaded'])],
            'signature_upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'remove_signature' => ['sometimes', 'boolean'],
        ];

        foreach (array_keys(InterviewCriteria::ASPECTS) as $aspect) {
            $key = 'aspects.' . md5($aspect);
            $rules[$key . '.score'] = ['required', Rule::in(InterviewCriteria::SCORES)];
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
