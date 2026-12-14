@extends('layouts.admin')
@section('title','Pengaturan Akun')
@section('content')
<h1 class="h3 fw-bold mb-4">Pengaturan Akun</h1>
@if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="card-ppa p-4">@csrf @method('PUT')
<div class="row g-4">
<div class="col-md-3 text-center">
@if(auth()->user()->avatar)<img src="{{ asset('storage/'.auth()->user()->avatar) }}" class="rounded-circle mb-3" width="140" height="140" style="object-fit:cover">@else<div class="rounded-circle bg-danger text-white d-grid place-items-center mx-auto mb-3" style="width:140px;height:140px;font-size:48px">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>@endif
<label class="btn btn-outline-secondary">Pilih Foto<input type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp" class="d-none"></label><small class="text-muted d-block mt-2">JPG, JPEG, PNG, WEBP · Maks. 2 MB</small>
</div>
<div class="col-md-9"><div class="row g-3"><div class="col-md-6"><label class="form-label">Nama Administrator</label><input name="name" value="{{ old('name',auth()->user()->name) }}" class="form-control" required></div><div class="col-md-6"><label class="form-label">Email Administrator</label><input type="email" name="email" value="{{ old('email',auth()->user()->email) }}" class="form-control" required></div><div class="col-12"><hr><h2 class="h6 fw-bold">Ganti Password</h2></div><div class="col-md-4"><label class="form-label">Password Lama</label><input type="password" name="current_password" class="form-control"></div><div class="col-md-4"><label class="form-label">Password Baru</label><input type="password" name="password" class="form-control"></div><div class="col-md-4"><label class="form-label">Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control"></div></div></div>
</div>
<div class="d-flex justify-content-end mt-4"><button class="btn btn-primary-ppa px-4">Simpan Pengaturan</button></div>
</form>
@endsection
