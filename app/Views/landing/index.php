<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index - BizLand Bootstrap Template</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="<?= base_url('frontend/assets/'); ?>img/favicon.png" rel="icon">
  <link href="<?= base_url('frontend/assets/'); ?>img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?= base_url('frontend/assets/'); ?>vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url('frontend/assets/'); ?>vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('frontend/assets/'); ?>vendor/aos/aos.css" rel="stylesheet">
  <link href="<?= base_url('frontend/assets/'); ?>vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?= base_url('frontend/assets/'); ?>vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?= base_url('frontend/assets/'); ?>css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: BizLand
  * Template URL: https://bootstrapmade.com/bizland-bootstrap-business-template/
  * Updated: Dec 05 2024 with Bootstrap v5.3.3
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="index-page">
  <header id="header" class="header sticky-top">
    <div class="topbar d-flex align-items-center">
      <div class="container d-flex justify-content-center justify-content-md-between">
        <div class="contact-info d-flex align-items-center">
          <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:contact@example.com">contact@example.com</a></i>
          <i class="bi bi-phone d-flex align-items-center ms-4"><span>+1 5589 55488 55</span></i>
        </div>
        <div class="social-links d-none d-md-flex align-items-center">
          <a href="#" class="twitter"><i class="bi bi-twitter-x"></i></a>
          <a href="#" class="facebook"><i class="bi bi-facebook"></i></a>
          <a href="#" class="instagram"><i class="bi bi-instagram"></i></a>
          <a href="#" class="linkedin"><i class="bi bi-linkedin"></i></a>
        </div>
      </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-center">

      <div class="container position-relative d-flex align-items-center justify-content-between">
        <a href="<?= base_url() ?>" class="logo">
  <h1><?= esc($settings['nama_toko'] ?? 'Urban Mart') ?></h1>
</a>
        <nav id="navmenu" class="navmenu">
          <ul>
            <li><a href="#hero" class="active">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#portfolio">Portfolio</a></li>
            <li><a href="#team">Team</a></li>
            <li><a href="#contact">Contact</a></li>
          </ul>
          <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
        </nav>
      </div>
    </div>
  </header>

  <main class="main">
    <!-- Hero Section -->
<section id="hero" class="hero section light-background">
  <div class="container">
    <div class="row gy-4">
      <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">

        <h2><?= esc($settings['hero_title']) ?></h2>
        <p><?= esc($settings['hero_desc']) ?></p>

        <div class="d-flex">
          <a href="#about" class="btn-get-started">
            <?= esc($web['hero_btn_text'] ?? 'Get Started') ?>
          </a>

          <?php if (!empty($web['hero_video'])): ?>
            <a href="<?= esc($web['hero_video']) ?>"
               class="glightbox btn-watch-video d-flex align-items-center"
               data-type="video">
              <i class="bi bi-play-circle"></i>
              <span>Watch Video</span>
            </a>
          <?php endif; ?>

        </div>
      </div>
    </div>
  </div>
</section>
<!-- /Hero Section -->


    <!-- About Section -->
<section id="about" class="about section light-background">
  <div class="container section-title">
    <h2>About</h2>
    <p><span>Find Out More</span>
      <<span class="description-title">
          <?= esc($about['subtitle'] ?? '') ?>
      </span>
    </p>
  </div>

  <div class="container">
    <div class="row gy-3">
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
        <img src="<?= base_url('frontend/assets/img/' . ($about['image'] ?? 'default.jpg')) ?>" alt="" class="img-fluid">
      </div>

      <div class="col-lg-6 d-flex flex-column justify-content-center">
        <h3><?= esc($about['title'] ?? '') ?></h3>
        <p><?= esc($about['description'] ?? '') ?></p>

        <ul>
          <li>
            <i class="bi bi-diagram-3"></i>
            <div>
              <h4><?= esc($about['point1_title']) ?></h4>
              <p><?= esc($about['point1_desc']) ?></p>
            </div>
          </li>
          <li>
            <i class="bi bi-fullscreen-exit"></i>
            <div>
              <h4><?= esc($about['point2_title']) ?></h4>
              <p><?= esc($about['point2_desc']) ?></p>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- /About Section -->


    <!-- Services Section -->
