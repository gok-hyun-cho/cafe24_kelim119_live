<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/site_data.php';
$data = site_load_data();
$logoFire = site_asset_path((string)$data['logo_fire'], 'images/logo-kelim-fire.svg');
$logoSmart = site_asset_path((string)$data['logo_smart'], 'images/logo-kelim-smart.svg');
$serviceImage = site_asset_path((string)$data['service_image'], 'images/service-placeholder.svg');
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e((string)$data['site_title']) ?> | 사업영역</title>
  <meta name="description" content="<?= e((string)$data['services_intro_desc']) ?>">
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
        <a href="company.php">회사소개</a>
        <a class="active" href="services.php">사업영역</a>
        <a href="contact.php">문의안내</a>
      </nav>
    </header>

    <main>
      <section class="page-hero compact-hero">
        <span class="eyebrow">SERVICES</span>
        <h1><?= e((string)$data['services_intro_title']) ?></h1>
        <p><?= e((string)$data['services_intro_desc']) ?></p>
      </section>

      <section class="section-block section-grid-two">
        <article class="content-panel media-panel">
          <img src="<?= e($serviceImage) ?>" alt="사업영역 이미지">
          <div class="media-caption">관리자에서 사업영역 이미지와 문구를 직접 관리할 수 있습니다.</div>
        </article>
        <article class="content-panel accent-panel smart-space-panel">
          <span class="section-label">TECH FOCUS</span>
          <h2>AI · IoT · 게이트웨이 하드웨어</h2>
          <p>스마트 경보 전달 체계를 통해 아파트·빌딩 관리 운영에 적용하고, 빅트리-X AI 자율주행로봇 연구개발로 확장합니다.</p>
        </article>
      </section>

      <section class="section-block card-grid-three">
        <article class="service-card">
          <strong><?= e((string)$data['fire_services_title']) ?></strong>
          <p><?= e((string)$data['fire_services_desc']) ?></p>
        </article>
        <article class="service-card smart-card">
          <strong><?= e((string)$data['smart_services_title']) ?></strong>
          <p><?= e((string)$data['smart_services_desc']) ?></p>
        </article>
        <article class="service-card smart-space-panel">
          <strong>통합 데이터 운영</strong>
          <p>현장 소방 운영 데이터와 스마트 경보 기술 데이터를 함께 관리해 대응 속도와 안정성을 높입니다.</p>
        </article>
      </section>
    </main>

    <footer class="site-footer">
      <span><?= e((string)$data['site_title']) ?> 사업영역</span>
      <span><a href="contact.php">문의안내로 이동</a></span>
    </footer>
  </div>
</body>
</html>
