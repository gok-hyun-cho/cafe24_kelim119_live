<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/site_data.php';
$data = site_load_data();
$logoFire = site_asset_path((string)$data['logo_fire'], 'images/logo-kelim-fire.svg');
$logoSmart = site_asset_path((string)$data['logo_smart'], 'images/logo-kelim-smart.svg');
$heroImage = site_asset_path((string)$data['hero_image'], 'images/space-satellite.svg');
$certPdf = site_asset_path((string)$data['cert_pdf'], '');
$galleryImages = site_gallery_paths($data['gallery_images'] ?? []);
$galleryCaptions = site_gallery_captions($data['gallery_captions'] ?? []);
$heroBadges = [
  (string)$data['hero_badge1'],
  (string)$data['hero_badge2'],
  (string)$data['hero_badge3'],
];
$heroMetrics = [
  ['title' => (string)$data['hero_metric1_title'], 'desc' => (string)$data['hero_metric1_desc']],
  ['title' => (string)$data['hero_metric2_title'], 'desc' => (string)$data['hero_metric2_desc']],
  ['title' => (string)$data['hero_metric3_title'], 'desc' => (string)$data['hero_metric3_desc']],
  ['title' => (string)$data['hero_metric4_title'], 'desc' => (string)$data['hero_metric4_desc']],
  ['title' => (string)$data['hero_metric5_title'], 'desc' => (string)$data['hero_metric5_desc']],
  ['title' => (string)$data['hero_metric6_title'], 'desc' => (string)$data['hero_metric6_desc']],
];
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e((string)$data['site_title']) ?> | 소방관리와 스마트 안전기술</title>
  <meta name="description" content="<?= e((string)$data['hero_desc']) ?>">
  <script defer src="js/global-orbit.js"></script>
  <link rel="stylesheet" href="css/styles.css?v=20260709a">