<section id="services" class="services section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2><?= esc($web['services_title'] ?? 'Services') ?></h2>
    <p>
      <span><?= esc($web['services_subtitle_1'] ?? 'Check Our') ?></span>
      <span class="description-title">
        <?= esc($web['services_subtitle_2'] ?? 'Services') ?>
      </span>
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">

      <?php if (!empty($services)): ?>
        <?php 
          $delay = 100;
          foreach ($services as $service): 
        ?>
          <div class="col-lg-4 col-md-6"
               data-aos="fade-up"
               data-aos-delay="<?= $delay ?>">

            <div class="service-item position-relative">
              <div class="icon">
                <i class="<?= esc($service['icon']) ?>"></i>
              </div>

              <a href="#" class="stretched-link">
                <h3><?= esc($service['title']) ?></h3>
              </a>

              <p><?= esc($service['description']) ?></p>
            </div>

          </div>
        <?php 
          $delay += 100;
          endforeach; 
        ?>
      <?php else: ?>
        <p class="text-center">Belum ada layanan.</p>
      <?php endif; ?>

    </div>
  </div>

</section>
<!-- /Services Section -->

<!-- Clients Section -->
    <section id="clients" class="clients section light-background">
      <div class="container" data-aos="zoom-in">
        <div class="section-title">
          <h2>Our Clients</h2>
        </div>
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
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 2,
                  "spaceBetween": 40
                },
                "480": {
                  "slidesPerView": 3,
                  "spaceBetween": 60
                },
                "640": {
                  "slidesPerView": 4,
                  "spaceBetween": 80
                },
                "992": {
                  "slidesPerView": 5,
                  "spaceBetween": 120
                },
                "1200": {
                  "slidesPerView": 6,
                  "spaceBetween": 120
                }
              }
            }
          </script>
          <div class="swiper-wrapper align-items-center">
            <!-- Ganti dengan logo klien Anda. Gunakan filter grayscale agar elegan -->
            <div class="swiper-slide"><img src="<?= base_url('frontend/assets/img/clients/client-1.png') ?>" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?= base_url('frontend/assets/img/clients/client-2.png') ?>" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?= base_url('frontend/assets/img/clients/client-3.png') ?>" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?= base_url('frontend/assets/img/clients/client-4.png') ?>" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?= base_url('frontend/assets/img/clients/client-5.png') ?>" class="img-fluid" alt=""></div>
            <div class="swiper-slide"><img src="<?= base_url('frontend/assets/img/clients/client-6.png') ?>" class="img-fluid" alt=""></div>
          </div>
        </div>

      </div>
    </section><!-- /Clients Section -->

    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section light-background">
      <div class="container" data-aos="fade-up">
        <div class="section-title">
          <h2>Testimonials</h2>
          <p><span>What they are saying about</span> <span class="description-title">Us</span></p>
        </div>

        <div class="swiper init-swiper" data-speed="600" data-delay="5000" data-breakpoints="{ &quot;320&quot;: { &quot;slidesPerView&quot;: 1, &quot;spaceBetween&quot;: 40 }, &quot;1200&quot;: { &quot;slidesPerView&quot;: 3, &quot;spaceBetween&quot;: 1 } }">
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
              },
              "breakpoints": {
                "320": {
                  "slidesPerView": 1,
                  "spaceBetween": 40
                },
                "1200": {
                  "slidesPerView": 3,
                  "spaceBetween": 20
                }
              }
            }
          </script>
          <div class="swiper-wrapper">

            <!-- Testimoni 1 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Sistem Kasir dari Urban Mart sangat membantu operasional toko kelontong saya. Laporannya lengkap dan mudah dipahami bahkan untuk orang awam.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="<?= base_url('frontend/assets/img/testimonials/testimonials-1.jpg') ?>" class="testimonial-img" alt="" onerror="this.src='https://via.placeholder.com/100'">
                <h3>Budi Santoso</h3>
                <h4>Pemilik Swalayan Modern</h4>
              </div>
            </div>

            <!-- Testimoni 2 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Jasa pembuatan website di sini sangat profesional. Timnya responsif dan hasil desain UI/UX-nya sangat modern sesuai keinginan kami.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="<?= base_url('frontend/assets/img/testimonials/testimonials-2.jpg') ?>" class="testimonial-img" alt="" onerror="this.src='https://via.placeholder.com/100'">
                <h3>Sarah Wijaya</h3>
                <h4>Marketing Manager</h4>
              </div>
            </div>

            <!-- Testimoni 3 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Aplikasi inventory yang dibuat sangat stabil. Stok barang jadi terkontrol rapi dan tidak ada lagi selisih hitungan gudang.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="<?= base_url('frontend/assets/img/testimonials/testimonials-3.jpg') ?>" class="testimonial-img" alt="" onerror="this.src='https://via.placeholder.com/100'">
                <h3>Amanda</h3>
                <h4>CEO Logistik Express</h4>
              </div>
            </div>

            <!-- Testimoni 4 -->
            <div class="swiper-slide">
              <div class="testimonial-item">
                <p>
                  <i class="bi bi-quote quote-icon-left"></i>
                  <span>Pelayanan after-sales yang luar biasa! Setiap ada kendala teknis langsung dibantu remote sampai beres. Sangat recommended.</span>
                  <i class="bi bi-quote quote-icon-right"></i>
                </p>
                <img src="<?= base_url('frontend/assets/img/testimonials/testimonials-4.jpg') ?>" class="testimonial-img" alt="" onerror="this.src='https://via.placeholder.com/100'">
                <h3>Steve</h3>
                <h4>Entrepreneur</h4>
              </div>
            </div>

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>
    </section><!-- /Testimonials Section -->

            <!-- Pricing Section -->
    <section id="pricing" class="pricing section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Pricing</h2>
        <p><span>Check our</span> <span class="description-title">Pricing</span></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-3">

          <!-- Paket 1 -->
          <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="100">
            <div class="pricing-item">
              <h3>Landing Page</h3>
              <h4><sup>Rp</sup>1.5jt<span> / web</span></h4>
              <ul>
                <li>One Page Website</li>
                <li>Design Modern & Responsif</li>
                <li>Gratis Domain .com (1 thn)</li>
                <li>Gratis Hosting (1 thn)</li>
                <li class="na">Sistem Login / Admin</li>
              </ul>
              <div class="btn-wrap">
                <a href="#contact" class="btn-buy">Buy Now</a>
              </div>
            </div>
          </div><!-- End Pricing Item -->

          <!-- Paket 2 (Featured) -->
          <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <div class="pricing-item featured">
              <h3>Company Profile</h3>
              <h4><sup>Rp</sup>3.5jt<span> / web</span></h4>
              <ul>
                <li>Hingga 5 Halaman</li>
                <li>Design Premium & SEO Basic</li>
                <li>Gratis Domain & Hosting</li>
                <li>Fitur Blog / Berita</li>
                <li>Admin Panel CMS</li>
              </ul>
              <div class="btn-wrap">
                <a href="#contact" class="btn-buy">Buy Now</a>
              </div>
            </div>
          </div><!-- End Pricing Item -->

          <!-- Paket 3 -->
          <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="pricing-item">
              <h3>Sistem Kasir (POS)</h3>
              <h4><sup>Rp</sup>5jt<span> / lisensi</span></h4>
              <ul>
                <li>Manajemen Stok & Transaksi</li>
                <li>Laporan Keuangan Otomatis</li>
                <li>Support Printer Thermal</li>
                <li>Multi User (Kasir & Admin)</li>
                <li>Garansi Error 1 Tahun</li>
              </ul>
              <div class="btn-wrap">
                <a href="#contact" class="btn-buy">Buy Now</a>
              </div>
            </div>
          </div><!-- End Pricing Item -->

          <!-- Paket 4 -->
          <div class="col-xl-3 col-lg-6" data-aos="fade-up" data-aos-delay="400">
            <div class="pricing-item">
              <span class="advanced">Custom</span>
              <h3>Custom App</h3>
              <h4><sup>Mulai</sup>10jt<span> / project</span></h4>
              <ul>
                <li>Sistem ERP / Gudang / HRD</li>
                <li>Aplikasi Android / iOS</li>
                <li>Integrasi API & Payment</li>
                <li>Dedicated Cloud Server</li>
                <li>Priority Support 24/7</li>
              </ul>
              <div class="btn-wrap">
                <a href="#contact" class="btn-buy">Contact Us</a>
              </div>
            </div>
          </div><!-- End Pricing Item -->

        </div>

      </div>

    </section><!-- /Pricing Section -->

    <!-- Portfolio Section -->
    <section id="portfolio" class="portfolio section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
        <p><span>Check Our&nbsp;</span> <span class="description-title">Portfolio</span></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">
          <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
            <li data-filter="*" class="filter-active">All</li>
            <!-- Filter Baru yang Lebih Relevan -->
            <li data-filter=".filter-web">Website</li>
            <li data-filter=".filter-system">Sistem/App</li>
            <li data-filter=".filter-app">Mobile</li>
            <li data-filter=".filter-design">UI/UX</li>
          </ul><!-- End Portfolio Filters -->

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <?php if(!empty($portfolio)): ?>
                <!-- LOOPING DATA DARI DATABASE -->
                <?php foreach($portfolio as $item): ?>
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-<?= esc($item['category']) ?>">
                  
                  <!-- Gambar Dinamis (Menggunakan path gaya Anda) -->
                  <img src="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/<?= esc($item['image']) ?>" class="img-fluid" alt="<?= esc($item['title']) ?>">
                  
                  <div class="portfolio-info">
                    <h4><?= esc($item['title']) ?></h4>
                    <p><?= ucfirst($item['category']) ?></p>
                    
                    <!-- Link Zoom (Lightbox) -->
                    <a href="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/<?= esc($item['image']) ?>" title="<?= esc($item['title']) ?>" data-gallery="portfolio-gallery-<?= esc($item['category']) ?>" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    
                    <!-- Link Detail (Statis ke portfolio-details.html) -->
                    <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div><!-- End Portfolio Item -->
                <?php endforeach; ?>

            <?php else: ?>
                <!-- FALLBACK: JIKA DATABASE KOSONG, TAMPILKAN STATIC ASLI ANDA -->
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                  <img src="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/masonry-portfolio-1.jpg" class="img-fluid" alt="">
                  <div class="portfolio-info">
                    <h4>App 1</h4>
                    <p>Lorem ipsum, dolor sit</p>
                    <a href="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/masonry-portfolio-1.jpg" title="App 1" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                  <img src="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/masonry-portfolio-2.jpg" class="img-fluid" alt="">
                  <div class="portfolio-info">
                    <h4>Product 1</h4>
                    <p>Lorem ipsum, dolor sit</p>
                    <a href="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/masonry-portfolio-2.jpg" title="Product 1" data-gallery="portfolio-gallery-product" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>

                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                  <img src="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/masonry-portfolio-3.jpg" class="img-fluid" alt="">
                  <div class="portfolio-info">
                    <h4>Branding 1</h4>
                    <p>Lorem ipsum, dolor sit</p>
                    <a href="<?= base_url('frontend/assets/'); ?>img/masonry-portfolio/masonry-portfolio-3.jpg" title="Branding 1" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                    <a href="portfolio-details.html" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                  </div>
                </div>
            <?php endif; ?>

          </div><!-- End Portfolio Container -->

        </div>

      </div>

    </section><!-- /Portfolio Section -->
    <!-- Team Section -->
