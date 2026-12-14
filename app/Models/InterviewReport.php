<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'applicant_name', 'target_position', 'department', 'interview_date',
        'additional_notes', 'interview_suggestions', 'recommendation_grade',
        'recommendation_position', 'decision', 'location', 'signature_date',
        'signer_name', 'signature_path', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'interview_date' => 'date',
            'signature_date' => 'date',
        ];
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(InterviewAssessment::class);
    }
}
