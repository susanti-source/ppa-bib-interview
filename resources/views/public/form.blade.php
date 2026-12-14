<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Form Interview - PPA BIB</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body class="public-page">
<header class="public-header">
    <div class="public-header-inner">
        <div class="d-flex align-items-center gap-3"><img src="/images/logo-ppa.png" alt="PPA"><div><strong>PPA BIB INTERVIEW</strong><br><small class="text-muted">PT PUTRA PERKASA ABADI - Site BIB</small></div></div>
        <div class="document-code text-end d-none d-sm-block"><strong>PPA-BIB-F-HCG-01C</strong><br>LAPORAN HASIL INTERVIEW</div>
    </div>
</header>
<main class="public-container">
    <h1 class="h3 fw-bold text-center mb-4">LAPORAN HASIL INTERVIEW</h1>
    @if($errors->any())<div class="alert alert-danger"><strong>Mohon lengkapi data berikut:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('interview.store') }}" id="interviewForm">
        @csrf
        <input type="hidden" name="signature" id="signatureInput">
        <section class="form-section">
            <div class="form-section-title">A. Identitas Pelamar</div>
            <div class="form-section-body">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label fw-semibold">Nama Pelamar *</label><input type="text" name="applicant_name" value="{{ old('applicant_name') }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label fw-semibold">Target Posisi *</label><input type="text" name="target_position" value="{{ old('target_position') }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label fw-semibold">Department *</label><input type="text" name="department" value="{{ old('department') }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label fw-semibold">Tanggal Interview *</label><input type="date" name="interview_date" value="{{ old('interview_date', date('Y-m-d')) }}" class="form-control" required></div>
                </div>
            </div>
        </section>
        <section class="form-section">
            <div class="form-section-title">B. Aspek Penilaian Interview</div>
            <div class="form-section-body assessment-wrap">
                <table class="assessment-table">
                    <thead><tr><th style="width:220px;text-align:left">Aspek yang Dinilai</th><th>Sangat Kurang</th><th>Kurang</th><th>Cukup</th><th>Baik</th><th>Sangat Baik</th><th style="width:180px">Catatan</th></tr></thead>
                    <tbody>
                    @foreach($aspects as $aspect)
                        @php $key=md5($aspect); $chosen=old("aspects.$key.score"); @endphp
                        <tr>
                            <td><strong>{{ $aspect }}</strong></td>
                            @foreach(['Sangat Kurang','Kurang','Cukup','Baik','Sangat Baik'] as $score)
                                <td><label class="score-option"><input type="radio" name="aspects[{{ $key }}][score]" value="{{ $score }}" {{ $chosen==$score?'checked':'' }} required aria-label="{{ $score }} untuk {{ $aspect }}"></label></td>
                            @endforeach
                            <td><textarea name="aspects[{{ $key }}][notes]" class="form-control form-control-sm" rows="2">{{ old("aspects.$key.notes") }}</textarea></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <section class="form-section">
            <div class="form-section-title">C. Keterangan Tambahan & Saran</div>
            <div class="form-section-body row g-3">
                <div class="col-md-6"><label class="form-label fw-semibold">Keterangan Tambahan</label><textarea name="additional_notes" class="form-control" rows="5">{{ old('additional_notes') }}</textarea></div>
                <div class="col-md-6"><label class="form-label fw-semibold">Saran / Catatan Interview</label><textarea name="interview_suggestions" class="form-control" rows="5">{{ old('interview_suggestions') }}</textarea></div>
            </div>
        </section>
        <section class="form-section">
            <div class="form-section-title">D-E. Rekomendasi & Keputusan</div>
            <div class="form-section-body">
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label fw-semibold">Rekomendasi Grade *</label><input type="text" name="recommendation_grade" value="{{ old('recommendation_grade') }}" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label fw-semibold">Rekomendasi Posisi *</label><input type="text" name="recommendation_position" value="{{ old('recommendation_position') }}" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label fw-semibold">Keputusan *</label><select name="decision" class="form-select" required><option value="">Pilih keputusan</option><option value="Diterima" {{ old('decision')=='Diterima'?'selected':'' }}>Diterima</option><option value="Ditolak" {{ old('decision')=='Ditolak'?'selected':'' }}>Ditolak</option></select></div>
                </div>
            </div>
        </section>
        <section class="form-section">
            <div class="form-section-title">F. Tanggal, Lokasi & Tanda Tangan</div>
            <div class="form-section-body">
                <div class="row g-3 mb-3">
                    <div class="col-md-4"><label class="form-label fw-semibold">Lokasi Interview</label><input type="text" name="location" value="{{ old('location','Tanah Bumbu') }}" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-semibold">Tanggal Tanda Tangan</label><input type="date" name="signature_date" value="{{ old('signature_date', date('Y-m-d')) }}" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label fw-semibold">Nama Penanda Tangan</label><input type="text" name="signer_name" value="{{ old('signer_name') }}" class="form-control"></div>
                </div>
                <label class="form-label fw-semibold">Tanda Tangan Digital</label>
                <div class="signature-box"><canvas id="signatureCanvas"></canvas></div>
                <div class="mt-2 d-flex gap-2">
                    <button type="button" class="btn btn-primary-ppa btn-sm" id="saveSignature"><i class="bi bi-check2"></i> Simpan Tanda Tangan</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature"><i class="bi bi-arrow-counterclockwise"></i> Ulangi / Hapus</button>
                </div>
            </div>
        </section>
        <div class="d-flex justify-content-end gap-2 pb-4">
            <button type="reset" class="btn btn-outline-secondary px-4">Reset Form</button>
            <button type="submit" class="btn btn-primary-ppa px-4">Simpan / Kirim Laporan</button>
        </div>
    </form>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const canvas=document.getElementById('signatureCanvas'),ctx=canvas.getContext('2d');let drawing=false;
function resizeCanvas(){const rect=canvas.getBoundingRect?.()||canvas.getBoundingClientRect();canvas.width=rect.width;canvas.height=180;ctx.lineWidth=2;ctx.lineCap='round';ctx.strokeStyle='#111'}
resizeCanvas();window.addEventListener('resize',resizeCanvas);
function point(e){const r=canvas.getBoundingClientRect(),p=e.touches?e.touches[0]:e;return{x:p.clientX-r.left,y:p.clientY-r.top}}
canvas.addEventListener('pointerdown',e=>{drawing=true;const p=point(e);ctx.beginPath();ctx.moveTo(p.x,p.y)});
canvas.addEventListener('pointermove',e=>{if(!drawing)return;const p=point(e);ctx.lineTo(p.x,p.y);ctx.stroke()});
canvas.addEventListener('pointerup',()=>drawing=false);canvas.addEventListener('pointerleave',()=>drawing=false);
document.getElementById('clearSignature').onclick=()=>{ctx.clearRect(0,0,canvas.width,canvas.height);document.getElementById('signatureInput').value=''};
document.getElementById('saveSignature').onclick=()=>{document.getElementById('signatureInput').value=canvas.toDataURL('image/png');alert('Tanda tangan tersimpan untuk dikirim.')};
</script>
</body>
</html>