<section id="team" class="team section light-background">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2><?= esc($web['team_title'] ?? 'Team') ?></h2>
    <p>
      <span><?= esc($web['team_subtitle_1'] ?? 'Our Hardworking') ?></span>
      <span class="description-title">
        <?= esc($web['team_subtitle_2'] ?? 'Team') ?>
      </span>
    </p>
  </div>

  <div class="container">
    <div class="row gy-4">

      <?php if (!empty($team)): ?>
        <?php 
          $delay = 100;
          foreach ($team as $member): 
        ?>
          <div class="col-lg-3 col-md-6 d-flex align-items-stretch"
               data-aos="fade-up"
               data-aos-delay="<?= $delay ?>">

            <div class="team-member">
              <div class="member-img">
                <img src="<?= base_url('uploads/team/' . ($member['image'] ?? 'default.jpg')) ?>"
                     class="img-fluid" alt="<?= esc($member['name']) ?>">

                <div class="social">
                  <?php if (!empty($member['twitter'])): ?>
                    <a href="<?= esc($member['twitter']) ?>"><i class="bi bi-twitter-x"></i></a>
                  <?php endif; ?>
                  <?php if (!empty($member['facebook'])): ?>
                    <a href="<?= esc($member['facebook']) ?>"><i class="bi bi-facebook"></i></a>
                  <?php endif; ?>
                  <?php if (!empty($member['instagram'])): ?>
                    <a href="<?= esc($member['instagram']) ?>"><i class="bi bi-instagram"></i></a>
                  <?php endif; ?>
                  <?php if (!empty($member['linkedin'])): ?>
                    <a href="<?= esc($member['linkedin']) ?>"><i class="bi bi-linkedin"></i></a>
                  <?php endif; ?>
                </div>

              </div>

              <div class="member-info">
                <h4><?= esc($member['name']) ?></h4>
                <span><?= esc($member['role']) ?></span>
              </div>
            </div>

          </div>
        <?php 
          $delay += 100;
          endforeach; 
        ?>
      <?php else: ?>
        <p class="text-center">Belum ada anggota tim.</p>
      <?php endif; ?>

    </div>
  </div>

