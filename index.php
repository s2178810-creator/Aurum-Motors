<?php require_once __DIR__ . '/includes/site.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Aurum Motors — a curated collection of exceptional luxury and performance vehicles.">
  <title>Aurum Motors | Drive Extraordinary</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span><span>AURUM<span class="brand-sub">MOTORS</span></span></a>
  <button class="menu-toggle" aria-label="Toggle navigation" aria-expanded="false"><span></span><span></span></button>
  <nav class="nav"><a class="active" href="index.php">Home</a><a href="inventory.php">Inventory</a><a href="about.php">Our Story</a><a href="contact.php">Contact</a></nav>
  <a class="header-cta" href="contact.php">Book a viewing <span>↗</span></a>
</header>
<main>
  <section class="hero">
    <div class="hero-image"></div><div class="hero-shade"></div><div class="hero-grain" aria-hidden="true"></div><div class="hero-orbit" aria-hidden="true"><span>AM</span><i></i><small>CAIRO · EST. 2014</small></div>
    <div class="hero-content container">
      <div class="eyebrow light"><span class="eyebrow-line"></span> THE ART OF THE DRIVE</div>
      <h1>Not just a car.<br><em>A feeling.</em></h1>
      <p class="hero-copy">A considered collection of the world's most exceptional automobiles. For those who know the difference.</p>
      <div class="hero-actions"><a class="btn btn-gold" href="inventory.php">Explore collection <span>↗</span></a><a class="text-link light-link" href="about.php">Discover Aurum <span>→</span></a></div>
      <div class="scene-selector" aria-label="Choose a visual driving mood">
        <span class="scene-label">SELECT YOUR MOOD</span>
        <button class="scene-choice is-active" type="button" data-scene="noir" aria-pressed="true"><i></i><span>NOIR</span></button>
        <button class="scene-choice" type="button" data-scene="velocity" aria-pressed="false"><i></i><span>VELOCITY</span></button>
        <button class="scene-choice" type="button" data-scene="afterglow" aria-pressed="false"><i></i><span>AFTERGLOW</span></button>
      </div>
      <div class="hero-index"><span>01</span><span class="index-line"></span><span>04</span><span class="index-caption">CURATED. NOT COMPROMISED.</span></div>
    </div>
    <div class="hero-side-note">EST. 2014&nbsp; / &nbsp;CAIRO</div><a class="hero-scroll-cue" href="#collection-start" aria-label="Scroll to collection"><span>SCROLL TO DISCOVER</span><i></i></a>
  </section>
  <div class="motion-marquee" aria-label="Aurum Motors: precision, presence, performance"><div class="motion-marquee-track"><span>PRECISION ENGINEERED</span><b>✳</b><span>RARE BY NATURE</span><b>✳</b><span>MADE TO MOVE YOU</span><b>✳</b><span>THE ART OF ARRIVAL</span><b>✳</b><span>PRECISION ENGINEERED</span><b>✳</b><span>RARE BY NATURE</span><b>✳</b><span>MADE TO MOVE YOU</span><b>✳</b><span>THE ART OF ARRIVAL</span><b>✳</b></div></div>
  <section class="stats-strip"><div class="container stats-grid"><div><strong>120<span>+</span></strong><small>Exceptional vehicles</small></div><div><strong>10<span>yr</span></strong><small>Of trusted expertise</small></div><div><strong>98<span>%</span></strong><small>Client satisfaction</small></div><div class="stats-note">A higher standard<br>of automotive retail.</div></div></section>
  <section class="section container" id="collection-start">
    <div class="section-heading"><div><div class="eyebrow"><span class="eyebrow-line"></span> THE COLLECTION</div><h2>Chosen for the<br><em>extraordinary.</em></h2></div><a class="text-link dark-link" href="inventory.php">View all vehicles <span>↗</span></a></div>
    <div class="car-grid">
      <?php
      $featuredCars = [];
      try {
        require_once __DIR__ . '/includes/db.php';
        $stmt = $pdo->query("SELECT id, brand, model, year, price, mileage, fuel_type, image_url, badge FROM cars WHERE is_active = 1 ORDER BY is_featured DESC, created_at DESC LIMIT 3");
        $featuredCars = $stmt->fetchAll();
      } catch (Throwable $e) { $featuredCars = []; }
      if ($featuredCars):
        foreach ($featuredCars as $car):
      ?>
      <article class="car-card"><a class="car-image-wrap" href="car.php?id=<?= (int)$car['id'] ?>"><img src="<?= htmlspecialchars($car['image_url'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($car['brand'].' '.$car['model'], ENT_QUOTES, 'UTF-8') ?>"><span class="car-tag"><?= htmlspecialchars($car['badge'] ?: 'CURATED', ENT_QUOTES, 'UTF-8') ?></span><span class="image-arrow">↗</span></a><div class="car-info"><div><p class="car-make"><?= htmlspecialchars(strtoupper($car['brand']), ENT_QUOTES, 'UTF-8') ?></p><h3><?= htmlspecialchars($car['model'], ENT_QUOTES, 'UTF-8') ?></h3></div><p class="car-price"><?= format_price($car['price']) ?></p></div><div class="car-meta"><span><?= (int)$car['year'] ?></span><span>·</span><span><?= number_format((int)$car['mileage']) ?> mi</span><span>·</span><span><?= htmlspecialchars($car['fuel_type'], ENT_QUOTES, 'UTF-8') ?></span></div></article>
      <?php endforeach; else: ?>
      
      <article class="car-card"><a class="car-image-wrap" href="inventory.php"><img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=85" alt="Silver Porsche sports car"><span class="car-tag">SIGNATURE</span><span class="image-arrow">↗</span></a><div class="car-info"><div><p class="car-make">PORSCHE</p><h3>911 Carrera S</h3></div><p class="car-price">EGP 14,290,000</p></div><div class="car-meta"><span>2024</span><span>·</span><span>3.0L Flat-Six</span><span>·</span><span>8,200 mi</span></div></article>
      <article class="car-card"><a class="car-image-wrap" href="inventory.php"><img src="https://images.unsplash.com/photo-1555215695-3004980ad54e?auto=format&fit=crop&w=1200&q=85" alt="BMW performance coupe"><span class="car-tag">NEW ARRIVAL</span><span class="image-arrow">↗</span></a><div class="car-info"><div><p class="car-make">BMW</p><h3>M4 Competition</h3></div><p class="car-price">EGP 8,950,000</p></div><div class="car-meta"><span>2023</span><span>·</span><span>3.0L Twin-Turbo</span><span>·</span><span>6,400 mi</span></div></article>
      <article class="car-card"><a class="car-image-wrap" href="inventory.php"><img src="https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?auto=format&fit=crop&w=1200&q=85" alt="Luxury Mercedes-Benz sedan"><span class="car-tag">RARE FIND</span><span class="image-arrow">↗</span></a><div class="car-info"><div><p class="car-make">MERCEDES-BENZ</p><h3>AMG GT 4-Door</h3></div><p class="car-price">EGP 11,800,000</p></div><div class="car-meta"><span>2024</span><span>·</span><span>4.0L V8</span><span>·</span><span>2,100 mi</span></div></article>
    
      <?php endif; ?>
    </div>
  </section>
  <section class="editorial"><div class="editorial-photo"><img src="https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?auto=format&fit=crop&w=1500&q=85" alt="Luxury car detail"></div><div class="editorial-copy"><div class="eyebrow light"><span class="eyebrow-line"></span> THE AURUM DIFFERENCE</div><h2>Good taste<br>is <em>never loud.</em></h2><p>Every vehicle has a story. We look beyond the badge to find the right history, the right details, and the right feeling behind the wheel.</p><a class="btn btn-outline" href="about.php">Our philosophy <span>↗</span></a><div class="editorial-number">02 <span>/ 04</span></div></div></section>
  <section class="experience container"><div class="experience-intro"><div class="eyebrow"><span class="eyebrow-line"></span> MORE THAN A SHOWROOM</div><h2>Made around<br><em>your next chapter.</em></h2><p>From the first conversation to the first drive home, every detail is handled with care.</p></div><div class="service-list"><div class="service-row"><span class="service-no">01</span><div><h3>Personally sourced</h3><p>Rare finds and modern icons, selected with a discerning eye.</p></div><span class="service-icon">↗</span></div><div class="service-row"><span class="service-no">02</span><div><h3>Confidence, included</h3><p>Transparent vehicle histories and a meticulous inspection process.</p></div><span class="service-icon">↗</span></div><div class="service-row"><span class="service-no">03</span><div><h3>A seamless handover</h3><p>Thoughtful guidance from your first visit to your first mile.</p></div><span class="service-icon">↗</span></div></div></section>
  <section class="closing-cta"><div class="container closing-inner"><div class="eyebrow light"><span class="eyebrow-line"></span> YOUR NEXT DRIVE STARTS HERE</div><h2>Find the one<br>that feels <em>like you.</em></h2><a class="btn btn-gold" href="contact.php">Arrange a private viewing <span>↗</span></a></div></section>
</main>
<footer class="footer"><div class="container footer-top"><a class="brand footer-brand" href="index.php"><span class="brand-mark">A</span><span>AURUM<span class="brand-sub">MOTORS</span></span></a><p>Exceptional cars. Considered differently.</p><div class="footer-social"><a href="mailto:<?= htmlspecialchars(SITE_EMAIL, ENT_QUOTES, 'UTF-8') ?>">EMAIL ↗</a><a href="tel:<?= htmlspecialchars(SITE_PHONE_TEL, ENT_QUOTES, 'UTF-8') ?>">CALL ↗</a></div></div><div class="container footer-bottom"><span>© 2026 AURUM MOTORS. CONCEPT PROJECT.</span><div><a href="inventory.php">Inventory</a><a href="contact.php">Get in touch</a></div><span class="creator-credit">DESIGNED & DEVELOPED BY <strong>SAMAR ESSAM ABU EL-KHAIR</strong></span></div></footer>
<script src="script.js"></script>
</body></html>