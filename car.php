<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/site.php';
$car = null;
try {
  require_once __DIR__ . '/includes/db.php';
  $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
  if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM cars WHERE id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$id]);
    $car = $stmt->fetch();
  }
} catch (Throwable $e) { error_log('Aurum car detail error: '.$e->getMessage()); }
if (!$car) { http_response_code(404); }
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= $car ? h($car['brand'].' '.$car['model']) : 'Vehicle not found' ?> | Aurum Motors</title><link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet"><link rel="stylesheet" href="style.css"></head><body><header class="site-header"><a class="brand" href="index.php"><span class="brand-mark">A</span><span>AURUM<span class="brand-sub">MOTORS</span></span></a><nav class="nav"><a href="index.php">Home</a><a class="active" href="inventory.php">Inventory</a><a href="about.php">Our Story</a><a href="contact.php">Contact</a></nav><a class="header-cta" href="contact.php">Book a viewing <span>↗</span></a></header><main class="container" style="padding-top:70px;padding-bottom:100px"><?php if ($car): ?><div class="eyebrow"><span class="eyebrow-line"></span><?= h(strtoupper($car['brand'])) ?> / VEHICLE DETAILS</div><h1 style="font-size:clamp(42px,7vw,76px);margin:20px 0 30px"><?= h($car['model']) ?></h1><div style="display:grid;grid-template-columns:1.2fr .8fr;gap:42px"><div style="height:420px"><img style="width:100%;height:100%;object-fit:cover" src="<?= h($car['image_url']) ?>" alt="<?= h($car['brand'].' '.$car['model']) ?>"></div><div><p class="car-make"><?= h(strtoupper($car['brand'])) ?> · <?= (int)$car['year'] ?></p><p style="font:500 32px var(--font-display);margin:12px 0 25px"><?= format_price($car['price']) ?></p><div class="car-meta" style="flex-wrap:wrap"><span><?= number_format((int)$car['mileage']) ?> mi</span><span>·</span><span><?= h($car['fuel_type']) ?></span><span>·</span><span><?= h($car['transmission']) ?></span></div><p style="color:#77796f;font-size:13px;line-height:2;margin:24px 0"><?= h($car['description']) ?></p><a class="btn btn-dark" href="contact.php">Enquire about this car <span>↗</span></a></div></div><?php else: ?><h1 style="font-size:48px;margin:20px 0">Vehicle <em>not found.</em></h1><p style="margin-bottom:25px">This vehicle may no longer be available.</p><a class="btn btn-dark" href="inventory.php">Back to inventory <span>↗</span></a><?php endif; ?></main><footer class="footer"><div class="container footer-bottom"><span>© 2026 AURUM MOTORS. CONCEPT PROJECT.</span><div><a href="inventory.php">Inventory</a><a href="contact.php">Get in touch</a></div><span class="creator-credit">DESIGNED & DEVELOPED BY <strong>SAMAR ESSAM</strong></span></div></footer></body></html>