</section>
<!-- /Team Section -->

    
    <!-- Faq Section -->
     <section id="faq" class="faq section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>F.A.Q</h2>
        <p><span>Pertanyaan yang Sering</span> <span class="description-title">Diajukan</span></p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row justify-content-center">

          <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

            <div class="faq-container">

              <!-- Pertanyaan 1 -->
              <div class="faq-item faq-active">
                <h3>Apakah Sistem Kasir ini ada biaya langganan bulanan?</h3>
                <div class="faq-content">
                  <p>
                    Tidak. Untuk paket standar, kami menerapkan sistem <strong>Beli Putus (One-Time Purchase)</strong>. Anda cukup bayar sekali untuk penggunaan selamanya. Namun, jika Anda membutuhkan layanan Cloud Server untuk akses online dari mana saja, akan ada biaya server tahunan yang sangat terjangkau.
                  </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- Pertanyaan 2 -->
              <div class="faq-item">
                <h3>Berapa lama waktu pengerjaan pembuatan Website Company Profile?</h3>
                <div class="faq-content">
                  <p>
                    Waktu pengerjaan bervariasi tergantung kompleksitas fitur dan kelengkapan materi dari klien. Rata-rata kami menyelesaikan website standar dalam waktu <strong>7 - 14 hari kerja</strong>, sudah termasuk revisi, setup domain, dan hosting.
                  </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- Pertanyaan 3 -->
              <div class="faq-item">
                <h3>Apakah saya mendapatkan garansi dan support teknis?</h3>
                <div class="faq-content">
                  <p>
                    Tentu saja! Kami memberikan <strong>Garansi Bug/Error selama 1 Tahun</strong>. Tim support kami juga siap membantu Anda via WhatsApp atau Remote Desktop jika Anda mengalami kendala operasional saat menggunakan sistem kami.
                  </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- Pertanyaan 4 -->
              <div class="faq-item">
                <h3>Bisakah aplikasi dikustomisasi sesuai kebutuhan bisnis saya?</h3>
                <div class="faq-content">
                  <p>
                    Bisa. Kami adalah Software House developer, bukan sekadar reseller. Kami bisa memodifikasi fitur sistem kasir atau website sesuai dengan alur bisnis unik Anda dengan biaya penyesuaian (custom) yang disepakati di awal.
                  </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

              <!-- Pertanyaan 5 -->
              <div class="faq-item">
                <h3>Apakah data penjualan saya aman?</h3>
                <div class="faq-content">
                  <p>
                    Sangat aman. Database tersimpan di komputer/server Anda sendiri (untuk versi Offline) atau di Private Cloud Server (untuk versi Online). Kami juga menyediakan fitur <strong>Auto-Backup</strong> database secara berkala untuk mencegah kehilangan data.
                  </p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><!-- End Faq item-->

            </div>

          </div><!-- End Col -->

        </div>

      </div>

    </section><!-- /FAQ Section -->

    <!-- Contact Section -->
 <section id="contact" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p><span>Contact Us</span></p>
      </div>

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-5">

            <div class="info-wrap">
              <!-- ALAMAT DINAMIS -->
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                <i class="bi bi-geo-alt flex-shrink-0"></i>
                <div>
                  <h3>Address</h3>
                  <p><?= $settings['contact_address'] ?? 'Alamat belum diatur' ?></p>
                </div>
              </div><!-- End Info Item -->

              <!-- TELEPON DINAMIS -->
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                <i class="bi bi-telephone flex-shrink-0"></i>
                <div>
                  <h3>Call Us</h3>
                  <p><?= $settings['contact_phone'] ?? '-' ?></p>
                </div>
              </div><!-- End Info Item -->

              <!-- EMAIL DINAMIS -->
              <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                <i class="bi bi-envelope flex-shrink-0"></i>
                <div>
                  <h3>Email Us</h3>
                  <p><?= $settings['contact_email'] ?? '-' ?></p>
                </div>
              </div><!-- End Info Item -->

              <!-- GOOGLE MAPS DINAMIS -->
              <div class="mt-4" data-aos="fade-up" data-aos-delay="500">
                <?php if (!empty($settings['contact_map'])): ?>
                    <div class="google-map-container" style="width: 100%; height: 300px; overflow: hidden; border-radius: 10px;">
                        <!-- Menampilkan iframe dari database -->
                        <?= $settings['contact_map'] ?> 
                    </div>
                    <style>
                        /* Memastikan iframe responsif */
                        .google-map-container iframe {
                            width: 100% !important;
                            height: 300px !important;
                            border: 0;
                        }
                    </style>
                <?php else: ?>
                    <!-- Default Map (New York) jika belum diisi -->
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d48389.783e4!2d-74.006138!3d40.710059!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25a22a3bda30d%3A0xb89d1fe6bc499443!2sDowntown%20Conference%20Center!5e0!3m2!1sen!2sus!4v1676961268712!5m2!1sen!2sus" 
                        frameborder="0" style="border:0; width: 100%; height: 300px; border-radius: 10px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                <?php endif; ?>
              </div>

            </div>
          </div>

          <div class="col-lg-7">
            
            <!-- TAMPILKAN PESAN SUKSES/GAGAL DI SINI -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-1"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-octagon me-1"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- FORM START -->
            <!-- PENTING: Saya ubah class 'php-email-form' menjadi 'contact-form-custom' -->
            <!-- Tujuannya agar JS bawaan template (validate.js) TIDAK mencegat form ini -->
            <form action="<?= site_url('contact/send') ?>" method="post" class="contact-form-custom p-4 shadow-sm bg-white" data-aos="fade-up" data-aos-delay="200" style="border-radius: 8px;">
              
              <!-- Token Keamanan Wajib -->
              <?= csrf_field() ?>

              <div class="row gy-4">

                <div class="col-md-6">
                  <label class="pb-2 fw-bold">Your Name</label>
                  <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required>
                </div>

                <div class="col-md-6">
                  <label class="pb-2 fw-bold">Your Email</label>
                  <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
                </div>

                <div class="col-md-12">
                  <label class="pb-2 fw-bold">Subject</label>
                  <input type="text" name="subject" class="form-control" placeholder="Judul Pesan" required>
                </div>

                <div class="col-md-12">
                  <label class="pb-2 fw-bold">Message</label>
                  <textarea name="message" rows="6" class="form-control" placeholder="Tulis pesan Anda di sini..." required></textarea>
                </div>

                <div class="col-md-12 text-center mt-4">
                  <button type="submit" class="btn btn-primary px-5 py-2">Send Message</button>
                </div>

              </div>
            </form>
            <!-- FORM END -->

          </div><!-- End Contact Form -->

        </div>

      </div>

    </section><!-- /Contact Section -->
    
