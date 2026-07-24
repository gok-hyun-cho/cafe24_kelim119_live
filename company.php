<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/site_data.php';
$data = site_load_data();
$logoFire = site_asset_path((string)$data['logo_fire'], 'images/logo-kelim-fire.svg');
$logoSmart = site_asset_path((string)$data['logo_smart'], 'images/logo-kelim-smart.svg');
$companyImage = site_asset_path((string)$data['company_image'], 'images/company-placeholder.svg');
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e((string)$data['site_title']) ?> | 회사소개</title>
  <meta name="description" content="<?= e((string)$data['company_intro_desc']) ?>">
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
        <a href="index.php">홈</a>
        <a class="active" href="company.php">회사소개</a>
        <a href="services.php">사업영역</a>
        <a href="contact.php">문의안내</a>
      </nav>
    </header>

    <main>
      <section class="page-hero compact-hero">
        <span class="eyebrow">COMPANY</span>
        <h1><?= e((string)$data['company_intro_title']) ?></h1>
        <p><?= e((string)$data['company_intro_desc']) ?></p>
      </section>

      <section class="section-block section-grid-two">
        <article class="content-panel media-panel">
          <img src="<?= e($companyImage) ?>" alt="회사 소개 이미지">
          <div class="media-caption">관리자 페이지에서 회사 소개 이미지도 직접 교체할 수 있습니다.</div>
        </article>
        <article class="content-panel accent-panel smart-space-panel">
          <span class="section-label">GROUP MESSAGE</span>
          <h2>현장 안전과 디지털 안전을 함께 운영하는 구조</h2>
          <p>거림소방(주)은 현장을 책임지고, 거림스마트솔루션(주)은 기술을 책임지는 방식으로 서로 다른 강점을 분리해 운영합니다.</p>
        </article>
      </section>

      <section class="section-block company-split-grid">
        <article class="split-card split-card-fire">
          <h2><?= e((string)$data['fire_company_title']) ?></h2>
          <p><?= e((string)$data['fire_company_desc']) ?></p>
        </article>
        <article class="split-card split-card-smart smart-space-panel">
          <h2><?= e((string)$data['smart_company_title']) ?></h2>
          <p><?= e((string)$data['smart_company_desc']) ?></p>
        </article>
      </section>
    </main>

    <footer class="site-footer">
      <span><?= e((string)$data['site_title']) ?> 회사소개</span>
      <span><a href="contact.php">문의안내로 이동</a></span>
    </footer>
  </div>
</body>
</html>
