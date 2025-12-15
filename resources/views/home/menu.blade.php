<!DOCTYPE html>
<html lang="en">

<!-- Head Start -->
@include('home.head')
<!-- Head End -->

<body>


    <!-- Navbar Start -->
    @include('home.navbar')
    <!-- Navbar End -->

    <div class="container-xxl pt-0 pb-5">
        <section class="section courses" id="courses">
            <div class="container">
                <div class="text-center mx-auto wow fadeInUp" data-wow-delay="0.1s" style="max-width: 600px;">
                    <p class="d-inline-block border border-secondary rounded text-secondary fw-semi-bold py-1 px-3">
                        Apa saja sih varian menu di Cafe Love Jamu</p>
                    <h1 class="display-5 mb-5" style="color: var(--secondary)">Menu Cafe Love Jamu</h1>
                </div>
                <ul class="event_filter wow fadeInUp" data-wow-delay="0.1s">
                    <li>
                        <a class="is_active" href="#!" data-filter="*">Show All</a>
                    </li>
                    <li>
                        <a href="#!" data-filter=".original">Original</a>
                    </li>
                    <li>
                        <a href="#!" data-filter=".susu">Susu</a>
                    </li>
                    <li>
                        <a href="#!" data-filter=".soda">Soda</a>
                    </li>
                    <li>
                        <a href="#!" data-filter=".lemon">Lemon</a>
                    </li>
                    <li>
                        <a href="#!" data-filter=".spesial">Spesial Menu</a>
                    </li>
                    <li>
                        <a href="#!" data-filter=".botol">Botol</a>
                    </li>
                </ul>
                <div class="row event_box">

                    @foreach ($originalMenus as $menu)
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 original"
                            data-aos="fade-up">
                            <div class="events_item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ asset('home/img-menu/' . $menu->gambar) }}"
                                            alt=""></a>
                                    <span class="category">Original</span>
                                    <span class="price">
                                        <h6>{{ $menu->harga }}</h6>
                                    </span>
                                </div>
                                <div class="down-content">
                                    <span class="author">{{ $menu->deskripsi }}</span>
                                    <h4>{{ $menu->nama }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @foreach ($susuMenus as $menu)
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6  susu"
                            data-aos="fade-up">
                            <div class="events_item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ asset('home/img-menu/' . $menu->gambar) }}"
                                            alt=""></a>
                                    <span class="category">Susu</span>
                                    <span class="price">
                                        <h6>{{ $menu->harga }}</h6>
                                    </span>
                                </div>
                                <div class="down-content">
                                    <span class="author">{{ $menu->deskripsi }}</span>
                                    <h4>{{ $menu->nama }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @foreach ($sodaMenus as $menu)
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 soda"
                            data-aos="fade-up">
                            <div class="events_item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ asset('home/img-menu/' . $menu->gambar) }}"
                                            alt=""></a>
                                    <span class="category">Soda</span>
                                    <span class="price">
                                        <h6>{{ $menu->harga }}</h6>
                                    </span>
                                </div>
                                <div class="down-content">
                                    <span class="author">{{ $menu->deskripsi }}</span>
                                    <h4>{{ $menu->nama }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach


                    @foreach ($lemonMenus as $menu)
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 lemon"
                            data-aos="fade-up">
                            <div class="events_item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ asset('home/img-menu/' . $menu->gambar) }}"
                                            alt=""></a>
                                    <span class="category">Soda</span>
                                    <span class="price">
                                        <h6>{{ $menu->harga }}</h6>
                                    </span>
                                </div>
                                <div class="down-content">
                                    <span class="author">{{ $menu->deskripsi }}</span>
                                    <h4>{{ $menu->nama }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @foreach ($spesialMenus as $menu)
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 spesial"
                            data-aos="fade-up">
                            <div class="events_item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ asset('home/img-menu/' . $menu->gambar) }}"
                                            alt=""></a>
                                    <span class="category">Soda</span>
                                    <span class="price">
                                        <h6>{{ $menu->harga }}</h6>
                                    </span>
                                </div>
                                <div class="down-content">
                                    <span class="author">{{ $menu->deskripsi }}</span>
                                    <h4>{{ $menu->nama }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @foreach ($botolMenus as $menu)
                        <div class="col-lg-4 col-md-6 align-self-center mb-30 event_outer col-md-6 botol"
                            data-aos="fade-up">
                            <div class="events_item">
                                <div class="thumb">
                                    <a href="#"><img src="{{ asset('home/img-menu/' . $menu->gambar) }}"
                                            alt=""></a>
                                    <span class="category">Soda</span>
                                    <span class="price">
                                        <h6>{{ $menu->harga }}</h6>
                                    </span>
                                </div>
                                <div class="down-content">
                                    <span class="author">{{ $menu->deskripsi }}</span>
                                    <h4>{{ $menu->nama }}</h4>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        </section>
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
    <script src="home/js/isotope.min.js"></script>
    <script src="home/js/main.js"></script>
</body>

</html>