</main>

<!-- ======= Footer ======= -->
<footer id="footer" class="footer">

    <div class="footer-newsletter">
      <div class="container">
        <div class="row justify-content-center text-center">
          <div class="col-lg-6">
            <h4>Join Our Newsletter</h4>
            <p>Subscribe to our newsletter and receive the latest news about our products and services!</p>
            <form action="forms/newsletter.php" method="post" class="php-email-form">
              <div class="newsletter-form"><input type="email" name="email"><input type="submit" value="Subscribe"></div>
              <div class="loading">Loading</div>
              <div class="error-message"></div>
              <div class="sent-message">Your subscription request has been sent. Thank you!</div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="<?= base_url() ?>" class="d-flex align-items-center">
            <!-- Nama Toko Dinamis -->
            <span class="sitename"><?= $settings['nama_toko'] ?? 'BizLand' ?></span>
          </a>
          <div class="footer-contact pt-3">
            <!-- Alamat Dinamis -->
            <p><?= $settings['contact_address'] ?? 'Alamat belum diatur' ?></p>
            
            <!-- Telepon & Email Dinamis -->
            <p class="mt-3"><strong>Phone:</strong> <span><?= $settings['contact_phone'] ?? '-' ?></span></p>
            <p><strong>Email:</strong> <span><?= $settings['contact_email'] ?? '-' ?></span></p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Home</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#about">About us</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#services">Services</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Terms of service</a></li>
          </ul>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Web Design</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Web Development</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Product Management</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Marketing</a></li>
          </ul>
        </div>

        <div class="col-lg-4 col-md-12">
          <h4>Follow Us</h4>
          <p>Cras fermentum odio eu feugiat lide par naso tierra videa magna derita valies</p>
          <div class="social-links d-flex">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>© <span>Copyright</span> <strong class="px-1 sitename"><?= $settings['nama_toko'] ?? 'BizLand' ?></strong> <span>All Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

</footer>
  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
  </div>

  <!-- Vendor JS Files -->
  <script src="<?= base_url('frontend/assets/'); ?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/php-email-form/validate.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/aos/aos.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/waypoints/noframework.waypoints.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="<?= base_url('frontend/assets/'); ?>vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="<?= base_url('frontend/assets/'); ?>js/main.js"></script>

</body>

</html>