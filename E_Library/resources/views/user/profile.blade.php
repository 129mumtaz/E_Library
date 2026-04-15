@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="glass-panel" style="padding: 30px; max-width: 600px; margin: 50px auto;">
    <h2 class="mb-4">Edit Profile</h2>

    <form method="POST" action="{{ route('user.profile.update') }}">
        @csrf
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email')
                <span style="color: var(--danger-color); font-size: 12px;">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Save Changes</button>
    </form>
</div>
@endsection
