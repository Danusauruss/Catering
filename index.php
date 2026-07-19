<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/helpers.php';
$settings = fetch_settings($pdo);
$services = $pdo->query('SELECT * FROM services WHERE is_featured=1 ORDER BY id ASC')->fetchAll();
$packages = $pdo->query('SELECT * FROM packages ORDER BY is_popular DESC, id ASC LIMIT 6')->fetchAll();
$testimonials = $pdo->query('SELECT * FROM testimonials ORDER BY id DESC LIMIT 6')->fetchAll();
$gallery = $pdo->query('SELECT * FROM gallery ORDER BY id DESC LIMIT 8')->fetchAll();
$articles = $pdo->query('SELECT * FROM articles ORDER BY published_at DESC, id DESC LIMIT 3')->fetchAll();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e(setting('brand_name', 'Aflah Catering')) ?> — Catering Jogja Terpercaya</title>
  <meta name="description" content="Aflah Catering adalah catering Jogja terpercaya untuk prasmanan, nasi box, aqiqah, tumpeng, coffee break, gubugan, wedding catering, dan acara kantor.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>
  <div class="topbar py-2 d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center small">
      <div class="d-flex gap-4">
        <span><i class="bi bi-geo-alt me-1"></i><?= e(setting('address')) ?></span>
        <span><i class="bi bi-envelope me-1"></i><?= e(setting('email')) ?></span>
      </div>
      <a href="<?= e(wa_link()) ?>" class="topbar-link"><i class="bi bi-whatsapp me-1"></i><?= e(setting('phone')) ?></a>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg sticky-top navbar-glass">
    <div class="container">
      <a class="navbar-brand brand" href="#"><span>Aflah</span> Catering</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="#layanan">Layanan</a></li>
          <li class="nav-item"><a class="nav-link" href="#paket">Paket</a></li>
          <li class="nav-item"><a class="nav-link" href="#galeri">Galeri</a></li>
          <li class="nav-item"><a class="nav-link" href="#testimoni">Testimoni</a></li>
          <li class="nav-item"><a class="nav-link" href="#artikel">Artikel</a></li>
          <li class="nav-item"><a class="btn btn-maroon ms-lg-2" href="<?= e(wa_link()) ?>"><i class="bi bi-whatsapp me-1"></i>Konsultasi</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <header class="hero section-pad">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-6">
          <span class="eyebrow"><i class="bi bi-patch-check-fill"></i><?= e(setting('hero_badge')) ?></span>
          <h1><?= e(setting('hero_title')) ?></h1>
          <p class="lead text-muted-custom mt-3"><?= e(setting('hero_subtitle')) ?></p>
          <div class="d-flex flex-column flex-sm-row gap-3 mt-4">
            <a href="<?= e(wa_link('Halo Aflah Catering, saya ingin konsultasi paket catering untuk acara saya.')) ?>" class="btn btn-maroon btn-lg"><i class="bi bi-whatsapp me-2"></i>Konsultasi via WhatsApp</a>
            <a href="#paket" class="btn btn-outline-maroon btn-lg">Lihat Paket</a>
          </div>
          <div class="trust-row mt-5">
            <div><strong>Halal</strong><span>580 Menu Tersertifikasi Halal</span></div>
            <div><strong>Fleksibel</strong><span>Lauk bisa request</span></div>
            <div><strong>Jogja</strong><span>Untuk berbagai acara</span></div>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="hero-card">
            <img src="assets/img/hero-food.svg" alt="Hidangan catering premium Aflah Catering" class="img-fluid">
            <div class="floating-note shadow-sm">
              <i class="bi bi-star-fill"></i>
              <div><strong>Menu fresh harian</strong><small>Prasmanan, nasi box, aqiqah & wedding</small></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <main>
    <section id="layanan" class="section-pad bg-soft">
      <div class="container">
        <div class="section-head text-center mx-auto">
          <span class="eyebrow">Layanan Utama</span>
          <h2>Satu catering untuk banyak kebutuhan acara</h2>
          <p>Aflah Catering membantu acara keluarga, kantor, instansi, aqiqah, hingga pernikahan dengan menu yang bisa disesuaikan.</p>
        </div>
        <div class="row g-4 mt-4">
          <?php foreach ($services as $service): ?>
            <div class="col-md-6 col-lg-4">
              <article class="service-card h-100">
                <div class="icon"><i class="bi <?= e($service['icon']) ?>"></i></div>
                <h3><?= e($service['title']) ?></h3>
                <p><?= e($service['description']) ?></p>
                <a href="<?= e(wa_link('Halo Aflah Catering, saya ingin tanya layanan ' . $service['title'])) ?>">Tanya layanan <i class="bi bi-arrow-right"></i></a>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="paket" class="section-pad">
      <div class="container">
        <div class="section-head d-lg-flex justify-content-between align-items-end">
          <div>
            <span class="eyebrow">Paket Populer</span>
            <h2>Pilih paket yang paling dekat dengan kebutuhan Anda</h2>
          </div>
          <p class="mb-0">Harga bisa menyesuaikan jumlah tamu, menu, lokasi, dan konsep acara.</p>
        </div>
        <div class="row g-4 mt-4">
          <?php foreach ($packages as $package): ?>
            <div class="col-md-6 col-xl-3">
              <article class="package-card h-100">
                <?php if ($package['is_popular']): ?><span class="badge-popular">Populer</span><?php endif; ?>
                <img src="<?= e($package['image'] ?: 'assets/img/package-nasibox.svg') ?>" alt="<?= e($package['title']) ?>">
                <div class="p-4">
                  <span class="category"><?= e($package['category']) ?></span>
                  <h3><?= e($package['title']) ?></h3>
                  <div class="price"><?= e($package['price_label']) ?></div>
                  <p><?= e($package['description']) ?></p>
                  <ul>
                    <?php foreach (array_filter(explode("\n", $package['features'])) as $feature): ?>
                      <li><i class="bi bi-check2"></i><?= e($feature) ?></li>
                    <?php endforeach; ?>
                  </ul>
                  <a class="btn btn-outline-maroon w-100" href="<?= e(wa_link('Halo Aflah Catering, saya tertarik dengan ' . $package['title'])) ?>">Minta Penawaran</a>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="section-pad bg-maroon text-white">
      <div class="container">
        <div class="row g-4 align-items-center">
          <div class="col-lg-5">
            <span class="eyebrow light">Kenapa Aflah?</span>
            <h2>Catering yang terasa rapi sejak konsultasi sampai acara selesai</h2>
            <p class="text-white-75"><?= e(setting('about_short')) ?></p>
            <a href="<?= e(wa_link()) ?>" class="btn btn-gold mt-2"><i class="bi bi-whatsapp me-2"></i>Konsultasi Sekarang</a>
          </div>
          <div class="col-lg-7">
            <div class="row g-3">
              <div class="col-sm-6"><div class="feature-box"><i class="bi bi-shield-check"></i><h3>Halal & terpercaya</h3><p>Menu disiapkan dengan standar kebersihan dan rasa yang konsisten.</p></div></div>
              <div class="col-sm-6"><div class="feature-box"><i class="bi bi-sliders"></i><h3>Menu fleksibel</h3><p>Pilihan lauk, paket, dan konsep bisa menyesuaikan kebutuhan acara.</p></div></div>
              <div class="col-sm-6"><div class="feature-box"><i class="bi bi-clock-history"></i><h3>Tepat waktu</h3><p>Cocok untuk acara kantor, keluarga, instansi, hingga pernikahan.</p></div></div>
              <div class="col-sm-6"><div class="feature-box"><i class="bi bi-gem"></i><h3>Tampilan elegan</h3><p>Food presentation dibuat rapi agar acara terlihat lebih profesional.</p></div></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="galeri" class="section-pad">
      <div class="container">
        <div class="section-head text-center mx-auto">
          <span class="eyebrow">Galeri</span>
          <h2>Visual makanan yang membuat acara terasa lebih siap</h2>
          <p>Gunakan foto asli acara Anda di folder upload agar website semakin meyakinkan.</p>
        </div>
        <div class="gallery-grid mt-4">
          <?php foreach ($gallery as $item): ?>
            <figure>
              <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>">
              <figcaption><span><?= e($item['category']) ?></span><?= e($item['title']) ?></figcaption>
            </figure>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="testimoni" class="section-pad bg-soft">
      <div class="container">
        <div class="section-head text-center mx-auto">
          <span class="eyebrow">Testimoni</span>
          <h2>Dipercaya untuk berbagai acara</h2>
        </div>
        <div class="row g-4 mt-4">
          <?php foreach ($testimonials as $t): ?>
            <div class="col-md-4">
              <article class="testimonial-card h-100">
                <div class="stars"><?= str_repeat('★', max(1, min(5, (int)$t['rating']))) ?></div>
                <p>“<?= e($t['message']) ?>”</p>
                <strong><?= e($t['customer_name']) ?></strong>
                <span><?= e($t['customer_info']) ?></span>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section class="cta-band">
      <div class="container">
        <div class="cta-inner">
          <div>
            <span class="eyebrow light">Butuh rekomendasi menu?</span>
            <h2>Ceritakan acara Anda, kami bantu pilihkan paket yang paling sesuai.</h2>
          </div>
          <a href="<?= e(wa_link('Halo Aflah Catering, saya ingin konsultasi menu dan estimasi harga.')) ?>" class="btn btn-gold btn-lg"><i class="bi bi-whatsapp me-2"></i>Chat WhatsApp</a>
        </div>
      </div>
    </section>

    <section id="artikel" class="section-pad">
      <div class="container">
        <div class="section-head d-lg-flex justify-content-between align-items-end">
          <div><span class="eyebrow">Artikel</span><h2>Inspirasi acara dan pilihan menu</h2></div>
          <a href="<?= e(wa_link()) ?>" class="text-link">Tanya rekomendasi menu <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4 mt-4">
          <?php foreach ($articles as $article): ?>
            <div class="col-md-4">
              <article class="article-card h-100">
                <img src="<?= e($article['image'] ?: 'assets/img/article-office.svg') ?>" alt="<?= e($article['title']) ?>">
                <div class="p-4">
                  <small><?= e(date('d M Y', strtotime($article['published_at'] ?: $article['created_at']))) ?></small>
                  <h3><?= e($article['title']) ?></h3>
                  <p><?= e($article['excerpt']) ?></p>
                </div>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <section id="kontak" class="section-pad bg-soft">
      <div class="container">
        <div class="row g-4 align-items-stretch">
          <div class="col-lg-5">
            <div class="contact-card h-100">
              <span class="eyebrow">Kontak</span>
              <h2>Hubungi Aflah Catering</h2>
              <p>Siapkan jumlah tamu, tanggal acara, lokasi, dan kebutuhan menu. Tim Aflah Catering akan membantu memberikan rekomendasi paket.</p>
              <div class="contact-list">
                <a href="<?= e(wa_link()) ?>"><i class="bi bi-whatsapp"></i><?= e(setting('phone')) ?></a>
                <a href="mailto:<?= e(setting('email')) ?>"><i class="bi bi-envelope"></i><?= e(setting('email')) ?></a>
                <span><i class="bi bi-geo-alt"></i><?= e(setting('address')) ?></span>
              </div>
              <a href="<?= e(wa_link()) ?>" class="btn btn-maroon mt-4"><i class="bi bi-whatsapp me-2"></i>Konsultasi WhatsApp</a>
            </div>
          </div>
          <div class="col-lg-7">
            <iframe class="map" src="<?= e(setting('maps_embed')) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer py-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5">
          <a class="brand footer-brand" href="#"><span>Aflah</span> Catering</a>
          <p class="mt-3">Catering Jogja terpercaya untuk keluarga, kantor, instansi, aqiqah, dan pernikahan.</p>
        </div>
        <div class="col-6 col-lg-2"><h4>Menu</h4><a href="#layanan">Layanan</a><a href="#paket">Paket</a><a href="#galeri">Galeri</a></div>
        <div class="col-6 col-lg-2"><h4>Layanan</h4><a>Prasmanan</a><a>Nasi Box</a><a>Wedding</a></div>
        <div class="col-lg-3"><h4>Admin</h4><a href="admin/login.php">Login Admin</a><a href="<?= e(wa_link()) ?>">WhatsApp</a></div>
      </div>
      <hr>
      <div class="small d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>© <?= date('Y') ?> Aflah Catering. All rights reserved.</span>
        <span>Designed for modern F&B brand experience.</span>
      </div>
    </div>
  </footer>

  <a class="floating-wa" href="<?= e(wa_link()) ?>" aria-label="Chat WhatsApp"><i class="bi bi-whatsapp"></i></a>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/main.js"></script>
</body>
</html>
