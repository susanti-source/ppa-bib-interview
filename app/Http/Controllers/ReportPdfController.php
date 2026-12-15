<?php

namespace App\Http\Controllers;

use App\Models\InterviewReport;
use Barryvdh\DomPDF\PDF as DomPdfDocument;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportPdfController extends Controller
{
    public function preview(InterviewReport $report)
    {
        return view('pdf.preview', compact('report'));
    }

    public function inline(InterviewReport $report)
    {
        return $this->createPdf($report)->stream($this->filename($report));
    }

    public function download(InterviewReport $report)
    {
        return $this->createPdf($report)->download($this->filename($report));
    }

    private function createPdf(InterviewReport $report): DomPdfDocument
    {
        $report->load('assessments');
        return Pdf::loadView('pdf.report', compact('report'))->setPaper('a4', 'portrait');
    }

    private function filename(InterviewReport $report): string
    {
        $name = preg_replace('/[^A-Za-z0-9]+/', '_', $report->applicant_name);
        $date = $report->interview_date->format('Y-m-d');

        return "Laporan_Interview_{$name}_{$date}.pdf";
    }
}
