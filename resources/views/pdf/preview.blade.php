@extends('layouts.admin')
@section('title','Preview PDF - PPA BIB Interview')
@section('content-class','pdf-preview-content')
@section('content')
<div class="pdf-preview-toolbar d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <div>
        <h1 class="h5 fw-bold mb-1">Preview Laporan Interview</h1>
        <p class="text-muted mb-0">{{ $report->applicant_name }}</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary" onclick="if (window.history.length > 1) { window.history.back(); return false; }"><i class="bi bi-arrow-left"></i> Kembali</a>
        <a href="{{ route('admin.reports.pdf.download', $report) }}" class="btn btn-primary-ppa"><i class="bi bi-download"></i> Download PDF</a>
    </div>
</div>
<iframe class="pdf-preview-frame" src="{{ route('admin.reports.pdf.inline', $report) }}" title="Preview PDF laporan interview {{ $report->applicant_name }}"></iframe>
@endsection
