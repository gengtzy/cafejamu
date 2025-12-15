<div class="container-xxl py-5">
    <div class="container">
        <div class="text-center mx-auto" data-aos="fade-up">
            <p class="d-inline-block border border-secondary rounded text-secondary fw-semi-bold py-1 px-3">Apa aja sih
                promo menarik di Cafe Love Jamu</p>
            <h1 class="display-5 mb-5" style="color: var(--secondary)">Promo Menarik Di Cafe Love Jamu</h1>
        </div>
        <div class="owl-carousel project-carousel">
            @foreach ($data as $data)
                <div class="project-item pe-5 pb-5" data-aos="fade-up" data-aos-duration="1000">
                    <div class="project-img mb-3">
                        <img class="img-fluid rounded" src="{{ asset('home/img-promo/' . $data->gambar) }}"
                            alt="">
                        <a></a>
                    </div>
                    <div class="project-title">
                        <h4 class="mb-0">{{ $data->nama_promo }}</h4>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
