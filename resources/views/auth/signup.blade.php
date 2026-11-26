@extends('layouts.app')

@section('content')
    <section>
        <div class="container">
            <h2 class="section-title">Sign Up</h2>
            <div class="form-container">
                <form action="{{ route('signup.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ is_string(old('name')) ? old('name') : '' }}" maxlength="255" autocomplete="name" required>
                        @error('name')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" maxlength="255" autocomplete="email" required>
                        @error('email')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password" aria-describedby="password-hint" required>
                        <p id="password-hint">Use at least 8 characters.</p>
                        @error('password')
                            <p class="form-error" role="alert">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" maxlength="72" autocomplete="new-password" required>
                    </div>

                    <button type="submit" class="btn">Sign Up</button>
                </form>
                <p class="form-link">Already have an account? <a href="{{ route('login') }}">Login</a></p>
            </div>
        </div>
    </section>
@endsection
