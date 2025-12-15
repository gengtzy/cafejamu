<div class="container-fluid fixed-top px-0 wow fadeIn" data-wow-delay="0.1s">

    <nav class="navbar navbar-expand-lg navbar-light py-lg-0 px-lg-5 wow fadeIn" data-wow-delay="0.1s">
        <img src="home/img/Logo Cafe.png" style="margin-left: 20px" width="50" height="54">
        <a href="{{ url('/') }}">
            <h5 class="display-6 text-black m-2">Cafe Love Jamu</h5>
        </a>
        <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarCollapse">
            <div class="navbar-nav ms-auto p-4 p-lg-0">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ Request::is('home') ? 'active' : '' }}">Home</a>
                    <div class="dropdown-menu border-light m-0">
                        <a href="{{ url('/menu') }}" class="dropdown-item">Menu</a>
                        <a href="{{ url('/manfaat') }}" class="dropdown-item">Manfaat</a>
                    </div>
                </div>
                <a href="{{ url('/outlet') }}"
                    class="nav-item nav-link {{ Request::is('outlet') ? 'active' : '' }}">Outlet</a>
                <a href="{{ url('/team') }}"
                    class="nav-item nav-link {{ Request::is('team') ? 'active' : '' }}">Team</a>
                <a href="{{ url('/contact') }}"
                    class="nav-item nav-link {{ Request::is('contact') ? 'active' : '' }}">Order</a>
                <div class="mt-3">
                    <a href="{{ url('/downloadapk') }}">
                        <button type="button" class="btn btn-outline-danger">Download Apk</button>
                    </a>
                </div>
            </div>

        </div>
    </nav>
</div>

<!-- Spinner Start -->
<div id="spinner"
    class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
    <div class="spinner-border text-danger" role="status" style="width: 3rem; height: 3rem;"></div>
</div>
<!-- Spinner End -->
