<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - PPA BIB Interview</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body class="login-body">
<main class="login-page">
    <section class="login-panel">
        <div class="login-card">
            <header class="login-brand">
                <img src="/images/logo-ppa.png" alt="Logo PT Putra Perkasa Abadi">
                <h1>PT PUTRA PERKASA ABADI</h1>
                <p>Site BIB</p>
            </header>
            <div class="login-welcome">
                <p>Selamat Datang</p>
                <h2>Masuk ke Akun Anda</h2>
            </div>
            @if(session('success'))<div class="alert alert-success" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="email">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control form-control-lg @error('email') is-invalid @enderror" autocomplete="username" required autofocus>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold" for="password">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control form-control-lg @error('password') is-invalid @enderror" autocomplete="current-password" required>
                        <button class="btn btn-outline-secondary login-password-toggle" type="button" id="togglePassword" aria-label="Tampilkan password" aria-pressed="false"><i class="bi bi-eye" aria-hidden="true"></i></button>
                    </div>
                </div>
                <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat Saya</label></div>
                <button class="btn btn-primary-ppa btn-lg w-100 login-submit" type="submit">MASUK</button>
            </form>
        </div>
    </section>
</main>
<script>
document.getElementById('togglePassword').addEventListener('click', function () {
    const password = document.getElementById('password');
    const isVisible = password.type === 'password';
    password.type = isVisible ? 'text' : 'password';
    this.setAttribute('aria-pressed', String(isVisible));
    this.setAttribute('aria-label', isVisible ? 'Sembunyikan password' : 'Tampilkan password');
    this.innerHTML = isVisible ? '<i class="bi bi-eye-slash" aria-hidden="true"></i>' : '<i class="bi bi-eye" aria-hidden="true"></i>';
});
</script>
</body>
</html>
