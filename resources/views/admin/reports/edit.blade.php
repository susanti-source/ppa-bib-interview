@extends('layouts.admin')
@section('title','Edit Laporan Interview')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3"><h1 class="h3 fw-bold mb-0">Edit Laporan Interview</h1><a href="{{ route('admin.reports.show',$report) }}" class="btn btn-outline-secondary">Kembali</a></div>
<form method="POST" action="{{ route('admin.reports.update',$report) }}" id="editForm" enctype="multipart/form-data">@csrf @method('PUT')
<input type="hidden" name="signature" id="signatureInput">
<input type="hidden" name="signature_source" id="signatureSourceInput">
<input type="hidden" name="remove_signature" id="removeSignatureInput" value="0">
<div class="card-ppa p-4 mb-3"><h2 class="h5 fw-bold mb-3">Identitas Pelamar</h2><div class="row g-3"><div class="col-md-6"><label class="form-label">Nama Pelamar *</label><input name="applicant_name" value="{{ old('applicant_name',$report->applicant_name) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Target Posisi *</label><input name="target_position" value="{{ old('target_position',$report->target_position) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Department *</label><input name="department" value="{{ old('department',$report->department) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Tanggal Interview *</label><input type="date" name="interview_date" value="{{ old('interview_date',$report->interview_date->format('Y-m-d')) }}" class="form-control" required></div></div></div>
<div class="card-ppa p-4 mb-3">
    <h2 class="h5 fw-bold mb-3">Penilaian</h2>
    <div class="table-responsive assessment-wrap">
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
                    @php
                        $key = md5($aspectKey);
                        $assessment = $report->assessments->firstWhere('aspect', $aspectKey);
                        $chosen = old("aspects.$key.score", $assessment?->score);
                    @endphp
                    <tr>
                        <td><strong>{{ $aspect['label'] }}</strong></td>
                        <td>@foreach($aspect['low'] as $description)<div class="assessment-criterion">{{ $description }}</div>@endforeach</td>
                        @foreach($scores as $score)
                            <td><label class="score-option"><input type="radio" name="aspects[{{ $key }}][score]" value="{{ $score }}" {{ $chosen==$score?'checked':'' }} required aria-label="{{ $score }} untuk {{ $aspect['label'] }}"></label></td>
                        @endforeach
                        <td>@foreach($aspect['high'] as $description)<div class="assessment-criterion">{{ $description }}</div>@endforeach</td>
                        <td><textarea name="aspects[{{ $key }}][notes]" class="form-control form-control-sm" rows="2" aria-label="Catatan {{ $aspect['label'] }}">{{ old("aspects.$key.notes",$assessment?->notes) }}</textarea></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="card-ppa p-4 mb-3">
    <h2 class="h5 fw-bold mb-3">Rekomendasi &amp; Tanda Tangan</h2>
    <div class="row g-3">
        <div class="col-12"><label class="form-label" for="interviewSuggestions">Catatan Interview</label><textarea id="interviewSuggestions" name="interview_suggestions" class="form-control" rows="6">{{ old('interview_suggestions',$report->interview_suggestions) }}</textarea></div>
        <div class="col-md-4"><label class="form-label">Rekomendasi Grade *</label><input name="recommendation_grade" value="{{ old('recommendation_grade',$report->recommendation_grade) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Rekomendasi Posisi *</label><input name="recommendation_position" value="{{ old('recommendation_position',$report->recommendation_position) }}" class="form-control" required></div>
        <div class="col-md-4"><label class="form-label">Keputusan *</label><select name="decision" class="form-select" required><option value="Diterima" {{ old('decision',$report->decision)=='Diterima'?'selected':'' }}>Diterima</option><option value="Ditolak" {{ old('decision',$report->decision)=='Ditolak'?'selected':'' }}>Ditolak</option></select></div>
        <div class="col-md-4"><label class="form-label">Lokasi</label><input name="location" value="{{ old('location',$report->location) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Tanggal Tanda Tangan</label><input type="date" name="signature_date" value="{{ old('signature_date',optional($report->signature_date)->format('Y-m-d')) }}" class="form-control"></div>
        <div class="col-md-4"><label class="form-label">Nama Penanda Tangan</label><input name="signer_name" value="{{ old('signer_name',$report->signer_name) }}" class="form-control"></div>
        <div class="col-12">
            <label class="form-label fw-semibold">Tanda Tangan Digital</label>
            <div class="signature-box"><canvas id="signatureCanvas"></canvas></div>
            <div class="mt-2 d-flex gap-2">
                <button type="button" class="btn btn-primary-ppa btn-sm" id="saveSignature">Simpan Tanda Tangan Digital</button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="clearSignature">Ulangi / Hapus</button>
            </div>
        </div>
        <div class="col-md-6"><label for="signatureUpload" class="form-label fw-semibold">Ganti dengan foto tanda tangan (JPG, JPEG, PNG; maksimal 2 MB)</label><input type="file" name="signature_upload" id="signatureUpload" class="form-control" accept="image/jpeg,image/png"></div>
        <div class="col-12">
            <div id="signaturePreviewWrap" class="signature-preview {{ $report->signature_path ? '' : 'd-none' }}">
                <span class="form-label fw-semibold d-block">Pratinjau tanda tangan</span>
                <img id="signaturePreview" @if($report->signature_path) src="{{ asset('storage/'.$report->signature_path) }}" @endif alt="Pratinjau tanda tangan">
                <div class="mt-2"><button type="button" class="btn btn-outline-danger btn-sm" id="removeSignature">Hapus tanda tangan saat ini / gambar yang dipilih</button></div>
            </div>
        </div>
    </div>
</div>
<script>
const canvas=document.getElementById('signatureCanvas'),ctx=canvas.getContext('2d');
const signatureInput=document.getElementById('signatureInput'),upload=document.getElementById('signatureUpload');
const signatureSource=document.getElementById('signatureSourceInput');
const previewWrap=document.getElementById('signaturePreviewWrap'),preview=document.getElementById('signaturePreview');
const removeInput=document.getElementById('removeSignatureInput');
const persistedSignatureUrl=@json($report->signature_path ? asset('storage/'.$report->signature_path) : null);
let drawing=false,hasDrawing=false;
function resizeCanvas(){const hadSignature=hasDrawing||Boolean(signatureInput.value),rect=canvas.getBoundingClientRect(),ratio=window.devicePixelRatio||1;canvas.width=rect.width*ratio;canvas.height=180*ratio;ctx.setTransform(ratio,0,0,ratio,0,0);ctx.lineWidth=2;ctx.lineCap='round';ctx.strokeStyle='#111';hasDrawing=false;signatureInput.value='';signatureSource.value='';if(hadSignature){removeInput.value=persistedSignatureUrl?'1':'0';hidePreview()}}
function clearCanvas(){ctx.save();ctx.setTransform(1,0,0,1,0,0);ctx.clearRect(0,0,canvas.width,canvas.height);ctx.restore();hasDrawing=false}
function showPreview(src){preview.src=src;previewWrap.classList.remove('d-none')}
function hidePreview(){preview.removeAttribute('src');previewWrap.classList.add('d-none')}
function restorePreview(){if(upload.files.length){previewUploadedImage(upload.files[0]);return}if(removeInput.value==='1'){hidePreview();return}if(persistedSignatureUrl)showPreview(persistedSignatureUrl);else hidePreview()}
function previewDigitalSignature(){const imageCanvas=document.createElement('canvas');imageCanvas.width=canvas.width;imageCanvas.height=canvas.height;const imageContext=imageCanvas.getContext('2d');imageContext.fillStyle='#fff';imageContext.fillRect(0,0,imageCanvas.width,imageCanvas.height);imageContext.drawImage(canvas,0,0);return imageCanvas.toDataURL('image/png')}
function previewUploadedImage(file){const reader=new FileReader();reader.onload=()=>{const image=new Image();image.onload=()=>{const imageCanvas=document.createElement('canvas'),scale=Math.min(1,1000/image.naturalWidth,500/image.naturalHeight);imageCanvas.width=Math.max(1,Math.round(image.naturalWidth*scale));imageCanvas.height=Math.max(1,Math.round(image.naturalHeight*scale));const imageContext=imageCanvas.getContext('2d');imageContext.fillStyle='#fff';imageContext.fillRect(0,0,imageCanvas.width,imageCanvas.height);imageContext.drawImage(image,0,0,imageCanvas.width,imageCanvas.height);const pixels=imageContext.getImageData(0,0,imageCanvas.width,imageCanvas.height),data=pixels.data;let background=[0,0,0],count=0;for(const [x,y] of [[0,0],[imageCanvas.width-1,0],[0,imageCanvas.height-1],[imageCanvas.width-1,imageCanvas.height-1]]){const index=(y*imageCanvas.width+x)*4;background[0]+=data[index];background[1]+=data[index+1];background[2]+=data[index+2];count++}background=background.map(value=>value/count);if(background.reduce((sum,value)=>sum+value,0)/3>=100){for(let index=0;index<data.length;index+=4){for(let channel=0;channel<3;channel++)data[index+channel]=Math.min(255,Math.round(data[index+channel]*255/Math.max(1,background[channel])));data[index+3]=255}imageContext.putImageData(pixels,0,0)}signatureInput.value=imageCanvas.toDataURL('image/png');signatureSource.value='uploaded';removeInput.value='0';upload.value='';showPreview(signatureInput.value)};image.onerror=()=>{upload.value='';signatureInput.value='';signatureSource.value='';alert('Gambar tanda tangan tidak dapat dibaca.')};image.src=reader.result};reader.onerror=()=>{upload.value='';signatureInput.value='';signatureSource.value='';alert('Gambar tanda tangan tidak dapat dibaca.')};reader.readAsDataURL(file)}
function point(e){const r=canvas.getBoundingClientRect();return{x:e.clientX-r.left,y:e.clientY-r.top}}
resizeCanvas();window.addEventListener('resize',resizeCanvas);
canvas.addEventListener('pointerdown',e=>{drawing=true;hasDrawing=true;upload.value='';signatureInput.value='';signatureSource.value='digital';removeInput.value=persistedSignatureUrl?'1':'0';hidePreview();canvas.setPointerCapture(e.pointerId);const p=point(e);ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(p.x+.1,p.y);ctx.stroke()});
canvas.addEventListener('pointermove',e=>{if(!drawing)return;const p=point(e);ctx.lineTo(p.x,p.y);ctx.stroke()});
canvas.addEventListener('pointerup',()=>drawing=false);canvas.addEventListener('pointercancel',()=>drawing=false);
document.getElementById('clearSignature').onclick=()=>{clearCanvas();upload.value='';signatureInput.value='';signatureSource.value='';removeInput.value=persistedSignatureUrl?'1':'0';hidePreview()};
document.getElementById('saveSignature').onclick=()=>{if(!hasDrawing){alert('Gambar tanda tangan terlebih dahulu.');return}signatureInput.value=previewDigitalSignature();signatureSource.value='digital';upload.value='';removeInput.value='0';showPreview(signatureInput.value);alert('Tanda tangan digital siap disimpan.')};
upload.addEventListener('change',()=>{if(!upload.files.length){signatureInput.value='';signatureSource.value='';restorePreview();return}const file=upload.files[0];if(file.size>2*1024*1024){upload.value='';signatureInput.value='';signatureSource.value='';alert('Ukuran gambar tanda tangan maksimal 2 MB.');restorePreview();return}clearCanvas();signatureInput.value='';signatureSource.value='';removeInput.value='0';previewUploadedImage(file)});
document.getElementById('removeSignature').onclick=()=>{upload.value='';signatureInput.value='';signatureSource.value='';clearCanvas();removeInput.value=persistedSignatureUrl?'1':'0';hidePreview()};
document.getElementById('editForm').addEventListener('submit',e=>{if(upload.files.length){e.preventDefault();alert('Tunggu sampai pratinjau gambar tanda tangan selesai diproses.');return}if(hasDrawing){signatureInput.value=previewDigitalSignature();signatureSource.value='digital'}});
</script>
<div class="d-flex justify-content-end"><button class="btn btn-primary-ppa px-4">Simpan Perubahan</button></div>
</form>
@endsection
