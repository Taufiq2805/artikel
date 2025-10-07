<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>User</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Dewi
  * Template URL: https://bootstrapmade.com/dewi-free-multi-purpose-html-template/
  * Updated: Aug 07 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">

  <!-- Header -->
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">
      <div class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">News</h1>
</div>
      @include('layouts.part2.navbar')
    </div>
  </header>

  <!-- Main Content -->
  <main class="main">

    <!-- Hero Section -->
    <section id="beranda" class="hero section dark-background">
      <img src="assets/img/hero-bg.jpg" alt="" data-aos="fade-in">
      <div class="container d-flex flex-column align-items-center">
        <h2 data-aos="fade-up" data-aos-delay="100">SELAMAT DATANG DI WEB BERITA</h2>
        <p data-aos="fade-up" data-aos-delay="200">Berita Seputar Ekonomi</p>
        <div class="d-flex mt-4" data-aos="fade-up" data-aos-delay="300">
          <a href="#beritabaru" class="btn-get-started">Jelajahi Artikel</a>
        </div>
      </div>
    </section>

    <!-- Stats Section -->
  <section id="beritafilter" class="services section">
      <div class="container section-title" data-aos="fade-up">
         <p>Filter Berita</p>
        @include('layouts.part2.filter')
      </div>
    </section>

    <!-- Berita Baru Section -->
    <section id="beritabaru" class="services section">
      <div class="container section-title" data-aos="fade-up">
        <p>Berita Terbaru</p>
      </div>
      @include('layouts.part2.artikel')
    </section>

    <!-- Berita Lainya Section -->
    <section id="beritalainya" class="team section light-background">
      <div class="container section-title" data-aos="fade-up">
        <p>Berita Lainya</p>
      </div>
      @include('layouts.part2.artikel2')
    </section>

  </main>

  <!-- Footer -->
  @include('layouts.part2.footer')

  <!-- Scroll Top Button -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

  <!-- Filtering Script -->
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const filterButtons = document.querySelectorAll('.filter-btn');
      const products = document.querySelectorAll('.single-produk');
      const noProductsMessage = document.getElementById('no-products');

      function filterProducts(filter) {
        let visibleCount = 0;
        products.forEach(product => {
          const productKategori = product.getAttribute('data-kategori');
          if (filter === 'all' || filter === productKategori) {
            product.style.display = 'block';
            visibleCount++;
          } else {
            product.style.display = 'none';
          }
        });

        noProductsMessage.style.display = visibleCount === 0 ? 'block' : 'none';
      }

      filterButtons.forEach(button => {
        button.addEventListener('click', function () {
          const selectedFilter = this.getAttribute('data-filter');
          filterProducts(selectedFilter);
        });
      });

      // Default filter on page load
      filterProducts('all');
    });
  </script>

</body>

</html>
