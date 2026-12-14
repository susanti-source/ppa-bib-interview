<?php

namespace App\Http\Controllers;

use App\Models\InterviewReport;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportPdfController extends Controller
{
    public function download(InterviewReport $report)
    {
        $report->load('assessments');
        $pdf = Pdf::loadView('pdf.report', compact('report'))->setPaper('a4', 'portrait');
        $name = preg_replace('/[^A-Za-z0-9]+/', '_', $report->applicant_name);
        $date = $report->interview_date->format('Y-m-d');
        return $pdf->download("Laporan_Interview_{$name}_{$date}.pdf");
    }
}
