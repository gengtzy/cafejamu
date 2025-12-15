<!DOCTYPE html>
<html lang="en">

<!-- Head Start -->
@include('home.head')
<!-- Head End -->

<body>


    <!-- Navbar Start -->
    @include('home.navbar')
    <!-- Navbar End -->

    <div class="container-xxl py-6">
        <div class="container">
            <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                <p class="d-inline-block border border-secondary rounded text-secondary fw-semi-bold py-1 px-3">Siapa
                    aja sih sosok di
                    balik Cafe Love Jamu?</p>
                <h1 class="display-5 mb-5" style="color: var(--secondary)">Team Love Jamu Cafe</h1>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <div class="team-item">
                        <img class="img-fluid rounded" src="home/img/kepo.png" alt="">
                        <div class="team-text">
                            <h4 class="mb-0">Ita Tresnowati,S.Si,Apt.</h4>
                            <div class="team-social d-flex mb-n1">
                                <h4 class="mt-1 mb-0 ms-3">Founder</h4>
                                <a class="btn btn-square rounded-circle mx-2"
                                    href="https://www.instagram.com/ggngpjip_?igsh=cGxmeDMyeml5MHl2"><i
                                        class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="team-item">
                        <img class="img-fluid rounded" src="home/img/kepo.png" alt="">
                        <div class="team-text">
                            <h4 class="mb-0">Ariel Dwi Puspitawati,S.Si,Apt.</h4>
                            <div class="team-social d-flex mb-n1">
                                <h4 class="mt-1 mb-0 ms-3">Founder</h4>
                                <a class="btn btn-square rounded-circle mx-2"
                                    href="https://www.instagram.com/ggngpjip_?igsh=cGxmeDMyeml5MHl2"><i
                                        class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                    <div class="team-item">
                        <img class="img-fluid rounded" src="home/img/kepo.png" alt="">
                        <div class="team-text">
                            <h4 class="mb-0">Ikbal Sigih Setia</h4>
                            <div class="team-social d-flex mb-n1">
                                <h4 class="mt-1 mb-0 ms-3">Founder</h4>
                                <a class="btn btn-square rounded-circle mx-2"
                                    href="https://www.instagram.com/ggngpjip_?igsh=cGxmeDMyeml5MHl2"><i
                                        class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800">
                    <div class="team-item">
                        <img class="img-fluid rounded" src="home/img/kepo.png" alt="">
                        <div class="team-text">
                            <h4 class="mb-0 mt-2">Riska</h4>
                            <div class="team-social d-flex mb-n1">
                                <h4 class="mt-1 mb-0 ms-3">Barista</h4>
                                <a class="btn btn-square rounded-circle mx-2"
                                    href="https://www.instagram.com/ggngpjip_?igsh=cGxmeDMyeml5MHl2"><i
                                        class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="200">
                    <div class="team-item">
                        <img class="img-fluid rounded" src="home/img/kepo.png" alt="">
                        <div class="team-text">
                            <h4 class="mb-0 mt-2">Ageng</h4>
                            <div class="team-social d-flex mb-n1">
                                <h4 class="mt-1 mb-0 ms-3">Barista</h4>
                                <a class="btn btn-square rounded-circle mx-2"
                                    href="https://www.instagram.com/ggngpjip_?igsh=cGxmeDMyeml5MHl2"><i
                                        class="fab fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                    <div class="team-item">
                        <img class="img-fluid rounded" src="home/img/kepo.png" alt="">
                        <div class="team-text">
                            <h4 class="mb-0 mt-2">Shalum</h4>
                            <div class="team-social d-flex mb-n1">
                                <h4 class="mt-1 mb-0 ms-3">Barista</h4>
                                <a class="btn btn-square rounded-circle mx-2"
                                    href="https://www.instagram.com/ggngpjip_?igsh=cGxmeDMyeml5MHl2"><i
                                        class="fab fa-instagram"></i></a>
                            </div>
                        </div>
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
