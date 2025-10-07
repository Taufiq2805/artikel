<div class="row">
  <form method="GET" action="{{ url('/') }}" class="d-flex flex-wrap align-items-center gap-2 mb-3">
    
    <!-- Tombol Semua -->
    <div class="col-md-1 col-sm-2">
     <button class="filter-btn btn btn-outline-dark" data-filter="all">Semua</button>
    </div>

    <!-- Tombol Berdasarkan Kategori -->
    @foreach ($kategori as $data)
      <div class="col-md-2 col-sm-2">
        <button type="submit" name="id_kategori" value="{{ $data->id }}" class="filter-btn btn btn-warning">
          {{ $data->kategori }}
        </button>
      </div>
    @endforeach
  </form>
</div>


    <div class="d-flex overflow-auto gap-4 pb-2" style="scroll-snap-type: x mandatory;">
    @foreach($filterArtikel as $data)
    <div class="flex-shrink-0" style="width: 300px; scroll-snap-align: start;" data-aos="zoom-in" data-aos-delay="200">
      <div class="service-item">
        <div class="img">
          <img src="{{ asset('storage/artikel/'.$data->foto) }}" class="img-fluid" alt="">
        </div>
        <div class="details position-relative">
          <div class="icon">
            <i class="bi bi-activity"></i>
          </div>
          <a href="{{ route('tampilan', ['id' => $data->id]) }}" class="stretched-link">
            <h3>{{ Str::limit($data->judul, 16) }}</h3>
          </a>
          <p>#{{ $data->kategori->kategori }}</p>
          <p>{{ Str::limit($data->deskripsi, 50) }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
