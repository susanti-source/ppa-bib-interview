<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Berhasil Disimpan</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="/css/app.css" rel="stylesheet"></head>
<body class="public-page d-flex align-items-center justify-content-center p-3">
<div class="card-ppa p-5 text-center" style="max-width:560px">
    <img src="/images/logo-ppa.png" height="70" alt="PPA" class="mb-3">
    <div class="rounded-circle bg-success text-white d-inline-grid place-items-center mb-3" style="width:72px;height:72px;font-size:34px">✓</div>
    <h2 class="fw-bold">Laporan Berhasil Disimpan</h2>
    <p class="text-muted">Data hasil interview <strong>{{ $interview->applicant_name }}</strong> telah tersimpan dengan aman.</p>
    <a href="{{ route('interview.create') }}" class="btn btn-primary-ppa">Isi Laporan Baru</a>
</div>
</body>
</html>
