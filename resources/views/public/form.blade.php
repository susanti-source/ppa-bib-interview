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
    <form method="POST" action="{{ route('interview.store') }}" id="interviewForm" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="signature" id="signatureInput">
        <input type="hidden" name="signature_source" id="signatureSourceInput">
        <input type="hidden" name="remove_signature" id="removeSignatureInput" value="0">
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
                    <colgroup><col style="width:15%"><col style="width:17%"><col span="5" style="width:5.5%"><col style="width:18.5%"><col style="width:22%"></colgroup>
                    <thead>
                        <tr>
                            <th rowspan="2">Aspek yang Dinilai</th>
                            <th rowspan="2">Gambaran Aspek Bila Skor Rendah</th>
                            <th colspan="5">Nilai [beri tanda (V) pada kotak yang sesuai]</th>
                            <th rowspan="2">Gambaran Aspek Bila Skor Tinggi</th>
                            <th rowspan="2">Catatan</th>
                        </tr>
                        <tr>@foreach($scores as $score)<th>{{ $score }}</th>@endforeach</tr>
                    </thead>
                    <tbody>
                    @foreach($aspects as $aspectKey => $aspect)
                        @php $key=md5($aspectKey); $chosen=old("aspects.$key.score"); @endphp
                        <tr>
                            <td><strong>{{ $aspect['label'] }}</strong></td>
                            <td>@foreach($aspect['low'] as $description)<div class="assessment-criterion">{{ $description }}</div>@endforeach</td>
                            @foreach($scores as $score)
                                <td><label class="score-option"><input type="radio" name="aspects[{{ $key }}][score]" value="{{ $score }}" {{ $chosen==$score?'checked':'' }} required aria-label="{{ $score }} untuk {{ $aspect['label'] }}"></label></td>
                            @endforeach
                            <td>@foreach($aspect['high'] as $description)<div class="assessment-criterion">{{ $description }}</div>@endforeach</td>
                            <td><textarea name="aspects[{{ $key }}][notes]" class="form-control form-control-sm" rows="2" aria-label="Catatan {{ $aspect['label'] }}">{{ old("aspects.$key.notes") }}</textarea></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <section class="form-section">
            <div class="form-section-title">C. Keterangan Tambahan & Saran</div>
            <div class="form-section-body">
                <label class="form-label fw-semibold" for="interviewSuggestions">Catatan Interview</label>
                <textarea id="interviewSuggestions" name="interview_suggestions" class="form-control" rows="6">{{ old('interview_suggestions') }}</textarea>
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
                    <button type="button" class="btn btn-primary-ppa btn-sm" id="saveSignature"><i class="bi bi-check2"></i> Simpan Tanda Tangan Digital</button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature"><i class="bi bi-arrow-counterclockwise"></i> Ulangi / Hapus</button>
                </div>
                <div class="mt-3">
                    <label for="signatureUpload" class="form-label fw-semibold">Atau unggah foto tanda tangan (JPG, JPEG, PNG; maksimal 2 MB)</label>
                    <input type="file" name="signature_upload" id="signatureUpload" class="form-control" accept="image/jpeg,image/png">
                </div>
                <div id="signaturePreviewWrap" class="signature-preview mt-3 d-none">
                    <span class="form-label fw-semibold d-block">Pratinjau tanda tangan</span>
                    <img id="signaturePreview" alt="Pratinjau tanda tangan">
                    <div class="mt-2"><button type="button" class="btn btn-outline-secondary btn-sm" id="removeSignature">Ganti / Hapus Gambar</button></div>
                </div>
            </div>
        </section>
        <div class="d-flex justify-content-end gap-2 pb-4">
            <button type="submit" class="btn btn-primary-ppa px-4">Simpan / Kirim Laporan</button>
        </div>
    </form>
