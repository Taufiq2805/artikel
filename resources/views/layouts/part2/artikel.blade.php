 <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-5">
        @foreach($beritaBaru as $data)
          <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="service-item">
              <div class="img">
                <img src="{{asset('storage/artikel/'.$data->foto)}}" class="img-fluid" alt="">
              </div>
              <div class="details position-relative">
                <div class="icon">
                  <i class="bi bi-activity"></i>
                </div>
                <a href="{{ route('tampilan', ['id' => $data->id]) }}" class="stretched-link">
                  <h3>{{Str::limit($data->judul, 16)}}</h3>
                </a>
                 <p>#{{ $data->kategori->kategori }}</p>
                <p>{{Str::limit($data->deskripsi, 50)}}</p>
              </div>
            </div>
          </div>
        @endforeach
        </div>

      </div>