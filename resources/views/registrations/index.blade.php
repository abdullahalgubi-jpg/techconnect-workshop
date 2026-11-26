@extends('layouts.app')

@section('content')
    @php
        $ticketNames = ['early' => 'Early Bird', 'regular' => 'Regular', 'vip' => 'VIP'];
        $workshopNames = [
            'html-css' => 'Intro to HTML & CSS',
            'javascript' => 'JavaScript Fundamentals',
            'python' => 'Python for Beginners',
        ];
    @endphp

    <section>
        <div class="container">
            <h2 class="section-title">My Registrations</h2>
            <div class="registration-list">
                @forelse ($registrations as $registration)
                    <article class="detail registration-card">
                        <h3>{{ $registration->name }}</h3>
                        <dl>
                            <div><dt>Email Address</dt><dd>{{ $registration->email }}</dd></div>
                            <div><dt>Phone Number</dt><dd>{{ $registration->phone ?? '—' }}</dd></div>
                            <div><dt>Company/Organization</dt><dd>{{ $registration->company ?? '—' }}</dd></div>
                            <div><dt>Ticket Type</dt><dd>{{ $ticketNames[$registration->ticket] }}</dd></div>
                            <div>
                                <dt>Workshops</dt>
                                <dd>
                                    @forelse ($registration->workshops as $workshop)
                                        {{ $workshopNames[$workshop] }}@unless ($loop->last), @endunless
                                    @empty
                                        None selected
                                    @endforelse
                                </dd>
                            </div>
                            <div><dt>Additional Comments</dt><dd class="registration-comments">{{ $registration->comments ?? '—' }}</dd></div>
                        </dl>

                        <div class="registration-actions">
                            <a class="btn" href="{{ route('registrations.edit', $registration) }}">Edit</a>
                            <form action="{{ route('registrations.destroy', $registration) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn delete-button">Delete</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p>You have no registrations yet.</p>
                @endforelse

                <a class="btn form-link" href="{{ route('home') }}#register">Register Now</a>
            </div>
        </div>
    </section>
@endsection
