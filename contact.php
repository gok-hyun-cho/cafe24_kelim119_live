<?php

declare(strict_types=1);

require_once __DIR__ . '/lib/site_data.php';
$data = site_load_data();
$logoFire = site_asset_path((string)$data['logo_fire'], 'images/logo-kelim-fire.svg');
$logoSmart = site_asset_path((string)$data['logo_smart'], 'images/logo-kelim-smart.svg');
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e((string)$data['site_title']) ?> | 문의안내</title>
  <meta name="description" content="대표 연락처와 주소 안내">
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
        <a href="services.php">사업영역</a>
        <a class="active" href="contact.php">문의안내</a>
      </nav>
    </header>

    <main>
      <section class="page-hero compact-hero">
        <span class="eyebrow">CONTACT</span>
        <h1>두 회사 공통 대표 문의와 사업장 안내</h1>
        <p>관리자만 수정할 수 있는 연락처/주소 정보입니다.</p>0 
      </section>

      <section class="section-block status-strip contact-strip">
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
    </main>

    <footer class="site-footer">
      <span><?= e((string)$data['site_title']) ?> 문의안내</span>
      <span>문의 응답 시간: 평일 09:00 - 18:00</span>
    </footer>
  </div>
</body>
</html>
