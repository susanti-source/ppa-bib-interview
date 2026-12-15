<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('interview_assessments', function (Blueprint $table) {
            $table->enum('score', ['Sangat Kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat Baik'])
                ->nullable()
                ->change();
        });

        DB::table('interview_assessments')
            ->where('aspect', 'Safety')
            ->orderBy('id')
            ->get()
            ->each(function (object $assessment): void {
                DB::table('interview_assessments')
                    ->where('id', $assessment->id)
                    ->update(['aspect' => 'Safety - Pengetahuan Keselamatan Kerja']);

                $timestamp = $assessment->created_at;
                DB::table('interview_assessments')->insert([
                    [
                        'interview_report_id' => $assessment->interview_report_id,
                        'aspect' => 'Safety - Pemahaman Bahaya',
                        'score' => null,
                        'notes' => null,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                    [
                        'interview_report_id' => $assessment->interview_report_id,
                        'aspect' => 'Safety - Safety Talk/P5M',
                        'score' => null,
                        'notes' => null,
                        'created_at' => $timestamp,
                        'updated_at' => $timestamp,
                    ],
                ]);
            });
    }

    public function down(): void
    {
        $newIndicators = ['Safety - Pemahaman Bahaya', 'Safety - Safety Talk/P5M'];
        $hasNewRatings = DB::table('interview_assessments')
            ->whereIn('aspect', $newIndicators)
            ->where(function ($query) {
                $query->whereNotNull('score')->orWhereNotNull('notes');
            })
            ->exists();

        if ($hasNewRatings) {
            throw new \LogicException('Safety indicator ratings exist and cannot be safely rolled back.');
        }

        DB::table('interview_assessments')->whereIn('aspect', $newIndicators)->delete();
        DB::table('interview_assessments')
            ->where('aspect', 'Safety - Pengetahuan Keselamatan Kerja')
            ->update(['aspect' => 'Safety']);

        Schema::table('interview_assessments', function (Blueprint $table) {
            $table->enum('score', ['Sangat Kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat Baik'])
                ->nullable(false)
                ->change();
        });
    }
};
