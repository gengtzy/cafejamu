<!DOCTYPE html>
<html lang="en">

@include('home.head')


<body>

    <!-- Navbar Start -->
    @include('home.navbar')
    <!-- Navbar End -->

    <div class="container-xxl py-6">
        <div class="container">
            <div class="row g-4 mb-3">
                <div id="map" class="col-lg-12 mb-5 border border-secondary wow fadeIn" data-wow-delay="0.5s"
                    style="min-height: 450px;">
                    <div class="position-relative rounded overflow-hidden h-100">
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <div class="outlet-item">
                        <h4>
                            <a class="text-secondary" href="#" id="buduran-link">
                                Cafe Love Jamu Base Buduran</a>
                        </h4>
                        <p>Jl. Langgar Panggung, Sawahan, Buduran, Kec. Buduran, Kabupaten Sidoarjo, Jawa Timur 61252
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="outlet-item">
                        <h4>
                            <a class="text-secondary" href="" id="unair-link">
                                Cafe Love Jamu Farmasi Universitas Airlangga</a>
                        </h4>
                        <p>Jl. Mulyorejo, Mulyorejo, Surabaya,
                            East Java 60115
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                    <div class="outlet-item">
                        <h4>
                            <a class="text-secondary" href="" id="ubc-link">
                                Cafe Love Jamu UBC</a>
                        </h4>
                        <p>Jl. Raya Kalirungkut, Kali Rungkut, Kec. Rungkut, Surabaya, Jawa Timur 60293
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <div class="outlet-item">
                        <h4>
                            <a class="text-secondary" href="" id="ubaya-link">
                                Cafe Love Jamu Universitas Surabaya</a>
                        </h4>
                        <p>Jl. Raya Kalirungkut, Kali Rungkut, Kec. Rungkut, Surabaya, Jawa Timur 60293
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="outlet-item">
                        <h4>
                            <a class="text-secondary" href="" id="ums-link">
                                Cafe Love Jamu Universitas Muhammadiyah Surabaya</a>
                        </h4>
                        <p>Jl. Raya Sutorejo No.73, Dukuh Sutorejo, Kec. Mulyorejo, Surabaya, Jawa Timur 60113
                        </p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                    <div class="outlet-item">
                        <h4>
                            <a class="text-secondary" href="" id="unej-link">
                                Cafe Love Jamu Farmasi Universitas Negeri Jember</a>
                        </h4>
                        <p>Jl. Krajan Timur, Sumbersari, Kec. Sumbersari, Kabupaten Jember, Jawa Timur 68121
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Start -->
    @include('home.footer')
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>

    <!-- Leaflet -->
    <script>
        var map = L.map('map').setView([-7.4687, 112.739], 8);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        const data = {
            buduran: {
                coords: [-7.42881, 112.72292],
                address: 'Cafe Love Jamu Buduran',
            },
            unair: {
                coords: [-7.26673, 112.78461],
                address: "Cafe Love Jamu FF Unair",
            },
            ubc: {
                coords: [-7.32065, 112.76738],
                address: "Cafe Love Jamu UBC",
            },
            ubaya: {
                coords: [-7.31983, 112.76790],
                address: "Cafe Love Jamu Ubaya",
            },
            ums: {
                coords: [-7.26056, 112.78968],
                address: "Cafe Love Jamu UMS",
            },
            unej: {
                coords: [-8.16216, 113.71538],
                address: "Cafe Love FF Unej",
            }
        }

        for (let key in data) {

            const cafe = data[key];

            L.marker(cafe.coords, )
                .bindPopup(`<a href="" style="color: black">${cafe.address}</a>`)
                .addTo(map);

        }

        document.getElementById('buduran-link').addEventListener('click', function(e) {
            e.preventDefault();
            map.flyTo(data.buduran.coords, 18, {
                duration: 2
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        document.getElementById('unair-link').addEventListener('click', function(e) {
            e.preventDefault();
            map.flyTo(data.unair.coords, 18, {
                duration: 2
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        document.getElementById('ubc-link').addEventListener('click', function(e) {
            e.preventDefault();
            map.flyTo(data.ubc.coords, 18, {
                duration: 2
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        document.getElementById('ubaya-link').addEventListener('click', function(e) {
            e.preventDefault();
            map.flyTo(data.ubaya.coords, 18, {
                duration: 2
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        document.getElementById('ums-link').addEventListener('click', function(e) {
            e.preventDefault();
            map.flyTo(data.ums.coords, 18, {
                duration: 2
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
        document.getElementById('unej-link').addEventListener('click', function(e) {
            e.preventDefault();
            map.flyTo(data.unej.coords, 18, {
                duration: 2
            });

            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    </script>

    <!-- JavaScript Libraries -->
    {{-- <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script> --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="home/lib/wow/wow.min.js"></script>
    <script src="home/lib/easing/easing.min.js"></script>
    <script src="home/lib/waypoints/waypoints.min.js"></script>
    <script src="home/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="home/lib/counterup/counterup.min.js"></script>
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>

    <script>
        $(document).ready(function() {
            // Untuk toggle navbar
            $(".navbar-toggler").click(function() {
                $(".collapse").toggleClass("show");
            });

            // Untuk dropdown
            $(".nav-item.dropdown").hover(function() {
                $(this).find('.dropdown-menu').first().stop(true, true).slideDown(150);
            }, function() {
                $(this).find('.dropdown-menu').first().stop(true, true).slideUp(105);
            });
        });
    </script>

    <!-- Template Javascript -->
    <script src="home/js/main.js"></script>

</body>

</html>
