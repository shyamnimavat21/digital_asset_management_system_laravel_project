<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create account | DigitalVault</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{min-height:100vh;background:linear-gradient(135deg,#10172a,#263b70 58%,#6756c8);font-family:Inter,system-ui,sans-serif;display:flex;align-items:center;padding:28px 0}
        .auth-shell{max-width:980px;border:0;border-radius:26px;overflow:hidden;box-shadow:0 25px 80px #090f2480;background:#fff}
        .brand-panel{background:linear-gradient(150deg,#172554,#4338ca);color:#fff;padding:54px 42px;min-height:620px;display:flex;flex-direction:column;justify-content:space-between}
        .brand-mark{width:54px;height:54px;border-radius:16px;background:#ffffff20;display:grid;place-items:center;font-size:26px}
        .form-panel{padding:48px 52px}.form-control{padding:12px 15px;border-radius:12px}.btn-primary{background:#4f46e5;border:0;border-radius:12px;padding:13px;font-weight:600}.muted{color:#7b8498}
        @media(max-width:767px){.brand-panel{min-height:auto;padding:30px}.form-panel{padding:34px 25px}}
    </style>
</head>
<body>
<div class="container"><div class="auth-shell mx-auto"><div class="row g-0">
    <div class="col-md-5"><div class="brand-panel"><div><div class="brand-mark mb-4">▦</div><div class="small text-uppercase fw-semibold opacity-75">DigitalVault</div><h1 class="display-6 fw-bold mt-3">Build your<br>asset library.</h1><p class="opacity-75 mt-3">Create your account and keep your digital resources organized in one place.</p></div><div class="small opacity-75">A smarter way to manage files</div></div></div>
    <div class="col-md-7"><div class="form-panel"><div class="mb-4"><div class="small text-primary fw-semibold">GET STARTED</div><h2 class="fw-bold mt-2">Create your account</h2><p class="muted">A few details and your workspace is ready.</p></div>
        @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" action="{{ route('register.submit') }}">@csrf
            <div class="mb-3"><label class="form-label fw-semibold">Full name</label><input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Your name" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Email address</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@example.com" required></div>
            <div class="mb-3"><label class="form-label fw-semibold">Password</label><input type="password" name="password" class="form-control" placeholder="At least 8 characters" required></div>
            <div class="mb-4"><label class="form-label fw-semibold">Confirm password</label><input type="password" name="password_confirmation" class="form-control" placeholder="Enter password again" required></div>
            <button class="btn btn-primary w-100">Create account</button>
        </form><p class="text-center mt-4 mb-0 muted">Already registered? <a class="fw-semibold text-decoration-none" href="{{ route('login') }}">Sign in</a></p>
    </div>
</div></div></div>
</body></html>