</head>
<body>
  <div class="global-satellite-orbit" aria-hidden="true">
    <div class="global-orbit-ring"></div>
    <span class="global-satellite"></span>
  </div>
  <div class="site-shell">
    <header class="site-header">
      <div class="brand-stack">
        <a class="brand" href="index.php">
          <span class="brand-mark">K</span>
          <span>
            <strong><?= e((string)$data['site_title']) ?></strong>
            <small><?= e((string)$data['site_subtitle']) ?></small>
          </span>
        </a>
        <div class="company-logo-row" aria-label="회사 구분 로고">
          <img src="<?= e($logoFire) ?>" alt="거림소방 주식회사 로고">
          <img src="<?= e($logoSmart) ?>" alt="거림스마트솔루션 주식회사 로고">
        </div>
      </div>
      <nav class="site-nav" aria-label="주요 메뉴">
        <a class="active" href="index.php">홈</a>
        <a href="company.php">회사소개</a>
        <a href="services.php">사업영역</a>
        <a href="contact.php">문의안내</a>
      </nav>
    </header>

    <main>
      <section class="hero-block">
        <div class="hero-copy">
          <span class="eyebrow">KELIM GROUP SAFETY PLATFORM</span>
          <h1><?= e((string)$data['hero_title']) ?></h1>
          <p><?= e((string)$data['hero_desc']) ?></p>
          <div class="ai-badge-row" aria-label="AI 데이터 운영 배지">
            <?php foreach ($heroBadges as $badge): ?>
              <span><?= e($badge) ?></span>
            <?php endforeach; ?>
          </div>
          <div class="button-row">
            <a class="button button-primary" href="company.php">두 회사 소개 보기</a>
            <a class="button button-secondary" href="contact.php">대표 문의 보기</a>
            <?php if ($certPdf !== ''): ?>
              <a class="button button-secondary" href="<?= e($certPdf) ?>" target="_blank" rel="noopener"><?= e((string)$data['cert_pdf_title']) ?></a>
            <?php endif; ?>
          </div>
          <div class="hero-pill-row">
            <span class="hero-pill"><?= e((string)$data['pill_fire']) ?></span>
            <span class="hero-pill"><?= e((string)$data['pill_smart']) ?></span>
            <span class="hero-pill"><?= e((string)$data['pill_mode']) ?></span>
          </div>
        </div>

        <div class="hero-visual-card">
          <img src="<?= e($heroImage) ?>" alt="우주환경과 위성 기반 스마트 안전 이미지">
          <div class="public-orbit-scene" aria-hidden="true">
            <div class="public-planet"></div>
            <div class="public-orbit-ring public-orbit-a">
              <span class="public-satellite public-sat-a"></span>
            </div>
            <div class="public-orbit-ring public-orbit-b">
              <span class="public-satellite public-sat-b"></span>
            </div>
          </div>
          <div class="hero-visual-copy">
            <strong><?= e((string)$data['hero_notice_title']) ?></strong>
            <p><?= e((string)$data['hero_notice_desc']) ?></p>
            <div class="ai-metric-grid" aria-label="AI 데이터 운영 지표">
              <?php foreach ($heroMetrics as $metric): ?>
                <article>
                  <strong><?= e($metric['title']) ?></strong>
                  <span><?= e($metric['desc']) ?></span>
                </article>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      </section>

      <section class="section-block satellite-showcase">
        <div class="satellite-stage" aria-hidden="true">
          <div class="saturn-core"></div>
          <div class="saturn-ring saturn-ring-a"><span class="saturn-sat saturn-sat-a"></span></div>
          <div class="saturn-ring saturn-ring-b"><span class="saturn-sat saturn-sat-b"></span></div>
          <div class="saturn-ring saturn-ring-c"><span class="saturn-sat saturn-sat-c"></span></div>
        </div>
        <div class="satellite-stage-copy">
          <span class="section-label">LIVE ORBIT VISUAL</span>
          <h2><?= e((string)$data['orbit_section_title']) ?></h2>
          <p><?= e((string)$data['orbit_section_desc']) ?></p>
          <div class="orbit-data-grid" aria-label="과학적 운영 안내 카드">
            <article class="orbit-data-card">
              <strong><?= e((string)$data['orbit_card1_title']) ?></strong>
              <span><?= e((string)$data['orbit_card1_desc']) ?></span>
            </article>
            <article class="orbit-data-card">
              <strong><?= e((string)$data['orbit_card2_title']) ?></strong>
              <span><?= e((string)$data['orbit_card2_desc']) ?></span>
            </article>
            <article class="orbit-data-card">
              <strong><?= e((string)$data['orbit_card3_title']) ?></strong>
              <span><?= e((string)$data['orbit_card3_desc']) ?></span>
            </article>
            <article class="orbit-data-card">
              <strong><?= e((string)$data['orbit_card4_title']) ?></strong>
              <span><?= e((string)$data['orbit_card4_desc']) ?></span>
            </article>
            <article class="orbit-data-card">
              <strong><?= e((string)$data['orbit_card5_title']) ?></strong>
              <span><?= e((string)$data['orbit_card5_desc']) ?></span>
            </article>
            <article class="orbit-data-card">
              <strong><?= e((string)$data['orbit_card6_title']) ?></strong>
              <span><?= e((string)$data['orbit_card6_desc']) ?></span>
            </article>
          </div>
        </div>
      </section>

      <section class="section-block status-strip">
        <div>
          <strong>대표</strong>
          <span><?= e((string)$data['ceo_name']) ?></span>
        </div>
        <div>
          <strong>대표 문의</strong>
          <span><?= e((string)$data['phone']) ?></span>
        </div>
        <div>
          <strong>주소</strong>
          <span><?= e((string)$data['address']) ?></span>
        </div>
      </section>

      <section class="section-block section-grid-two">
        <article class="content-panel">
          <span class="section-label">TWO COMPANY STRUCTURE</span>
          <h2>거림소방과 거림스마트솔루션을 분리 접근</h2>
          <p>방문자가 첫 화면에서 두 회사의 성격을 혼동하지 않도록, 전통 소방 운영 영역과 스마트 안전기술 영역을 각각 독립 카드로 정리했습니다.</p>
          <div class="feature-list dual-company-list">
            <article>
              <strong><?= e((string)$data['fire_company_title']) ?></strong>
              <span><?= e((string)$data['fire_company_desc']) ?></span>
            </article>
            <article class="smart-solution-card">
              <strong><?= e((string)$data['smart_company_title']) ?></strong>
              <span><?= e((string)$data['smart_company_desc']) ?></span>
            </article>
          </div>
        </article>

        <aside class="content-panel accent-panel smart-space-panel">
          <span class="section-label">APPLIED IN MANAGEMENT</span>
          <h2>스마트 경보 기술은 실제 관리 현장에 적용되어 운영 중입니다</h2>
          <p>AI, IoT, 게이트웨이 하드웨어 역량을 기반으로 아파트와 빌딩 관리에 적용하고, 빅트리-X AI 자율주행로봇 연구개발까지 확장하고 있습니다.</p>
          <ul class="step-list emphasis-list">
            <li>1. 아파트·빌딩 대상 스마트폰 위험경보 서비스 운영</li>
            <li>2. 게이트웨이·IoT 융합 기술 적용</li>
            <li>3. 빅트리-X AI 자율주행로봇 연구개발</li>
          </ul>
        </aside>
      </section>

      <?php if (!empty($galleryImages)): ?>
      <section class="section-block gallery-section">
        <span class="section-label">PHOTO GALLERY</span>
        <h2 class="section-heading">현장 및 기술 이미지 갤러리</h2>
        <div class="gallery-grid">
          <?php foreach ($galleryImages as $imagePath): ?>
            <?php $caption = trim((string)($galleryCaptions[$imagePath] ?? '')); ?>
            <article class="gallery-item">
              <img src="<?= e($imagePath) ?>" alt="거림 그룹 갤러리 이미지">
              <?php if ($caption !== ''): ?>
                <figcaption><?= e($caption) ?></figcaption>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>
    </main>

    <footer class="site-footer">
      <span>Copyright 2026 Kelim Group. All rights reserved.</span>
      <span>All rights reserved.</span>
    </footer>
  </div>
</body>
</html>
