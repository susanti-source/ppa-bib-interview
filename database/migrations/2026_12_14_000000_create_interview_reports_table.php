<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_reports', function (Blueprint $table) {
            $table->id();
            $table->string('applicant_name');
            $table->string('target_position');
            $table->string('department');
            $table->date('interview_date');
            $table->text('additional_notes')->nullable();
            $table->text('interview_suggestions')->nullable();
            $table->string('recommendation_grade');
            $table->string('recommendation_position');
            $table->enum('decision', ['Diterima', 'Ditolak']);
            $table->string('location')->nullable();
            $table->date('signature_date')->nullable();
            $table->string('signer_name')->nullable();
            $table->string('signature_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('interview_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_report_id')->constrained()->cascadeOnDelete();
            $table->string('aspect');
            $table->enum('score', ['Sangat Kurang', 'Kurang', 'Cukup', 'Baik', 'Sangat Baik']);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['interview_report_id', 'aspect']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_assessments');
        Schema::dropIfExists('interview_reports');
    }
};
