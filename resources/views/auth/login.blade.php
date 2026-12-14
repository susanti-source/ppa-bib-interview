<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PPA BIB Interview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>
<main class="login-page">
    <section class="login-visual">
        <h2 class="fw-bold mb-2">PPA BIB INTERVIEW</h2>
        <p class="mb-0">Sistem rekrutmen terpadu PT Putra Perkasa Abadi - Site BIB</p>
    </section>
    <section class="login-panel">
        <div class="login-card">
            <img src="/images/logo-ppa.png" alt="PPA">
            <p class="text-danger fw-bold mb-1">Selamat Datang</p>
            <h2 class="fw-bold mb-4">Masuk ke Akun Anda</h2>
            @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="form-control form-control-lg" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control form-control-lg" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
                <button class="btn btn-primary-ppa btn-lg w-100">MASUK</button>
            </form>
        </div>
    </section>
</main>
<script>document.getElementById('togglePassword').addEventListener('click',function(){const p=document.getElementById('password');p.type=p.type==='password'?'text':'password';this.innerHTML=p.type==='password'?'<i class="bi bi-eye"></i>':'<i class="bi bi-eye-slash"></i>'});</script>
</body>
</html>
