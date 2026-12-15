<?php

namespace App\Models;

use App\Support\InterviewCriteria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewAssessment extends Model
{
    protected $fillable = ['interview_report_id', 'aspect', 'score', 'notes'];

    public function getDisplayAspectAttribute(): string
    {
        return InterviewCriteria::ASPECTS[$this->aspect]['label'] ?? $this->aspect;
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(InterviewReport::class, 'interview_report_id');
    }
}
