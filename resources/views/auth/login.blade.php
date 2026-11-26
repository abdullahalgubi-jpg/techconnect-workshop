@extends('layouts.app')

@section('content')
    <section>
        <div class="container">
            <h2 class="section-title">Login</h2>
            <div class="form-container">
                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" maxlength="255" autocomplete="email" required>
                        @error('email')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" maxlength="72" autocomplete="current-password" required>
                        @error('password')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn">Login</button>
                </form>
                <p class="form-link">Need an account? <a href="{{ route('signup') }}">Sign up</a></p>
            </div>
        </div>
    </section>
@endsection
