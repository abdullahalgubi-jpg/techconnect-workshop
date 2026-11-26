<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechConnect - Workshop Registration System</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    <header>
        <div class="container">
            <div class="logo">
                <h1>TechConnect <span>Workshop 2026</span></h1>
            </div>

            <nav aria-label="Main navigation">
                <ul>
                    <li><a href="{{ route('home') }}#about">About</a></li>
                    <li><a href="{{ route('home') }}#schedule">Schedule</a></li>
                    <li><a href="{{ route('home') }}#register">Register</a></li>
                    @auth
                        <li><a href="{{ route('registrations.index') }}">My Registrations</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-button">Logout</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}">Login</a></li>
                        <li><a href="{{ route('signup') }}">Sign Up</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <main>
        @if (session('status'))
            <div class="container">
                <p class="status-message" role="status">{{ session('status') }}</p>
            </div>
        @endif

        @yield('content')
    </main>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-logo">
                    <h3>TechConnect <span>Workshop 2026</span></h3>
                    <p>Learn, Connect, and Innovate</p>
                </div>
                <div class="footer-links">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="{{ route('home') }}#about">About</a></li>
                        <li><a href="{{ route('home') }}#schedule">Schedule</a></li>
                        <li><a href="{{ route('home') }}#register">Register</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="footer-contact">
                    <h4>About the Project</h4>
                    <p>TechConnect Workshop Registration System</p>
                    <p>COMP315 – Web Programming</p>
                    <p>Jazan University – 2026</p>
                </div>
            </div>

            <div class="footer-buttom">
                <p>&copy; 2026 TechConnect Workshop 2026. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
