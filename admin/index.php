<?php

declare(strict_types=1);

require_once __DIR__ . '/_common.php';
admin_require_login();

$data = site_load_data();
$token = admin_csrf_token();
$saved = isset($_GET['saved']) && $_GET['saved'] === '1';
$pwdChanged = isset($_GET['pwd']) && $_GET['pwd'] === '1';
$pwdError = trim((string)($_GET['pwd_error'] ?? ''));
$galleryImages = site_gallery_paths($data['gallery_images'] ?? []);
$galleryCaptions = site_gallery_captions($data['gallery_captions'] ?? []);
$captionLines = [];
foreach ($galleryImages as $path) {
  $caption = trim((string)($galleryCaptions[$path] ?? ''));
  $captionLines[] = $path . ' | ' . $caption;
}
$captionBulk = implode("\n", $captionLines);
?>
<!doctype html>
<html lang="ko">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>사이트 관리자</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", "Malgun Gothic", sans-serif;
      color: #e8f1ff;
      background:
        radial-gradient(circle at 10% 12%, rgba(110, 170, 255, .24), transparent 30%),
        radial-gradient(circle at 88% 82%, rgba(87, 132, 255, .22), transparent 26%),
        linear-gradient(180deg, #080f1f 0%, #0a162e 52%, #071225 100%);
      min-height: 100vh;
      overflow-x: hidden;
      perspective: 1100px;
      position: relative;
    }
    body::before,
    body::after {
      content: "";
      position: fixed;
      inset: 0;
      pointer-events: none;
      z-index: 0;
    }
    body::before {
      background-image:
        radial-gradient(1px 18px at 8% 10%, rgba(178, 224, 255, .18), transparent),
        radial-gradient(1px 14px at 24% 72%, rgba(178, 224, 255, .2), transparent),
        radial-gradient(1px 20px at 49% 28%, rgba(178, 224, 255, .15), transparent),
        radial-gradient(1px 16px at 76% 62%, rgba(178, 224, 255, .17), transparent),
        radial-gradient(1px 18px at 92% 18%, rgba(178, 224, 255, .16), transparent);
      opacity: .75;
      animation: warpDrift 9s linear infinite;
    }
    body::after {
      background:
        radial-gradient(circle at 22% 18%, rgba(112, 190, 255, .2), transparent 26%),
        radial-gradient(circle at 80% 76%, rgba(127, 154, 255, .18), transparent 22%);
      animation: warpDrift2 14s ease-in-out infinite;
    }
    .wrap { width: min(1100px, 94vw); margin: 28px auto 46px; }
    .wrap {
      position: relative;
      z-index: 1;
      animation: dashboardCruise 10s ease-in-out infinite;
      transform-style: preserve-3d;
    }
    .top { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; }
    h1 { margin: 0; font-size: 28px; letter-spacing: .02em; }
    .title-sub { margin-top: 6px; color: #9fc3ef; font-size: 13px; }
    .links a { color: #b8d8ff; text-decoration: none; margin-left: 12px; }
    .telemetry {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
      margin-bottom: 16px;
    }
    .telemetry article {
      border-radius: 14px;
      border: 1px solid rgba(130, 189, 255, .28);
      background: rgba(14, 28, 56, .74);
      padding: 12px 14px;
      backdrop-filter: blur(6px);
    }
    .telemetry strong { display: block; font-size: 12px; color: #9fd2ff; margin-bottom: 6px; letter-spacing: .07em; }
    .telemetry span { font-size: 14px; color: #e7f3ff; }
    .orbital-zone {
      position: relative;
      height: 220px;
      border-radius: 18px;
      border: 1px solid rgba(128, 191, 255, .3);
      background:
        radial-gradient(circle at 70% 22%, rgba(118, 180, 255, .28), transparent 32%),
        radial-gradient(circle at 24% 82%, rgba(96, 132, 255, .18), transparent 30%),
        linear-gradient(180deg, rgba(10, 24, 47, .92), rgba(7, 18, 38, .96));
      margin-bottom: 16px;
      overflow: hidden;
      box-shadow: inset 0 0 0 1px rgba(181, 223, 255, .1), 0 18px 40px rgba(3, 9, 21, .38);
      transform-style: preserve-3d;
    }
    .orbital-zone::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        radial-gradient(1px 1px at 10% 12%, rgba(255,255,255,.74), transparent),
        radial-gradient(1px 1px at 28% 68%, rgba(215,237,255,.7), transparent),
        radial-gradient(2px 2px at 52% 28%, rgba(255,255,255,.58), transparent),
        radial-gradient(1px 1px at 80% 60%, rgba(174,217,255,.68), transparent),
        radial-gradient(1px 1px at 92% 24%, rgba(255,255,255,.62), transparent);
      opacity: .7;
      pointer-events: none;
    }
    .planet {
      position: absolute;
      left: 84px;
      top: 68px;
      width: 88px;
      height: 88px;
      border-radius: 50%;
      background: radial-gradient(circle at 35% 28%, #8fd6ff 0%, #3c78d6 42%, #223f78 100%);
      box-shadow: 0 0 24px rgba(90, 157, 255, .46), inset -12px -16px 20px rgba(5, 16, 40, .45);
    }
    .orbit {
      position: absolute;
      left: 46px;
      top: 38px;
      width: 160px;
      height: 160px;
      border: 1px solid rgba(156, 211, 255, .32);
      border-radius: 50%;
      animation: orbitTilt 11s linear infinite;
      transform: rotateX(65deg);
      transform-style: preserve-3d;
    }
    .orbit-two {
      left: 18px;
      top: 10px;
      width: 220px;
      height: 220px;
      border-color: rgba(138, 186, 255, .24);
      animation-duration: 16s;
      animation-direction: reverse;
    }
    .orbit-three {
      left: -10px;
      top: -16px;
      width: 280px;
      height: 280px;
      border-color: rgba(126, 164, 235, .2);
      animation-duration: 24s;
    }
    .satellite {
      position: absolute;
      top: -12px;
      left: 72px;
      width: 18px;
      height: 20px;
      border-radius: 6px;
      background: linear-gradient(180deg, #e8f4ff 0%, #8abaff 46%, #3a6bb0 100%);
      box-shadow: 0 4px 12px rgba(154, 210, 255, .6);
      transform: translateZ(18px);
      animation: satSpin 3.6s ease-in-out infinite;
    }
    .satellite::before,
    .satellite::after {
      content: "";
      position: absolute;
      top: 4px;
      width: 16px;
      height: 10px;
      border-radius: 2px;
      background: linear-gradient(180deg, #5ba0ff, #214c8e);
      box-shadow: inset 0 0 0 1px rgba(182, 219, 255, .32);
    }
    .satellite::before { left: -17px; }
    .satellite::after { right: -17px; }
    .satellite i {
      position: absolute;
      left: 50%;
      top: 16px;
      width: 8px;
      height: 8px;
      margin-left: -4px;
      border-radius: 50%;
      border: 1px solid rgba(222, 242, 255, .8);
      box-shadow: 0 0 8px rgba(157, 223, 255, .68);
    }
    .satellite-b {
      left: 101px;
      width: 15px;
      height: 17px;
      animation-duration: 2.9s;
    }
    .satellite-b::before,
    .satellite-b::after {
      width: 12px;
      height: 8px;
      top: 4px;
    }
    .satellite-c {
      left: 132px;
      width: 13px;
      height: 15px;
      animation-duration: 4.4s;
      filter: saturate(1.15);
    }
    .satellite-c::before,
    .satellite-c::after {
      width: 11px;
      height: 7px;
      top: 3px;
    }
    .orbital-copy {
      position: absolute;
      right: 24px;
      top: 28px;
      z-index: 2;
      width: min(50%, 480px);
    }
    .orbital-copy strong {
      display: block;
      color: #d9efff;
      font-size: 14px;
      margin-bottom: 8px;
      letter-spacing: .06em;
    }
    .orbital-copy p {
      margin: 0;
      color: #b4ceec;
      line-height: 1.6;
      font-size: 13px;
    }
    .mode-chip-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 10px;
    }
    .mode-chip-row span {
      display: inline-flex;
      min-height: 28px;
      align-items: center;
      border-radius: 999px;
      padding: 0 10px;
      border: 1px solid rgba(151, 206, 255, .3);
      background: rgba(56, 107, 187, .26);
      color: #d8edff;
      font-size: 11px;
      letter-spacing: .05em;
      font-weight: 700;
    }
    .panel {
      background: rgba(12, 25, 50, .84);
      border: 1px solid rgba(128, 181, 255, .26);
      border-radius: 18px;
      padding: 20px;
      margin-bottom: 16px;
      box-shadow: 0 20px 48px rgba(4, 10, 22, .32);
    }
    .panel h2 { margin: 0 0 14px; font-size: 18px; }
    .zone-split { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .zone {
      border-radius: 14px;
      padding: 14px;
      border: 1px solid rgba(127, 184, 255, .26);
      position: relative;
      overflow: hidden;
    }
    .zone::before {
      content: "";
      position: absolute;
      inset: 0;
      background-image:
        radial-gradient(1px 1px at 12% 18%, rgba(255,255,255,.58), transparent),
        radial-gradient(1px 1px at 66% 44%, rgba(210,233,255,.52), transparent),
        radial-gradient(1px 1px at 86% 74%, rgba(165,212,255,.5), transparent);
      opacity: .6;
      pointer-events: none;
    }
    .zone-fire { background: linear-gradient(180deg, rgba(42, 62, 94, .7), rgba(27, 44, 72, .82)); }
    .zone-smart { background: linear-gradient(180deg, rgba(14, 44, 86, .78), rgba(10, 28, 60, .9)); }
    .zone h3 { margin: 0 0 8px; font-size: 15px; color: #e8f5ff; position: relative; z-index: 1; }
    .zone p { margin: 0; color: #a8c7e9; font-size: 12px; position: relative; z-index: 1; }
    .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .full { grid-column: 1 / -1; }
    label { display: block; margin-bottom: 6px; font-size: 13px; color: #c8ddff; }
    input[type="text"],
    input[type="password"],
    textarea,
    input[type="file"] {
      width: 100%;
      border-radius: 10px;
      border: 1px solid rgba(128, 182, 255, .28);
      background: rgba(255,255,255,.06);
      color: #fff;
      padding: 10px 12px;
      box-sizing: border-box;
    }
    textarea { min-height: 92px; resize: vertical; }
    .help { margin-top: 4px; font-size: 12px; color: #93abc9; }
    .ok { margin-bottom: 12px; color: #7bf7b1; }
    .submit {
      margin-top: 10px;
      min-height: 46px;
      border: 0;
      border-radius: 10px;
      background: linear-gradient(135deg,#6bc2ff,#2f84ff 55%, #4254ff);
      color: #fff;
      font-size: 15px;
      font-weight: 700;
      padding: 0 18px;
      cursor: pointer;
      box-shadow: 0 16px 34px rgba(34, 114, 220, .32);
    }
    @media (max-width: 900px) {
      .telemetry { grid-template-columns: 1fr; }
      .zone-split { grid-template-columns: 1fr; }
      .orbital-zone { height: 180px; }
      .planet { transform: scale(.82); left: 52px; top: 54px; }
      .orbit { left: 28px; top: 24px; }
      .orbit-two { left: 4px; top: 0; transform: rotateX(65deg) scale(.86); }
      .orbit-three { left: -20px; top: -24px; transform: rotateX(65deg) scale(.76); }
      .orbital-copy { right: 14px; top: 16px; width: 52%; }
    }
    @media (max-width: 760px) {
      .grid { grid-template-columns: 1fr; }
      .orbital-copy { display: none; }
    }

    @media (prefers-reduced-motion: reduce) {
      .wrap,
      .orbit,
      .orbit-two,
      .orbit-three,
      .satellite,
      .satellite-b,
      .satellite-c,
      body::before,
      body::after {
        animation: none !important;
      }
    }

    @keyframes orbitTilt {
      from { transform: rotateX(65deg) rotateZ(0deg); }
      to { transform: rotateX(65deg) rotateZ(360deg); }
    }
    @keyframes satSpin {
      0% { transform: translateZ(18px) rotateY(0deg); }
      50% { transform: translateZ(24px) rotateY(14deg); }
      100% { transform: translateZ(18px) rotateY(0deg); }
    }
    @keyframes warpDrift {
      from { transform: translateY(0); }
      to { transform: translateY(28px); }
    }
    @keyframes warpDrift2 {
      0% { transform: translateX(0) scale(1); opacity: .68; }
      50% { transform: translateX(-10px) scale(1.02); opacity: .92; }
      100% { transform: translateX(0) scale(1); opacity: .68; }
    }
    @keyframes dashboardCruise {
      0% { transform: translateY(0) rotateX(0deg) rotateY(0deg); }
      50% { transform: translateY(-3px) rotateX(.45deg) rotateY(-.35deg); }
      100% { transform: translateY(0) rotateX(0deg) rotateY(0deg); }
    }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="top">
      <div>
        <h1>사이트 관리자 대시보드</h1>
        <div class="title-sub">SPACE COMMUNICATION · AI DATA CENTER THEME</div>
      </div>
      <div class="links">
        <a href="../index.php" target="_blank" rel="noopener">사이트 보기</a>
        <a href="logout.php">로그아웃</a>
      </div>
    </div>

    <section class="telemetry" aria-label="운영 상태 요약">
      <article>
        <strong>COMPANY MODE</strong>
        <span>거림소방 / 거림스마트솔루션 분리 편집</span>
      </article>
      <article>
        <strong>AI DATA FLOW</strong>
        <span>메인 문구와 갤러리 실시간 반영</span>
      </article>
      <article>
        <strong>SPACE UI</strong>
        <span>우주 통신 감성 인터페이스 적용</span>
      </article>
    </section>

    <section class="orbital-zone" aria-hidden="true">
      <div class="planet"></div>
      <div class="orbit"><span class="satellite"><i></i></span></div>
      <div class="orbit orbit-two"><span class="satellite satellite-b"><i></i></span></div>
      <div class="orbit orbit-three"><span class="satellite satellite-c"><i></i></span></div>
      <div class="orbital-copy">
        <strong>RECOMMENDED CINEMATIC ORBIT MODE</strong>
        <p>추천 세팅으로 적용되었습니다. 3개 인공위성이 서로 다른 궤도와 속도로 순환하고, 대시보드 전체는 우주 항행 분위기의 깊이감 있는 모션으로 동작합니다.</p>
        <div class="mode-chip-row">
          <span>3D SATELLITE x3</span>
          <span>BALANCED MOTION</span>
          <span>SPACE TRAVEL UI</span>
        </div>
      </div>
    </section>

    <?php if ($saved): ?>
      <div class="ok">저장되었습니다. 사이트를 새로고침해서 확인하세요.</div>
    <?php endif; ?>

    <?php if ($pwdChanged): ?>
      <div class="ok">관리자 비밀번호가 변경되었습니다.</div>
    <?php endif; ?>

    <?php if ($pwdError !== ''): ?>
      <div class="ok" style="color:#ffb8b8;"><?= e($pwdError) ?></div>
    <?php endif; ?>

    <form method="post" action="change_password.php" class="panel">
      <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
      <h2>관리자 비밀번호 변경</h2>
      <div class="grid">
        <div>
          <label for="current_password">현재 비밀번호</label>
          <input id="current_password" name="current_password" type="password" required>
        </div>
        <div>
          <label for="verify_phone">휴대폰 인증 번호</label>
          <input id="verify_phone" name="verify_phone" type="text" placeholder="010-5368-6119" required>
        </div>
        <div>
          <label for="new_password">새 비밀번호</label>
          <input id="new_password" name="new_password" type="password" minlength="8" required>
        </div>
        <div>
          <label for="confirm_password">새 비밀번호 확인</label>
          <input id="confirm_password" name="confirm_password" type="password" minlength="8" required>
        </div>
      </div>
      <div class="help">휴대폰 번호는 관리자 인증용으로 010-5368-6119 와 일치해야 변경됩니다.</div>
      <button class="submit" type="submit">비밀번호 변경</button>
    </form>

    <form method="post" action="save.php" enctype="multipart/form-data">
      <input type="hidden" name="csrf_token" value="<?= e($token) ?>">

      <section class="panel">
        <h2>회사별 편집 구역</h2>
        <div class="zone-split">
          <article class="zone zone-fire">
            <h3>거림소방(주) 운영 구역</h3>
            <p>현장 소방 운영, 시설 점검, 공사업 중심 문구를 편집합니다.</p>
          </article>
          <article class="zone zone-smart">
            <h3>거림스마트솔루션(주) 기술 구역</h3>
            <p>우주 통신·AI·IoT·게이트웨이·데이터센터 느낌 문구를 편집합니다.</p>
          </article>
        </div>
      </section>

      <section class="panel">
        <h2>기본 정보</h2>
        <div class="grid">
          <div>
            <label for="site_title">사이트 제목</label>
            <input id="site_title" name="site_title" type="text" value="<?= e($data['site_title']) ?>">
          </div>
          <div>
            <label for="site_subtitle">사이트 부제목</label>
            <input id="site_subtitle" name="site_subtitle" type="text" value="<?= e($data['site_subtitle']) ?>">
          </div>
          <div>
            <label for="ceo_name">대표</label>
            <input id="ceo_name" name="ceo_name" type="text" value="<?= e($data['ceo_name']) ?>">
          </div>
          <div>
            <label for="phone">대표 전화</label>
            <input id="phone" name="phone" type="text" value="<?= e($data['phone']) ?>">
          </div>
          <div class="full">
            <label for="address">주소</label>
            <input id="address" name="address" type="text" value="<?= e($data['address']) ?>">
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>메인 문구</h2>
        <div class="grid">
          <div class="full">
            <label for="hero_title">메인 타이틀</label>
            <input id="hero_title" name="hero_title" type="text" value="<?= e($data['hero_title']) ?>">
          </div>
          <div class="full">
            <label for="hero_desc">메인 설명</label>
            <textarea id="hero_desc" name="hero_desc"><?= e($data['hero_desc']) ?></textarea>
          </div>
          <div>
            <label for="pill_fire">거림소방 배지</label>
            <input id="pill_fire" name="pill_fire" type="text" value="<?= e($data['pill_fire']) ?>">
          </div>
          <div>
            <label for="pill_smart">거림스마트솔루션 배지</label>
            <input id="pill_smart" name="pill_smart" type="text" value="<?= e($data['pill_smart']) ?>">
          </div>
          <div class="full">
            <label for="pill_mode">운영 모드 배지</label>
            <input id="pill_mode" name="pill_mode" type="text" value="<?= e($data['pill_mode']) ?>">
          </div>
          <div>
            <label for="hero_badge1">상단 배지 1</label>
            <input id="hero_badge1" name="hero_badge1" type="text" value="<?= e($data['hero_badge1']) ?>">
          </div>
          <div>
            <label for="hero_badge2">상단 배지 2</label>
            <input id="hero_badge2" name="hero_badge2" type="text" value="<?= e($data['hero_badge2']) ?>">
          </div>
          <div class="full">
            <label for="hero_badge3">상단 배지 3</label>
            <input id="hero_badge3" name="hero_badge3" type="text" value="<?= e($data['hero_badge3']) ?>">
          </div>
          <div class="full">
            <label for="hero_notice_title">상단 안내 제목</label>
            <input id="hero_notice_title" name="hero_notice_title" type="text" value="<?= e($data['hero_notice_title']) ?>">
          </div>
          <div class="full">
            <label for="hero_notice_desc">상단 안내 설명</label>
            <textarea id="hero_notice_desc" name="hero_notice_desc"><?= e($data['hero_notice_desc']) ?></textarea>
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>메인 상단 6칸 지표 (24/7 ~ DIGITAL TWIN)</h2>
        <div class="grid">
          <div>
            <label for="hero_metric1_title">지표 1 제목</label>
            <input id="hero_metric1_title" name="hero_metric1_title" type="text" value="<?= e($data['hero_metric1_title']) ?>">
          </div>
          <div>
            <label for="hero_metric1_desc">지표 1 설명</label>
            <input id="hero_metric1_desc" name="hero_metric1_desc" type="text" value="<?= e($data['hero_metric1_desc']) ?>">
          </div>

          <div>
            <label for="hero_metric2_title">지표 2 제목</label>
            <input id="hero_metric2_title" name="hero_metric2_title" type="text" value="<?= e($data['hero_metric2_title']) ?>">
          </div>
          <div>
            <label for="hero_metric2_desc">지표 2 설명</label>
            <input id="hero_metric2_desc" name="hero_metric2_desc" type="text" value="<?= e($data['hero_metric2_desc']) ?>">
          </div>

          <div>
            <label for="hero_metric3_title">지표 3 제목</label>
            <input id="hero_metric3_title" name="hero_metric3_title" type="text" value="<?= e($data['hero_metric3_title']) ?>">
          </div>
          <div>
            <label for="hero_metric3_desc">지표 3 설명</label>
            <input id="hero_metric3_desc" name="hero_metric3_desc" type="text" value="<?= e($data['hero_metric3_desc']) ?>">
          </div>

          <div>
            <label for="hero_metric4_title">지표 4 제목</label>
            <input id="hero_metric4_title" name="hero_metric4_title" type="text" value="<?= e($data['hero_metric4_title']) ?>">
          </div>
          <div>
            <label for="hero_metric4_desc">지표 4 설명</label>
            <input id="hero_metric4_desc" name="hero_metric4_desc" type="text" value="<?= e($data['hero_metric4_desc']) ?>">
          </div>

          <div>
            <label for="hero_metric5_title">지표 5 제목</label>
            <input id="hero_metric5_title" name="hero_metric5_title" type="text" value="<?= e($data['hero_metric5_title']) ?>">
          </div>
          <div>
            <label for="hero_metric5_desc">지표 5 설명</label>
            <input id="hero_metric5_desc" name="hero_metric5_desc" type="text" value="<?= e($data['hero_metric5_desc']) ?>">
          </div>

          <div>
            <label for="hero_metric6_title">지표 6 제목</label>
            <input id="hero_metric6_title" name="hero_metric6_title" type="text" value="<?= e($data['hero_metric6_title']) ?>">
          </div>
          <div>
            <label for="hero_metric6_desc">지표 6 설명</label>
            <input id="hero_metric6_desc" name="hero_metric6_desc" type="text" value="<?= e($data['hero_metric6_desc']) ?>">
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>LIVE ORBIT VISUAL 과학 안내 문구</h2>
        <div class="grid">
          <div class="full">
            <label for="orbit_section_title">섹션 제목</label>
            <input id="orbit_section_title" name="orbit_section_title" type="text" value="<?= e($data['orbit_section_title']) ?>">
          </div>
          <div class="full">
            <label for="orbit_section_desc">섹션 설명</label>
            <textarea id="orbit_section_desc" name="orbit_section_desc"><?= e($data['orbit_section_desc']) ?></textarea>
          </div>

          <div>
            <label for="orbit_card1_title">카드 1 제목</label>
            <input id="orbit_card1_title" name="orbit_card1_title" type="text" value="<?= e($data['orbit_card1_title']) ?>">
          </div>
          <div>
            <label for="orbit_card1_desc">카드 1 설명</label>
            <input id="orbit_card1_desc" name="orbit_card1_desc" type="text" value="<?= e($data['orbit_card1_desc']) ?>">
          </div>

          <div>
            <label for="orbit_card2_title">카드 2 제목</label>
            <input id="orbit_card2_title" name="orbit_card2_title" type="text" value="<?= e($data['orbit_card2_title']) ?>">
          </div>
          <div>
            <label for="orbit_card2_desc">카드 2 설명</label>
            <input id="orbit_card2_desc" name="orbit_card2_desc" type="text" value="<?= e($data['orbit_card2_desc']) ?>">
          </div>

          <div>
            <label for="orbit_card3_title">카드 3 제목</label>
            <input id="orbit_card3_title" name="orbit_card3_title" type="text" value="<?= e($data['orbit_card3_title']) ?>">
          </div>
          <div>
            <label for="orbit_card3_desc">카드 3 설명</label>
            <input id="orbit_card3_desc" name="orbit_card3_desc" type="text" value="<?= e($data['orbit_card3_desc']) ?>">
          </div>

          <div>
            <label for="orbit_card4_title">카드 4 제목</label>
            <input id="orbit_card4_title" name="orbit_card4_title" type="text" value="<?= e($data['orbit_card4_title']) ?>">
          </div>
          <div>
            <label for="orbit_card4_desc">카드 4 설명</label>
            <input id="orbit_card4_desc" name="orbit_card4_desc" type="text" value="<?= e($data['orbit_card4_desc']) ?>">
          </div>

          <div>
            <label for="orbit_card5_title">카드 5 제목</label>
            <input id="orbit_card5_title" name="orbit_card5_title" type="text" value="<?= e($data['orbit_card5_title']) ?>">
          </div>
          <div>
            <label for="orbit_card5_desc">카드 5 설명</label>
            <input id="orbit_card5_desc" name="orbit_card5_desc" type="text" value="<?= e($data['orbit_card5_desc']) ?>">
          </div>

          <div>
            <label for="orbit_card6_title">카드 6 제목</label>
            <input id="orbit_card6_title" name="orbit_card6_title" type="text" value="<?= e($data['orbit_card6_title']) ?>">
          </div>
          <div>
            <label for="orbit_card6_desc">카드 6 설명</label>
            <input id="orbit_card6_desc" name="orbit_card6_desc" type="text" value="<?= e($data['orbit_card6_desc']) ?>">
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>회사소개/사업영역 문구</h2>
        <div class="grid">
          <div class="full">
            <label for="company_intro_title">회사소개 타이틀</label>
            <input id="company_intro_title" name="company_intro_title" type="text" value="<?= e($data['company_intro_title']) ?>">
          </div>
          <div class="full">
            <label for="company_intro_desc">회사소개 설명</label>
            <textarea id="company_intro_desc" name="company_intro_desc"><?= e($data['company_intro_desc']) ?></textarea>
          </div>
          <div class="full">
            <label for="services_intro_title">사업영역 타이틀</label>
            <input id="services_intro_title" name="services_intro_title" type="text" value="<?= e($data['services_intro_title']) ?>">
          </div>
          <div class="full">
            <label for="services_intro_desc">사업영역 설명</label>
            <textarea id="services_intro_desc" name="services_intro_desc"><?= e($data['services_intro_desc']) ?></textarea>
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>거림소방(주) 전용 입력</h2>
        <div class="grid">
          <div class="full">
            <label for="fire_company_title">회사소개 카드 제목</label>
            <input id="fire_company_title" name="fire_company_title" type="text" value="<?= e($data['fire_company_title']) ?>">
          </div>
          <div class="full">
            <label for="fire_company_desc">회사소개 카드 설명</label>
            <textarea id="fire_company_desc" name="fire_company_desc"><?= e($data['fire_company_desc']) ?></textarea>
          </div>
          <div class="full">
            <label for="fire_services_title">사업영역 카드 제목</label>
            <input id="fire_services_title" name="fire_services_title" type="text" value="<?= e($data['fire_services_title']) ?>">
          </div>
          <div class="full">
            <label for="fire_services_desc">사업영역 카드 설명</label>
            <textarea id="fire_services_desc" name="fire_services_desc"><?= e($data['fire_services_desc']) ?></textarea>
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>거림스마트솔루션(주) 전용 입력</h2>
        <div class="grid">
          <div class="full">
            <label for="smart_company_title">회사소개 카드 제목</label>
            <input id="smart_company_title" name="smart_company_title" type="text" value="<?= e($data['smart_company_title']) ?>">
          </div>
          <div class="full">
            <label for="smart_company_desc">회사소개 카드 설명</label>
            <textarea id="smart_company_desc" name="smart_company_desc"><?= e($data['smart_company_desc']) ?></textarea>
          </div>
          <div class="full">
            <label for="smart_services_title">사업영역 카드 제목</label>
            <input id="smart_services_title" name="smart_services_title" type="text" value="<?= e($data['smart_services_title']) ?>">
          </div>
          <div class="full">
            <label for="smart_services_desc">사업영역 카드 설명</label>
            <textarea id="smart_services_desc" name="smart_services_desc"><?= e($data['smart_services_desc']) ?></textarea>
          </div>
        </div>
      </section>

      <section class="panel">
        <h2>사진/로고 입력</h2>
        <div class="grid">
          <div>
            <label for="logo_fire">거림소방 로고 경로</label>
            <input id="logo_fire" name="logo_fire" type="text" value="<?= e($data['logo_fire']) ?>">
            <input name="logo_fire_file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg">
          </div>
          <div>
            <label for="logo_smart">거림스마트솔루션 로고 경로</label>
            <input id="logo_smart" name="logo_smart" type="text" value="<?= e($data['logo_smart']) ?>">
            <input name="logo_smart_file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg">
          </div>
          <div>
            <label for="hero_image">메인 비주얼 경로</label>
            <input id="hero_image" name="hero_image" type="text" value="<?= e($data['hero_image']) ?>">
            <input name="hero_image_file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg">
          </div>
          <div>
            <label for="company_image">회사소개 이미지 경로</label>
            <input id="company_image" name="company_image" type="text" value="<?= e($data['company_image']) ?>">
            <input name="company_image_file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg">
          </div>
          <div>
            <label for="service_image">사업영역 이미지 경로</label>
            <input id="service_image" name="service_image" type="text" value="<?= e($data['service_image']) ?>">
            <input name="service_image_file" type="file" accept=".png,.jpg,.jpeg,.webp,.svg">
          </div>
          <div>
            <label for="cert_pdf_title">PDF 버튼 문구</label>
            <input id="cert_pdf_title" name="cert_pdf_title" type="text" value="<?= e($data['cert_pdf_title']) ?>">
          </div>
          <div>
            <label for="cert_pdf">PDF 파일 경로</label>
            <input id="cert_pdf" name="cert_pdf" type="text" value="<?= e($data['cert_pdf']) ?>">
            <input name="cert_pdf_file" type="file" accept=".pdf">
          </div>
          <div class="full">
            <label for="gallery_files">홈페이지 갤러리 이미지 여러 장 업로드</label>
            <input id="gallery_files" name="gallery_files[]" type="file" accept=".png,.jpg,.jpeg,.webp,.svg" multiple>
          </div>
          <div class="full">
            <label for="gallery_caption_bulk">갤러리 사진 설명 입력</label>
            <textarea id="gallery_caption_bulk" name="gallery_caption_bulk" placeholder="uploads/파일명.jpg | 사진 설명"><?= e($captionBulk) ?></textarea>
          </div>
        </div>
        <div class="help">현재 등록된 갤러리 이미지: <?= count(site_gallery_paths($data['gallery_images'] ?? [])) ?>장</div>
        <div class="help">설명 형식: 이미지경로 | 설명. 이미지마다 한 줄씩 입력하세요.</div>
        <div class="help">파일을 선택해 저장하면 자동으로 uploads 폴더에 업로드되고 경로가 자동 반영됩니다.</div>
      </section>

      <button class="submit" type="submit">저장하고 사이트 반영</button>
    </form>
  </div>
</body>
</html>
