<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DigitalVault | Digital Asset Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{background:#f4f6fb;color:#172033}.navbar{background:#111b36!important;box-shadow:0 5px 22px #17255418}.navbar-brand{font-weight:800;letter-spacing:.2px}.container{max-width:1180px}.content-card{background:#fff;border:1px solid #e9edf5;border-radius:18px;box-shadow:0 8px 28px #15264a08}.btn-primary{background:#4f46e5;border-color:#4f46e5}.btn-primary:hover{background:#4338ca;border-color:#4338ca}</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark mb-4"><div class="container">
    <a class="navbar-brand" href="{{ route('assets.index') }}">▦ DigitalVault</a>
    <div class="d-flex align-items-center gap-3 ms-auto">
        <span class="text-white-50 small d-none d-sm-inline">{{ auth()->user()->name ?? '' }}</span>
        <a class="btn btn-primary btn-sm" href="{{ route('assets.create') }}">+ Upload Asset</a>
        <form method="POST" action="{{ route('logout') }}" class="m-0">@csrf<button class="btn btn-outline-light btn-sm">Logout</button></form>
    </div>
</div></nav>
<div class="container">
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
