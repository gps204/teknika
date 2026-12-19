@extends('admin.layouts.login')

@section('css')
<style>
html, body {
    height: 100%;
    margin: 0;
    background-color: #f8f9fa; /* Latar belakang abu-abu muda */
    background-image: linear-gradient(to right top, #6d321c, #883e26, #a44a2f, #b94c25, #d8693a);
    color: #333333;
    display: flex; /* Menggunakan flexbox untuk centering */
    justify-content: center;
    align-items: center;
}

.container-wrapper {
    width: 100%;
    max-width: 400px; /* Sedikit lebih ramping */
    padding: 20px;
}

.login-container {
    width: 100%;
    background-color: #ffffff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1); /* Shadow lebih tegas */
}

.btn-primary {
    background-color: #b94c25;
    border-color: #b94c25;
}

.btn-primary:hover {
    background-color: #a44a2f;
    border-color: #a44a2f;
}

</style>
@endsection

@section('content')
<div class="container-wrapper">
    <div class="login-container">
        <div class="text-center mb-4">
            <img src="{{ asset('img/logoteknika.png') }}" alt="Teknika Las Logo" style="max-height: 60px;">
        </div>
        <h2 class="text-center mb-4" style="color: #b94c25;">Admin Login</h2>

        @error('password')
            <div id="errorBar" class="alert alert-danger" role="alert">{{ $message }}</div>
        @enderror
        @error('email')
            <div id="errorBar" class="alert alert-danger" role="alert">{{ $message }}</div>
        @enderror

        <form method="POST" action="{{ route('login') }}" autocomplete="off">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" id="email" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" name="password" id="password" placeholder="Password" required>
            </div>
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="rememberMe">
                <label class="form-check-label" for="rememberMe">Remember Me</label>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Login</button>
            </div>
        </form>
    </div>
</div>
@endsection