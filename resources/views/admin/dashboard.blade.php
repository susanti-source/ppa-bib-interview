@extends('layouts.admin')
@section('title','Dashboard - PPA BIB Interview')
@section('content-class','dashboard-background')
@section('content')
<div class="d-flex justify-content-between align-items-end mb-4">
    <div><p class="text-muted mb-1">Selamat datang kembali,</p><h1 class="h3 fw-bold mb-0">{{ auth()->user()->name }}</h1></div>
    <div class="text-muted d-none d-md-block">{{ now()->translatedFormat('l, d F Y') }}</div>
</div>
<div class="row g-3 mb-4">
    @foreach([['Total Interview',$statistics['total'],'bi-people-fill'],['Interview Hari Ini',$statistics['today'],'bi-calendar-check'],['Diterima',$statistics['accepted'],'bi-check-circle-fill'],['Ditolak',$statistics['rejected'],'bi-x-circle-fill']] as $card)
    <div class="col-sm-6 col-xl-3"><div class="card-ppa stat-card"><div class="stat-icon"><i class="bi {{ $card[2] }}"></i></div><div><small>{{ $card[0] }}</small><strong>{{ $card[1] }}</strong></div></div></div>
    @endforeach
</div>
<section class="card-ppa p-3 p-md-4">
    <div class="d-flex justify-content-between align-items-center mb-3"><div><h2 class="h5 fw-bold mb-1">Laporan Interview Terbaru</h2><p class="text-muted mb-0">Daftar hasil interview yang baru dibuat</p></div><a href="{{ route('admin.reports.index') }}" class="btn btn-primary-ppa">Lihat Semua</a></div>
    @if($latestReports->isEmpty())
        <div class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted"></i><h3 class="h6 mt-3">Belum ada laporan interview</h3><p class="text-muted mb-0">Laporan baru yang dikirim melalui form akan muncul di sini.</p></div>
    @else
    <div class="table-responsive"><table class="table table-ppa mb-0"><thead><tr><th>No.</th><th>Nama Pelamar</th><th>Target Posisi</th><th>Department</th><th>Tanggal</th><th>Keputusan</th><th>Aksi</th></tr></thead><tbody>
        @foreach($latestReports as $i=>$report)<tr><td>{{ $i+1 }}</td><td class="fw-semibold">{{ $report->applicant_name }}</td><td>{{ $report->target_position }}</td><td>{{ $report->department }}</td><td>{{ $report->interview_date->format('d/m/Y') }}</td><td><span class="{{ $report->decision=='Diterima'?'badge-accepted':'badge-rejected' }}">{{ $report->decision }}</span></td><td><a href="{{ route('admin.reports.show',$report) }}" class="action-btn" title="Lihat detail"><i class="bi bi-eye"></i></a><a href="{{ route('admin.reports.pdf',$report) }}" class="action-btn pdf" title="Preview PDF"><i class="bi bi-file-earmark-pdf"></i></a></td></tr>@endforeach
    </tbody></table></div>
    @endif
</section>
@endsection