</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const canvas=document.getElementById('signatureCanvas'),ctx=canvas.getContext('2d');
const signatureInput=document.getElementById('signatureInput'),upload=document.getElementById('signatureUpload');
const signatureSource=document.getElementById('signatureSourceInput');
const previewWrap=document.getElementById('signaturePreviewWrap'),preview=document.getElementById('signaturePreview');
const removeInput=document.getElementById('removeSignatureInput');
let drawing=false,hasDrawing=false;
function resizeCanvas(){const hadSignature=hasDrawing||Boolean(signatureInput.value),rect=canvas.getBoundingClientRect(),ratio=window.devicePixelRatio||1;canvas.width=rect.width*ratio;canvas.height=180*ratio;ctx.setTransform(ratio,0,0,ratio,0,0);ctx.lineWidth=2;ctx.lineCap='round';ctx.strokeStyle='#111';hasDrawing=false;signatureInput.value='';signatureSource.value='';if(hadSignature){removeInput.value='1';hidePreview()}}
function clearCanvas(){ctx.save();ctx.setTransform(1,0,0,1,0,0);ctx.clearRect(0,0,canvas.width,canvas.height);ctx.restore();hasDrawing=false}
function showPreview(src){preview.src=src;previewWrap.classList.remove('d-none')}
function hidePreview(){preview.removeAttribute('src');previewWrap.classList.add('d-none')}
function restorePreview(){if(!upload.files.length){hidePreview();return}previewUploadedImage(upload.files[0])}
function previewDigitalSignature(){const imageCanvas=document.createElement('canvas');imageCanvas.width=canvas.width;imageCanvas.height=canvas.height;const imageContext=imageCanvas.getContext('2d');imageContext.fillStyle='#fff';imageContext.fillRect(0,0,imageCanvas.width,imageCanvas.height);imageContext.drawImage(canvas,0,0);return imageCanvas.toDataURL('image/png')}
function previewUploadedImage(file){const reader=new FileReader();reader.onload=()=>{const image=new Image();image.onload=()=>{const imageCanvas=document.createElement('canvas'),scale=Math.min(1,1000/image.naturalWidth,500/image.naturalHeight);imageCanvas.width=Math.max(1,Math.round(image.naturalWidth*scale));imageCanvas.height=Math.max(1,Math.round(image.naturalHeight*scale));const imageContext=imageCanvas.getContext('2d');imageContext.fillStyle='#fff';imageContext.fillRect(0,0,imageCanvas.width,imageCanvas.height);imageContext.drawImage(image,0,0,imageCanvas.width,imageCanvas.height);const pixels=imageContext.getImageData(0,0,imageCanvas.width,imageCanvas.height),data=pixels.data;let background=[0,0,0],count=0;for(const [x,y] of [[0,0],[imageCanvas.width-1,0],[0,imageCanvas.height-1],[imageCanvas.width-1,imageCanvas.height-1]]){const index=(y*imageCanvas.width+x)*4;background[0]+=data[index];background[1]+=data[index+1];background[2]+=data[index+2];count++}background=background.map(value=>value/count);if(background.reduce((sum,value)=>sum+value,0)/3>=100){for(let index=0;index<data.length;index+=4){for(let channel=0;channel<3;channel++)data[index+channel]=Math.min(255,Math.round(data[index+channel]*255/Math.max(1,background[channel])));data[index+3]=255}imageContext.putImageData(pixels,0,0)}signatureInput.value=imageCanvas.toDataURL('image/png');signatureSource.value='uploaded';removeInput.value='0';upload.value='';showPreview(signatureInput.value)};image.onerror=()=>{upload.value='';signatureInput.value='';signatureSource.value='';alert('Gambar tanda tangan tidak dapat dibaca.')};image.src=reader.result};reader.onerror=()=>{upload.value='';signatureInput.value='';signatureSource.value='';alert('Gambar tanda tangan tidak dapat dibaca.')};reader.readAsDataURL(file)}
function point(e){const r=canvas.getBoundingClientRect();return{x:e.clientX-r.left,y:e.clientY-r.top}}
resizeCanvas();window.addEventListener('resize',resizeCanvas);
canvas.addEventListener('pointerdown',e=>{drawing=true;hasDrawing=true;upload.value='';signatureInput.value='';signatureSource.value='digital';removeInput.value='0';hidePreview();canvas.setPointerCapture(e.pointerId);const p=point(e);ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(p.x+.1,p.y);ctx.stroke()});
canvas.addEventListener('pointermove',e=>{if(!drawing)return;const p=point(e);ctx.lineTo(p.x,p.y);ctx.stroke()});
canvas.addEventListener('pointerup',()=>drawing=false);canvas.addEventListener('pointercancel',()=>drawing=false);
document.getElementById('clearSignature').onclick=()=>{clearCanvas();upload.value='';signatureInput.value='';signatureSource.value='';removeInput.value='1';hidePreview()};
document.getElementById('saveSignature').onclick=()=>{if(!hasDrawing){alert('Gambar tanda tangan terlebih dahulu.');return}signatureInput.value=previewDigitalSignature();signatureSource.value='digital';upload.value='';removeInput.value='0';showPreview(signatureInput.value);alert('Tanda tangan digital siap disimpan.')};
upload.addEventListener('change',()=>{if(!upload.files.length){signatureInput.value='';signatureSource.value='';restorePreview();return}const file=upload.files[0];if(file.size>2*1024*1024){upload.value='';signatureInput.value='';signatureSource.value='';alert('Ukuran gambar tanda tangan maksimal 2 MB.');restorePreview();return}clearCanvas();signatureInput.value='';signatureSource.value='';removeInput.value='0';previewUploadedImage(file)});
document.getElementById('removeSignature').onclick=()=>{upload.value='';signatureInput.value='';signatureSource.value='';clearCanvas();removeInput.value='1';hidePreview()};
document.getElementById('interviewForm').addEventListener('submit',e=>{if(upload.files.length){e.preventDefault();alert('Tunggu sampai pratinjau gambar tanda tangan selesai diproses.');return}if(hasDrawing){signatureInput.value=previewDigitalSignature();signatureSource.value='digital'}});
</script>
</body>
</html>
