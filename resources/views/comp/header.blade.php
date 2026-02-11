<!-- Modern Job Portal Header with Styles -->

<!-- Top Navigation Bar -->
<nav class="navbar navbar-expand-lg p-0 top-nav-bar" data-bs-theme="light">
    <div class="container text-white row m-auto d-flex top-nav">
        <div class="d-flex gap-2 col-md-5 topweb-info">
            <div class="row justify-content-center">
                <span class="col-md-12 col-6 w-auto">
                    <i class="ri-phone-fill"></i>
                    Phone: 9876543211
                </span>
                <span class="col-md-12 col-6 w-auto">
                    <i class="ri-mail-fill"></i>
                    Email: example@gmail.com
                </span>
            </div>
        </div>
        <div class="social-icon d-flex col-md-5">
            <span class="socialitems">
                <div class="social-itembox bg-primary"></div>
                <i class="ri-facebook-fill"></i>
            </span>
            <span class="socialitems">
                <div class="social-itembox" style="background: #E4405F;"></div>
                <i class="ri-instagram-line"></i>
            </span>
            <span class="socialitems">
                <div class="social-itembox bg-dark"></div>
                <i class="ri-twitter-x-fill"></i>
            </span>
            <span class="socialitems">
                <div class="social-itembox" style="background: #BD081C;"></div>
                <i class="ri-pinterest-fill"></i>
            </span>
            <span class="socialitems">
                <div class="social-itembox" style="background: #0077B5;"></div>
                <i class="ri-linkedin-fill"></i>
            </span>
            <span class="socialitems">
                <div class="social-itembox" style="background: #DB4437;"></div>
                <i class="ri-google-fill"></i>
            </span>
        </div>
    </div>
</nav>

<!-- Main Navbar -->
<header>
    <nav class="navbar navbar-expand-lg" id="navsticky">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <i class="ri-briefcase-4-line"></i> JOB PORTAL
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                aria-expanded="false" aria-label="Toggle navigation">
                <i class="ri-menu-3-line"></i>
            </button>

            <div class="collapse navbar-collapse gap-2" id="navbarSupportedContent">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="/">
                            <i class="ri-home-4-line"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link d-flex align-items-center gap-2" href="{{route('jobs.index')}}">
                            <i class="ri-search-line"></i> Browse Jobs
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('about.portal') }}">
                            <i class="ri-information-line"></i> About
                        </a>
                    </li>

                    @auth
                    <li class="nav-item dropdown nav-dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="ri-apps-line"></i> Quick
                        </a>
                        <ul class="dropdown-menu nav-dropdown-menu">
                            <li>
                                <a class="dropdown-item" href="{{ route('company.index') }}">
                                    <i class="ri-building-line"></i> Companies
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('users.index') }}">
                                    <i class="ri-user-line"></i> Users
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{route('dashboard')}}">
                            <i class="ri-dashboard-line"></i> Dashboard
                        </a>
                    </li>
                    @endauth
                </ul>

                <div class="d-flex gap-2">
                    @if(!Auth::check())
                    <a class="btn btn-primary" href="{{route('register')}}">
                        <i class="ri-user-add-line"></i> Register
                    </a>

                    <a class="btn btn-success" href="{{route('login')}}">
                        <i class="ri-login-box-line"></i> Login
                    </a>
                    @endif

                    @auth
                    <a class="btn btn-danger" href="{{route('logout')}}">
                        <i class="ri-logout-box-line"></i> Logout
                    </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navsticky');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });

    // Active link highlighting
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        
        navLinks.forEach(link => {
            if (link.getAttribute('href') === currentPath) {
                link.classList.add('active');
            }
        });
    });
</script>