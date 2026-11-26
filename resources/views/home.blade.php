@extends('layouts.app')

@section('content')
    <section id="hero">
        <div class="container">
            <div class="hero-content">
                <h2>TechConnect Workshop 2026</h2>
                <p>Learn, Connect, and Innovate with Industry Experts</p>
                <p class="event-date">December 26–27, 2026, Jazan, Saudi Arabia</p>
                <a href="#register" class="btn">Register Now</a>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <h2 class="section-title">About the Event</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Join us for two days of hands-on workshops, talks, and networking. Students and developers of all experience levels are welcome.</p>
                    <p>Build a webpage with HTML and CSS, make it interactive with JavaScript, and learn the basics of Python.</p>
                </div>

                <div class="event-details">
                    <div class="detail">
                        <h3>Date &amp; Time</h3>
                        <p>December 26–27, 2026</p>
                        <p>9:00 AM – 5:00 PM</p>
                    </div>

                    <div class="detail">
                        <h3>Location</h3>
                        <p>Sabya Square</p>
                        <p>King Abdullah Street 241</p>
                        <p>Jazan, Saudi Arabia</p>
                    </div>

                    <div class="detail">
                        <h3>Ticket Prices</h3>
                        <p>Early Bird ($299)</p>
                        <p>Regular ($399)</p>
                        <p>VIP ($599)</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="schedule">
        <div class="container">
            <h2 class="section-title">Event Schedule</h2>
            <div class="day">
                <h3>Day 1 – December 26, 2026</h3>
                <div class="taple">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th class="time" scope="col">Time</th>
                                <th scope="col">Session</th>
                                <th scope="col">Speaker</th>
                                <th scope="col">Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>9:00 – 10:00 AM</td>
                                <td>Check-in &amp; Breakfast</td>
                                <td>–</td>
                                <td>Main Hall</td>
                            </tr>
                            <tr>
                                <td>10:00 – 11:30 AM</td>
                                <td>Keynote: Building for the Web</td>
                                <td>Jane Smith</td>
                                <td>Auditorium</td>
                            </tr>
                            <tr>
                                <td>11:45 AM – 12:45 PM</td>
                                <td>Intro to HTML &amp; CSS</td>
                                <td>John Doe</td>
                                <td>Room A</td>
                            </tr>
                            <tr>
                                <td>12:45 – 2:00 PM</td>
                                <td>Lunch Break</td>
                                <td>–</td>
                                <td>Cafeteria</td>
                            </tr>
                            <tr>
                                <td>2:00 – 3:30 PM</td>
                                <td>Panel: Women in Web Development</td>
                                <td>Guest panel</td>
                                <td>Auditorium</td>
                            </tr>
                            <tr>
                                <td>3:45 – 5:00 PM</td>
                                <td>JavaScript Fundamentals</td>
                                <td>Mike Johnson</td>
                                <td>Room B</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="day">
                <h3>Day 2 – December 27, 2026</h3>
                <div class="taple">
                    <table class="styled-table">
                        <thead>
                            <tr>
                                <th class="time" scope="col">Time</th>
                                <th scope="col">Session</th>
                                <th scope="col">Speaker</th>
                                <th scope="col">Room</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>9:00 – 10:00 AM</td>
                                <td>Check-in &amp; Breakfast</td>
                                <td>–</td>
                                <td>Main Hall</td>
                            </tr>
                            <tr>
                                <td>10:00 – 11:30 AM</td>
                                <td>Python for Beginners</td>
                                <td>Jane Smith</td>
                                <td>Room A</td>
                            </tr>
                            <tr>
                                <td>11:45 AM – 12:45 PM</td>
                                <td>Accessible Web Forms</td>
                                <td>John Doe</td>
                                <td>Room A</td>
                            </tr>
                            <tr>
                                <td>12:45 – 2:00 PM</td>
                                <td>Lunch Break</td>
                                <td>–</td>
                                <td>Cafeteria</td>
                            </tr>
                            <tr>
                                <td>2:00 – 3:30 PM</td>
                                <td>Build a Workshop Landing Page</td>
                                <td>Mike Johnson</td>
                                <td>Room B</td>
                            </tr>
                            <tr>
                                <td>3:45 – 5:00 PM</td>
                                <td>Project Demos &amp; Closing</td>
                                <td>Workshop team</td>
                                <td>Auditorium</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <section id="register">
        <div class="container">
            <h2 class="section-title">Register Now</h2>
            <div class="form-container">
                @auth
                    <form action="{{ route('registrations.store') }}" method="POST">
                        @csrf
                        @include('registrations.fields', ['registration' => null])
                        <button type="submit" class="btn">Register</button>
                    </form>
                @else
                    <p><a href="{{ route('login') }}">Log in</a> or <a href="{{ route('signup') }}">sign up</a> to register for the workshop.</p>
                @endauth
            </div>
        </div>
    </section>
@endsection
