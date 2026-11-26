@extends('layouts.app')

@section('content')
    <section>
        <div class="container">
            <h2 class="section-title">Edit Registration</h2>
            <div class="form-container">
                <form action="{{ route('registrations.update', $registration) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('registrations.fields')
                    <button type="submit" class="btn">Save Changes</button>
                </form>
                <p class="form-link"><a href="{{ route('registrations.index') }}">Back to My Registrations</a></p>
            </div>
        </div>
    </section>
@endsection
