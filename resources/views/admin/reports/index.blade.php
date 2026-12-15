@extends('layouts.admin')
@section('title','Laporan Hasil Interview')
@section('content-class','reports-page')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4"><div><h1 class="h3 fw-bold mb-1">Laporan Hasil Interview</h1><p class="text-muted mb-0">Kelola seluruh laporan hasil interview</p></div><a href="{{ route('interview.create') }}" class="btn btn-primary-ppa"><i class="bi bi-plus-lg"></i> Form Baru</a></div>
<div class="card-ppa p-3 mb-3">
<form method="GET" class="row g-2">
    <div class="col-lg-3"><input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama atau posisi"></div>
    <div class="col-lg-2"><select name="department" class="form-select"><option value="">Semua Department</option>@foreach($departments as $department)<option value="{{ $department }}" {{ request('department')==$department?'selected':'' }}>{{ $department }}</option>@endforeach</select></div>
    <div class="col-lg-2"><input type="date" name="interview_date" value="{{ request('interview_date') }}" class="form-control"></div>
    <div class="col-lg-2"><select name="decision" class="form-select"><option value="">Semua Keputusan</option><option value="Diterima" {{ request('decision')=='Diterima'?'selected':'' }}>Diterima</option><option value="Ditolak" {{ request('decision')=='Ditolak'?'selected':'' }}>Ditolak</option></select></div>
    <div class="col-lg-3 d-flex gap-2"><button class="btn btn-primary-ppa flex-grow-1">Filter</button><a href="{{ route('admin.reports.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
</div>
<div class="card-ppa p-3">
<div class="table-responsive"><table class="table table-ppa mb-0"><thead><tr><th>No.</th><th>Nama Pelamar</th><th>Target Posisi</th><th>Department</th><th>Tanggal</th><th>Grade</th><th>Keputusan</th><th>Aksi</th></tr></thead><tbody>
@forelse($reports as $i=>$report)<tr><td>{{ $reports->firstItem()+$i }}</td><td class="fw-semibold">{{ $report->applicant_name }}</td><td>{{ $report->target_position }}</td><td>{{ $report->department }}</td><td>{{ $report->interview_date->format('d/m/Y') }}</td><td>{{ $report->recommendation_grade }}</td><td><span class="{{ $report->decision=='Diterima'?'badge-accepted':'badge-rejected' }}">{{ $report->decision }}</span></td><td><a href="{{ route('admin.reports.show',$report) }}" class="action-btn" title="Detail"><i class="bi bi-eye"></i></a><a href="{{ route('admin.reports.edit',$report) }}" class="action-btn" title="Edit"><i class="bi bi-pencil"></i></a><a href="{{ route('admin.reports.pdf',$report) }}" class="action-btn pdf" title="Preview PDF"><i class="bi bi-file-earmark-pdf"></i></a><button class="action-btn danger" title="Hapus" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $report->id }}"><i class="bi bi-trash"></i></button></td></tr>
<div class="modal fade" id="deleteModal{{ $report->id }}" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Hapus Laporan</h5><button class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body">Yakin ingin menghapus laporan <strong>{{ $report->applicant_name }}</strong>?</div><div class="modal-footer"><button class="btn btn-light" data-bs-dismiss="modal">Batal</button><form method="POST" action="{{ route('admin.reports.destroy',$report) }}">@csrf @method('DELETE')<button class="btn btn-danger">Hapus</button></form></div></div></div></div>
@empty<tr><td colspan="8" class="text-center py-5"><i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>Belum ada laporan interview.</td></tr>@endforelse
</tbody></table></div>
<div class="mt-3">{{ $reports->links() }}</div>
</div>
@endsection
