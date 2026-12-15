@extends('layouts.admin')
@section('title','Detail Laporan Interview')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><div><h1 class="h3 fw-bold mb-1">Detail Laporan Interview</h1><p class="text-muted mb-0">{{ $report->applicant_name }}</p></div><div class="d-flex gap-2"><a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Kembali</a><a href="{{ route('admin.reports.edit',$report) }}" class="btn btn-light border"><i class="bi bi-pencil"></i> Edit</a><a href="{{ route('admin.reports.pdf.download',$report) }}" class="btn btn-primary-ppa"><i class="bi bi-file-earmark-pdf"></i> Download PDF</a></div></div>
<div class="card-ppa p-4">
    <div class="border-bottom pb-3 mb-3 d-flex justify-content-between"><div><small class="text-muted d-block">LAPORAN HASIL INTERVIEW</small><strong>PPA-BIB-F-HCG-01C</strong></div><span class="{{ $report->decision=='Diterima'?'badge-accepted':'badge-rejected' }}">{{ $report->decision }}</span></div>
    <div class="row g-3 mb-4">
        <div class="col-md-3"><small class="text-muted">Nama Pelamar</small><div class="fw-semibold">{{ $report->applicant_name }}</div></div><div class="col-md-3"><small class="text-muted">Target Posisi</small><div class="fw-semibold">{{ $report->target_position }}</div></div><div class="col-md-3"><small class="text-muted">Department</small><div class="fw-semibold">{{ $report->department }}</div></div><div class="col-md-3"><small class="text-muted">Tanggal Interview</small><div class="fw-semibold">{{ $report->interview_date->format('d/m/Y') }}</div></div>
    </div>
    <div class="table-responsive mb-4"><table class="table table-ppa"><thead><tr><th>Aspek</th><th>Nilai</th><th>Catatan</th></tr></thead><tbody>@foreach($report->assessments as $assessment)<tr><td class="fw-semibold">{{ $assessment->display_aspect }}</td><td>{{ $assessment->score ?: '-' }}</td><td>{{ $assessment->notes ?: '-' }}</td></tr>@endforeach</tbody></table></div>
    <div class="row g-4">
        <div class="col-md-6"><small class="text-muted">Keterangan Tambahan</small><div class="border rounded p-3 mt-1">{{ $report->additional_notes ?: '-' }}</div></div><div class="col-md-6"><small class="text-muted">Catatan Interview</small><div class="border rounded p-3 mt-1">{{ $report->interview_suggestions ?: '-' }}</div></div>
        <div class="col-md-4"><small class="text-muted">Rekomendasi Grade</small><div class="fw-semibold">{{ $report->recommendation_grade }}</div></div><div class="col-md-4"><small class="text-muted">Rekomendasi Posisi</small><div class="fw-semibold">{{ $report->recommendation_position }}</div></div><div class="col-md-4"><small class="text-muted">Lokasi / Tanggal</small><div class="fw-semibold">{{ $report->location ?: '-' }} / {{ optional($report->signature_date)->format('d/m/Y') ?: '-' }}</div></div>
        <div class="col-md-12"><small class="text-muted">Nama Penanda Tangan</small><div class="fw-semibold">{{ $report->signer_name ?: '-' }}</div>@if($report->signature_path)<div class="mt-2 border rounded d-inline-block p-2 bg-white"><img src="{{ asset('storage/'.$report->signature_path) }}" class="signature-preview-image" alt="Tanda tangan"></div>@endif</div>
    </div>
</div>
@endsection
