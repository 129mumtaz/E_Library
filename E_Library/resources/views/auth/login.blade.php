@extends('layouts.app')

@section('title', 'Login - SCUBA Library')

@section('content')
<div class="flex justify-between" style="max-width: 500px; margin: 50px auto;">
    <div class="glass-panel" style="width: 100%; padding: 40px;">
        <h2 class="text-center mb-4">Welcome Back</h2>
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span style="color: var(--danger-color); font-size: 12px; margin-top: 5px; display: block;">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            
            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Login</button>

            <div class="flex gap-2" style="margin-top: 20px;">
                <button type="button" onclick="fillLogin('admin@admin.com')" class="btn btn-outline" style="flex: 1; font-size: 12px; padding: 10px;">Admin Account</button>
                <button type="button" onclick="fillLogin('user@user.com')" class="btn btn-outline" style="flex: 1; font-size: 12px; padding: 10px;">User Account</button>
            </div>
            
            <p class="text-center mt-4" style="font-size: 14px;">
                Don't have an account? <a href="{{ route('register') }}">Register here</a>
            </p>
        </form>
    </div>
</div>

<script>
function fillLogin(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
}
</script>
@endsection
