<!DOCTYPE html>
<html lang="en">

<!-- Head Start -->
@include('home.head')
<!-- Head End -->

<body>

    <!-- Navbar Start -->
    @include('home.navbar')
    <!-- Navbar End -->


    <!-- Tagline Start -->
    @include('home.tagline')
    <!-- Tagline End -->


    <!-- Service Start -->
    @include('home.service')
    <!-- Service End -->


    <!-- Rekomend Start -->
    @include('home.promo')
    <!-- Rekomend End -->


    <!-- Caption Start -->
    @include('home.caption')
    <!-- Caption End -->


    <!-- Footer Start -->
    @include('home.footer')
    <!-- Footer End -->

    <!-- Back to Top -->
    <a href="" class="btn btn-lg btn-primary btn-lg-square rounded-circle back-to-top"><i
            class="bi bi-arrow-up"></i></a>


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
