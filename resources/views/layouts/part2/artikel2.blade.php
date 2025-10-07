 <section id="testimonials" class="testimonials section dark-background">

      <img src="assets/img/testimonials-bg.jpg" class="testimonials-bg" alt="">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">
            @foreach($beritaLainya as $data)
            <div class="swiper-slide">
              <div class="testimonial-item">
                <img src="{{asset('storage/artikel/'.$data->foto)}}" class="testimonial-img" alt="">
                <h3>{{ $data->judul }}</h3>
                    <a href="{{ route('tampilan', ['id' => $data->id]) }}" class="stretched-link"></a>
                <h4>#{{ $data->kategori->kategori }}</h4>
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>{{Str::limit($data->deskripsi, 50)}}</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
              </div>
            </div>
            @endforeach
          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section>